<?php
declare(strict_types=1);

namespace App\Controllers;

/** Public endpoints for the company logo configured by HR. */
final class BrandController
{
    /** Build the install metadata with the current company name and logo. */
    public function manifest(): never
    {
        $companyName = trim((string) setting('company_name', 'HRIS'));
        if ($companyName === '') {
            $companyName = 'HRIS';
        }

        $icon192 = \company_logo_icon_url(192);
        $icon512 = \company_logo_icon_url(512);
        $icons = [
            [
                'src' => $icon192,
                'sizes' => '192x192',
                'type' => 'image/png',
                'purpose' => 'any maskable',
            ],
            [
                'src' => $icon512,
                'sizes' => '512x512',
                'type' => 'image/png',
                'purpose' => 'any maskable',
            ],
        ];

        // Mirror the mobile quick-navigation menu used throughout the app,
        // including the existing attendance shortcut from the attendance PWA.
        $shortcuts = [
            [
                'name' => 'Dashboard Utama',
                'short_name' => 'Beranda',
                'description' => 'Buka beranda HRIS',
                'url' => url('dashboard'),
            ],
            [
                'name' => 'Presensi Sekarang',
                'short_name' => 'Presensi',
                'description' => 'Buka halaman presensi karyawan',
                'url' => url('me/attendance'),
            ],
            [
                'name' => 'Jadwal Saya',
                'short_name' => 'Jadwal',
                'description' => 'Lihat jadwal kerja pribadi',
                'url' => url('me/schedule'),
            ],
            [
                'name' => 'Cuti Saya',
                'short_name' => 'Cuti',
                'description' => 'Ajukan dan lihat status cuti',
                'url' => url('me/leave'),
            ],
            [
                'name' => 'Slip Gaji',
                'short_name' => 'Slip Gaji',
                'description' => 'Lihat slip gaji pribadi',
                'url' => url('me/payslip'),
            ],
        ];
        foreach ($shortcuts as &$shortcut) {
            $shortcut['icons'] = [[
                'src' => $icon192,
                'sizes' => '192x192',
                'type' => 'image/png',
            ]];
        }
        unset($shortcut);

        $manifest = [
            'name' => $companyName . ' HRIS',
            'short_name' => mb_substr($companyName, 0, 20),
            'description' => 'Sistem Informasi Sumber Daya Manusia Terpadu ' . $companyName,
            'start_url' => url('dashboard'),
            'scope' => url(''),
            'display' => 'standalone',
            'orientation' => 'portrait',
            'background_color' => '#f4f6fa',
            'theme_color' => '#0b2135',
            'icons' => $icons,
            // Retain the original attendance shortcut alongside the app-wide quick menu.
            'shortcuts' => $shortcuts,
        ];
        $body = json_encode($manifest, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_INVALID_UTF8_SUBSTITUTE);
        if (!is_string($body)) {
            $this->fail(500);
        }

        $etag = '"' . hash('sha256', $body) . '"';
        header('Content-Type: application/manifest+json; charset=utf-8');
        header('Cache-Control: public, max-age=300, must-revalidate');
        header('ETag: ' . $etag);
        if (trim((string) ($_SERVER['HTTP_IF_NONE_MATCH'] ?? '')) === $etag) {
            http_response_code(304);
            exit;
        }
        header('Content-Length: ' . strlen($body));
        echo $body;
        exit;
    }

    /** Serve only the currently configured company logo, never an arbitrary upload. */
    public function logo(): never
    {
        $path = \company_logo_path();
        if ($path === null) {
            $this->fail(404);
        }

        $info = @getimagesize($path);
        $bytes = @file_get_contents($path);
        if (!is_array($info) || !is_string($bytes)) {
            $this->fail(404);
        }

        $this->sendImage((string) ($info['mime'] ?? 'application/octet-stream'), $bytes);
    }

    /** Serve the uploaded company mark, or a generic app mark when none is configured. */
    public function icon(string $requestedSize): never
    {
        $size = (int) $requestedSize;
        if (!in_array($size, [32, 192, 512], true)) {
            $this->fail(404);
        }

        $path = \company_logo_path();
        if ($path === null) {
            $this->sendPlaceholderIcon($size);
        }

        $info = @getimagesize($path);
        $bytes = @file_get_contents($path);
        if (!is_array($info) || !is_string($bytes)) {
            $this->fail(404);
        }
        $mime = (string) ($info['mime'] ?? 'application/octet-stream');
        $sourceWidth = (int) ($info[0] ?? 0);
        $sourceHeight = (int) ($info[1] ?? 0);
        if ($sourceWidth < 1 || $sourceHeight < 1 || $sourceWidth * $sourceHeight > 16_000_000
            || !function_exists('imagecreatefromstring') || !function_exists('imagepng')) {
            // Uploads remain usable even on hosts without GD; browsers can scale the original.
            $this->sendImage($mime, $bytes);
        }

        $source = @imagecreatefromstring($bytes);
        if (!$source) {
            $this->sendImage($mime, $bytes);
        }

        $canvas = imagecreatetruecolor($size, $size);
        if (!$canvas) {
            imagedestroy($source);
            $this->sendImage($mime, $bytes);
        }
        $white = imagecolorallocate($canvas, 255, 255, 255);
        imagefilledrectangle($canvas, 0, 0, $size - 1, $size - 1, $white);

        // Keep the uploaded mark inside Android's maskable-icon safe area.
        $safeSize = $size === 32 ? 28 : (int) floor($size * 0.72);
        $scale = min($safeSize / $sourceWidth, $safeSize / $sourceHeight);
        $width = max(1, (int) round($sourceWidth * $scale));
        $height = max(1, (int) round($sourceHeight * $scale));
        $x = (int) floor(($size - $width) / 2);
        $y = (int) floor(($size - $height) / 2);

        imagealphablending($canvas, true);
        imagecopyresampled($canvas, $source, $x, $y, 0, 0, $width, $height, $sourceWidth, $sourceHeight);
        ob_start();
        $encoded = imagepng($canvas);
        $png = (string) ob_get_clean();
        imagedestroy($canvas);
        imagedestroy($source);

        if (!$encoded || $png === '') {
            $this->sendImage($mime, $bytes);
        }
        $this->sendImage('image/png', $png);
    }

    /** Generate a neutral building icon only when no company logo is configured. */
    private function sendPlaceholderIcon(int $size): never
    {
        if (!function_exists('imagecreatetruecolor') || !function_exists('imagepng')) {
            $this->sendImage('image/svg+xml', $this->placeholderSvg($size));
        }

        $canvas = imagecreatetruecolor($size, $size);
        if (!$canvas) {
            $this->sendImage('image/svg+xml', $this->placeholderSvg($size));
        }
        $navy = imagecolorallocate($canvas, 11, 33, 53);
        $white = imagecolorallocate($canvas, 255, 255, 255);
        $teal = imagecolorallocate($canvas, 20, 184, 166);
        imagefilledrectangle($canvas, 0, 0, $size - 1, $size - 1, $navy);
        imagefilledrectangle($canvas, (int) round($size * 0.29), (int) round($size * 0.20), (int) round($size * 0.71), (int) round($size * 0.80), $white);

        $windowWidth = max(1, (int) round($size * 0.075));
        $windowHeight = max(1, (int) round($size * 0.065));
        foreach ([0.38, 0.50, 0.62] as $column) {
            foreach ([0.32, 0.46, 0.59] as $row) {
                $centerX = (int) round($size * $column);
                $centerY = (int) round($size * $row);
                imagefilledrectangle(
                    $canvas,
                    $centerX - intdiv($windowWidth, 2),
                    $centerY - intdiv($windowHeight, 2),
                    $centerX + intdiv($windowWidth, 2),
                    $centerY + intdiv($windowHeight, 2),
                    $navy
                );
            }
        }
        imagefilledrectangle($canvas, (int) round($size * 0.46), (int) round($size * 0.67), (int) round($size * 0.54), (int) round($size * 0.80), $teal);

        ob_start();
        $encoded = imagepng($canvas);
        $png = (string) ob_get_clean();
        imagedestroy($canvas);
        if (!$encoded || $png === '') {
            $this->sendImage('image/svg+xml', $this->placeholderSvg($size));
        }
        $this->sendImage('image/png', $png);
    }

    private function placeholderSvg(int $size): string
    {
        return '<svg xmlns="http://www.w3.org/2000/svg" width="' . $size . '" height="' . $size . '" viewBox="0 0 512 512">'
            . '<rect width="512" height="512" fill="#0b2135"/>'
            . '<path fill="#fff" d="M148 102h216v308H148z"/>'
            . '<path fill="#0b2135" d="M184 146h34v34h-34zm76 0h34v34h-34zm76 0h34v34h-34zM184 217h34v34h-34zm76 0h34v34h-34zm76 0h34v34h-34zM184 288h34v34h-34zm76 0h34v34h-34zm76 0h34v34h-34z"/>'
            . '<path fill="#14b8a6" d="M236 342h40v68h-40z"/>'
            . '</svg>';
    }

    private function sendImage(string $mime, string $bytes): never
    {
        if (!in_array($mime, ['image/jpeg', 'image/png', 'image/webp', 'image/svg+xml'], true)) {
            $this->fail(415);
        }

        $etag = '"' . hash('sha256', $bytes) . '"';
        header('Content-Type: ' . $mime);
        header('Cache-Control: public, max-age=300, must-revalidate');
        header('ETag: ' . $etag);
        header('X-Content-Type-Options: nosniff');
        if (trim((string) ($_SERVER['HTTP_IF_NONE_MATCH'] ?? '')) === $etag) {
            http_response_code(304);
            exit;
        }
        header('Content-Length: ' . strlen($bytes));
        echo $bytes;
        exit;
    }

    private function fail(int $status): never
    {
        http_response_code($status);
        header('Cache-Control: no-store');
        exit;
    }
}
