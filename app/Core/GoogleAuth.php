<?php
declare(strict_types=1);

namespace App\Core;

/**
 * Google OAuth 2.0 / OpenID Connect sign-in.
 *
 * The web login uses Google's authorization-code flow. Android sends a Google
 * ID token to the API, where its RS256 signature and OpenID Connect claims are
 * verified against Google's published signing keys. Both flows use the same
 * configured Google Web client ID and the same employee email-matching rule.
 */
final class GoogleAuth
{
    private const AUTH_ENDPOINT  = 'https://accounts.google.com/o/oauth2/v2/auth';
    private const TOKEN_ENDPOINT = 'https://oauth2.googleapis.com/token';
    private const USERINFO       = 'https://openidconnect.googleapis.com/v1/userinfo';
    private const JWKS_ENDPOINT = 'https://www.googleapis.com/oauth2/v3/certs';
    private const JWKS_CACHE_FILE = 'google-jwks.json';
    private const JWKS_DEFAULT_TTL = 3600;

    /** @var array<string,array>|null */
    private static ?array $signingKeys = null;
    private static int $signingKeysExpiresAt = 0;
    private static int $signingKeysFetchedAt = 0;

    public static function clientId(): string
    {
        return (string) (Settings::get('google_client_id') ?: config('google_client_id', ''));
    }

    public static function clientSecret(): string
    {
        return (string) (Settings::get('google_client_secret') ?: config('google_client_secret', ''));
    }

    public static function redirectUri(): string
    {
        $configured = (string) config('google_redirect_uri', '');
        if ($configured !== '') {
            return $configured;
        }
        return url('login/google/callback');
    }

    public static function isConfigured(): bool
    {
        return self::clientId() !== '' && self::clientSecret() !== '';
    }

    public static function authUrl(string $state): string
    {
        // Do not send Google's `hd` hint: authorization is based on the verified
        // email matching an active employee, regardless of its domain.
        $params = [
            'client_id'     => self::clientId(),
            'redirect_uri'  => self::redirectUri(),
            'response_type' => 'code',
            'scope'         => 'openid email profile',
            'state'         => $state,
            'access_type'   => 'online',
            'prompt'        => 'select_account',
        ];
        $params = array_filter($params, static fn ($v) => $v !== null && $v !== '');
        return self::AUTH_ENDPOINT . '?' . http_build_query($params);
    }

    /**
     * Verify a Google-issued ID token for the native Android login.
     *
     * Returns only the identity claims needed by the HRIS. A null result means
     * the token is malformed, invalid, expired, for another client, or does not
     * contain a verified email. A RuntimeException means Google's signing keys
     * could not be fetched/used; callers should return a retryable 503 instead
     * of treating a temporary Google/network outage as bad credentials.
     *
     * @throws \RuntimeException when Google signing keys are unavailable
     */
    public static function verifyIdToken(string $idToken): ?array
    {
        $idToken = trim($idToken);
        if ($idToken === '' || strlen($idToken) > 8192) {
            return null;
        }

        $parts = explode('.', $idToken);
        if (count($parts) !== 3 || $parts[0] === '' || $parts[1] === '' || $parts[2] === '') {
            return null;
        }

        $header = self::decodeJwtJson($parts[0]);
        $claims = self::decodeJwtJson($parts[1]);
        $signature = self::base64UrlDecode($parts[2]);
        if ($header === null || $claims === null || $signature === null) {
            return null;
        }

        // Never permit algorithm negotiation from an untrusted JWT header.
        if (($header['alg'] ?? null) !== 'RS256'
            || isset($header['crit'])
            || (isset($header['b64']) && $header['b64'] !== true)) {
            return null;
        }
        $kid = $header['kid'] ?? null;
        if (!is_string($kid) || !preg_match('/^[A-Za-z0-9_-]{1,128}$/', $kid)) {
            return null;
        }

        if (!function_exists('openssl_verify')) {
            throw new \RuntimeException('PHP OpenSSL extension is required to verify Google ID tokens.');
        }

        $keys = self::googleSigningKeys();
        if (!isset($keys[$kid]) && time() - self::$signingKeysFetchedAt >= 60) {
            // Google rotates signing keys. Refresh at most once per minute for
            // an unknown key id to avoid amplifying forged-token traffic.
            $keys = self::googleSigningKeys(true);
        }
        if (!isset($keys[$kid])) {
            return null;
        }

        $publicKey = self::rsaJwkToPem($keys[$kid]);
        if ($publicKey === null) {
            return null;
        }

        $signedContent = $parts[0] . '.' . $parts[1];
        if (@openssl_verify($signedContent, $signature, $publicKey, OPENSSL_ALGO_SHA256) !== 1) {
            return null;
        }

        if (!self::validIdTokenClaims($claims)) {
            return null;
        }

        return [
            'sub'            => trim((string) $claims['sub']),
            'email'          => strtolower(trim((string) $claims['email'])),
            'email_verified' => true,
            'picture'        => is_string($claims['picture'] ?? null) ? $claims['picture'] : null,
        ];
    }

    public static function fetchProfile(string $code): ?array
    {
        $token = self::requestToken($code);
        if (!$token || empty($token['access_token'])) {
            return null;
        }

        $response = self::http(self::USERINFO, [
            'headers' => ['Authorization: Bearer ' . $token['access_token']],
        ]);
        $profile = json_decode((string) $response, true);
        if (!is_array($profile) || empty($profile['email'])) {
            return null;
        }

        $profile['email_verified'] = !empty($profile['email_verified']) || !empty($profile['verified_email']);
        return $profile;
    }

    private static function validIdTokenClaims(array $claims): bool
    {
        $clientId = self::clientId();
        if ($clientId === '') {
            return false;
        }

        $issuer = $claims['iss'] ?? null;
        if (!in_array($issuer, ['accounts.google.com', 'https://accounts.google.com'], true)) {
            return false;
        }

        $audience = $claims['aud'] ?? null;
        if (is_string($audience)) {
            if (!hash_equals($clientId, $audience)) {
                return false;
            }
        } elseif (is_array($audience)) {
            // OIDC requires an authorized-party claim when an ID token has
            // multiple audiences. This app accepts only its configured client.
            if (!in_array($clientId, $audience, true)
                || !is_string($claims['azp'] ?? null)
                || !hash_equals($clientId, $claims['azp'])) {
                return false;
            }
        } else {
            return false;
        }

        $now = time();
        if (!isset($claims['exp'], $claims['iat'])
            || !is_numeric($claims['exp'])
            || !is_numeric($claims['iat'])
            || (int) $claims['exp'] <= $now
            || (int) $claims['iat'] > $now + 60) {
            return false;
        }
        if (isset($claims['nbf']) && (!is_numeric($claims['nbf']) || (int) $claims['nbf'] > $now + 60)) {
            return false;
        }

        $sub = $claims['sub'] ?? null;
        $email = $claims['email'] ?? null;
        if (!is_string($sub) || trim($sub) === '' || strlen($sub) > 120
            || !is_string($email) || filter_var(trim($email), FILTER_VALIDATE_EMAIL) === false) {
            return false;
        }

        return self::isVerifiedEmail($claims['email_verified'] ?? false);
    }

    private static function isVerifiedEmail(mixed $value): bool
    {
        return $value === true || $value === 1 || $value === '1'
            || (is_string($value) && strtolower(trim($value)) === 'true');
    }

    /** @return array<string,array> */
    private static function googleSigningKeys(bool $forceRefresh = false): array
    {
        if (!$forceRefresh && self::$signingKeys !== null && self::$signingKeysExpiresAt > time()) {
            return self::$signingKeys;
        }

        if (!$forceRefresh) {
            $cached = self::readCachedSigningKeys();
            if ($cached !== null) {
                self::$signingKeys = $cached['keys'];
                self::$signingKeysExpiresAt = $cached['expires_at'];
                self::$signingKeysFetchedAt = $cached['fetched_at'];
                return self::$signingKeys;
            }
        }

        [$keys, $ttl] = self::fetchGoogleSigningKeys();
        self::$signingKeys = $keys;
        self::$signingKeysFetchedAt = time();
        self::$signingKeysExpiresAt = self::$signingKeysFetchedAt + $ttl;
        self::writeCachedSigningKeys($keys, self::$signingKeysExpiresAt, self::$signingKeysFetchedAt);

        return $keys;
    }

    /** @return array{keys:array<string,array>,expires_at:int,fetched_at:int}|null */
    private static function readCachedSigningKeys(): ?array
    {
        $path = self::jwksCachePath();
        if (!is_file($path) || @filesize($path) > 262144) {
            return null;
        }

        $raw = @file_get_contents($path);
        if (!is_string($raw) || $raw === '') {
            return null;
        }
        $cached = json_decode($raw, true);
        if (!is_array($cached) || (int) ($cached['expires_at'] ?? 0) <= time()) {
            return null;
        }

        $keys = self::normalizeSigningKeys($cached['keys'] ?? []);
        if ($keys === []) {
            return null;
        }

        return [
            'keys'       => $keys,
            'expires_at' => (int) $cached['expires_at'],
            'fetched_at' => (int) ($cached['fetched_at'] ?? 0),
        ];
    }

    /** @param array<string,array> $keys */
    private static function writeCachedSigningKeys(array $keys, int $expiresAt, int $fetchedAt): void
    {
        $directory = dirname(self::jwksCachePath());
        if (!is_dir($directory) && !@mkdir($directory, 0700, true) && !is_dir($directory)) {
            return;
        }

        $json = json_encode([
            'expires_at' => $expiresAt,
            'fetched_at' => $fetchedAt,
            'keys'       => array_values($keys),
        ], JSON_UNESCAPED_SLASHES);
        if (!is_string($json)) {
            return;
        }

        $temporary = @tempnam($directory, '.google-jwks-');
        if (!is_string($temporary)) {
            return;
        }
        if (@file_put_contents($temporary, $json, LOCK_EX) === false) {
            @unlink($temporary);
            return;
        }
        @chmod($temporary, 0600);
        if (!@rename($temporary, self::jwksCachePath())) {
            @unlink($temporary);
        }
    }

    private static function jwksCachePath(): string
    {
        return STORAGE_PATH . '/cache/' . self::JWKS_CACHE_FILE;
    }

    /** @return array{0:array<string,array>,1:int} */
    private static function fetchGoogleSigningKeys(): array
    {
        $headers = [];
        $body = null;
        $status = 0;

        if (function_exists('curl_init')) {
            $curl = curl_init(self::JWKS_ENDPOINT);
            curl_setopt_array($curl, [
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_HEADER         => true,
                CURLOPT_TIMEOUT        => 8,
                CURLOPT_CONNECTTIMEOUT => 4,
                CURLOPT_FOLLOWLOCATION => false,
                CURLOPT_SSL_VERIFYPEER => true,
                CURLOPT_SSL_VERIFYHOST => 2,
                CURLOPT_HTTPHEADER     => ['Accept: application/json'],
            ]);
            $response = curl_exec($curl);
            $status = (int) curl_getinfo($curl, CURLINFO_HTTP_CODE);
            $headerSize = (int) curl_getinfo($curl, CURLINFO_HEADER_SIZE);
            $error = curl_error($curl);
            curl_close($curl);

            if (!is_string($response)) {
                throw new \RuntimeException('Could not fetch Google signing keys: ' . ($error ?: 'network error'));
            }
            $headers = preg_split('/\r?\n/', substr($response, 0, $headerSize)) ?: [];
            $body = substr($response, $headerSize);
        } else {
            $context = stream_context_create([
                'http' => [
                    'method'        => 'GET',
                    'header'        => "Accept: application/json\r\nUser-Agent: HRIS-Asia-Raya",
                    'timeout'       => 8,
                    'ignore_errors' => true,
                    'follow_location' => 0,
                ],
                'ssl' => [
                    'verify_peer'      => true,
                    'verify_peer_name' => true,
                    'allow_self_signed' => false,
                ],
            ]);
            $body = @file_get_contents(self::JWKS_ENDPOINT, false, $context);
            $headers = isset($http_response_header) && is_array($http_response_header) ? $http_response_header : [];
            if (isset($headers[0]) && preg_match('/\s(\d{3})\s/', $headers[0], $match)) {
                $status = (int) $match[1];
            }
        }

        if ($status !== 200 || !is_string($body) || $body === '' || strlen($body) > 65536) {
            throw new \RuntimeException('Google signing-key endpoint returned an unavailable response.');
        }

        $document = json_decode($body, true);
        $keys = self::normalizeSigningKeys(is_array($document) ? ($document['keys'] ?? []) : []);
        if ($keys === []) {
            throw new \RuntimeException('Google signing-key response did not contain usable RSA keys.');
        }

        return [$keys, self::cacheTtl($headers)];
    }

    /** @return array<string,array> */
    private static function normalizeSigningKeys(mixed $rawKeys): array
    {
        if (!is_array($rawKeys)) {
            return [];
        }

        $keys = [];
        foreach ($rawKeys as $key) {
            if (!is_array($key) || ($key['kty'] ?? null) !== 'RSA') {
                continue;
            }
            if (isset($key['use']) && $key['use'] !== 'sig') {
                continue;
            }
            if (isset($key['alg']) && $key['alg'] !== 'RS256') {
                continue;
            }
            if (isset($key['key_ops']) && is_array($key['key_ops']) && !in_array('verify', $key['key_ops'], true)) {
                continue;
            }

            $kid = $key['kid'] ?? null;
            $modulus = $key['n'] ?? null;
            $exponent = $key['e'] ?? null;
            if (!is_string($kid) || !preg_match('/^[A-Za-z0-9_-]{1,128}$/', $kid)
                || !is_string($modulus) || $modulus === ''
                || !is_string($exponent) || $exponent === '') {
                continue;
            }

            $keys[$kid] = ['kty' => 'RSA', 'n' => $modulus, 'e' => $exponent];
        }

        return $keys;
    }

    private static function cacheTtl(array $headers): int
    {
        foreach ($headers as $header) {
            if (stripos((string) $header, 'Cache-Control:') !== 0) {
                continue;
            }
            $cacheControl = trim(substr((string) $header, strlen('Cache-Control:')));
            if (preg_match('/(?:^|,)\s*max-age=(\d+)/i', $cacheControl, $match)) {
                return max(60, min(86400, (int) $match[1]));
            }
        }
        return self::JWKS_DEFAULT_TTL;
    }

    private static function rsaJwkToPem(array $jwk): ?string
    {
        if (($jwk['kty'] ?? null) !== 'RSA') {
            return null;
        }
        $modulus = self::base64UrlDecode((string) ($jwk['n'] ?? ''));
        $exponent = self::base64UrlDecode((string) ($jwk['e'] ?? ''));
        if ($modulus === null || $exponent === null) {
            return null;
        }

        $rsaPublicKey = self::derSequence(self::derInteger($modulus) . self::derInteger($exponent));
        $algorithmIdentifier = hex2bin('300d06092a864886f70d0101010500');
        if (!is_string($algorithmIdentifier)) {
            return null;
        }
        $subjectPublicKeyInfo = self::derSequence(
            $algorithmIdentifier
            . "\x03" . self::derLength(strlen($rsaPublicKey) + 1)
            . "\x00" . $rsaPublicKey
        );

        return "-----BEGIN PUBLIC KEY-----\n"
            . chunk_split(base64_encode($subjectPublicKeyInfo), 64, "\n")
            . "-----END PUBLIC KEY-----\n";
    }

    private static function derSequence(string $value): string
    {
        return "\x30" . self::derLength(strlen($value)) . $value;
    }

    private static function derInteger(string $value): string
    {
        $value = ltrim($value, "\x00");
        if ($value === '') {
            $value = "\x00";
        } elseif ((ord($value[0]) & 0x80) !== 0) {
            $value = "\x00" . $value;
        }
        return "\x02" . self::derLength(strlen($value)) . $value;
    }

    private static function derLength(int $length): string
    {
        if ($length < 0x80) {
            return chr($length);
        }

        $encoded = ltrim(pack('N', $length), "\x00");
        return chr(0x80 | strlen($encoded)) . $encoded;
    }

    private static function decodeJwtJson(string $part): ?array
    {
        $decoded = self::base64UrlDecode($part);
        if ($decoded === null) {
            return null;
        }
        try {
            $value = json_decode($decoded, true, 32, JSON_THROW_ON_ERROR);
        } catch (\JsonException) {
            return null;
        }
        return is_array($value) ? $value : null;
    }

    private static function base64UrlDecode(string $value): ?string
    {
        if ($value === '' || !preg_match('/^[A-Za-z0-9_-]+$/', $value)) {
            return null;
        }
        $remainder = strlen($value) % 4;
        if ($remainder === 1) {
            return null;
        }
        $base64 = strtr($value, '-_', '+/') . str_repeat('=', (4 - $remainder) % 4);
        $decoded = base64_decode($base64, true);
        return is_string($decoded) ? $decoded : null;
    }

    private static function requestToken(string $code): ?array
    {
        $payload = http_build_query([
            'code'          => $code,
            'client_id'     => self::clientId(),
            'client_secret' => self::clientSecret(),
            'redirect_uri'  => self::redirectUri(),
            'grant_type'    => 'authorization_code',
        ]);
        $response = self::http(self::TOKEN_ENDPOINT, [
            'method'  => 'POST',
            'headers' => ['Content-Type: application/x-www-form-urlencoded'],
            'body'    => $payload,
        ]);
        $json = json_decode((string) $response, true);
        return is_array($json) ? $json : null;
    }

    private static function http(string $url, array $options = []): ?string
    {
        $method = $options['method'] ?? 'GET';
        $headers = $options['headers'] ?? [];
        $body = $options['body'] ?? null;

        if (function_exists('curl_init')) {
            $ch = curl_init($url);
            curl_setopt_array($ch, [
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_TIMEOUT        => 15,
                CURLOPT_CONNECTTIMEOUT => 8,
                CURLOPT_HTTPHEADER     => $headers,
                CURLOPT_SSL_VERIFYPEER => true,
                CURLOPT_FOLLOWLOCATION => true,
            ]);
            if ($method === 'POST') {
                curl_setopt($ch, CURLOPT_POST, true);
                if ($body !== null) {
                    curl_setopt($ch, CURLOPT_POSTFIELDS, $body);
                }
            }
            $result = curl_exec($ch);
            curl_close($ch);
            return is_string($result) ? $result : null;
        }

        $context = stream_context_create([
            'http' => [
                'method'        => $method,
                'header'        => implode("\r\n", $headers),
                'content'       => $body ?? '',
                'timeout'       => 15,
                'ignore_errors' => true,
            ],
        ]);
        $result = @file_get_contents($url, false, $context);
        return is_string($result) ? $result : null;
    }
}
