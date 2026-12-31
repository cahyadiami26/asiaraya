# Login Google di aplikasi Android

Dokumen ini menjelaskan cara menyambungkan login Google native Android dengan akun yang sudah digunakan di HRIS live. Login web tidak diganti: web tetap memakai OAuth authorization-code callback dan sesi PHP, sedangkan aplikasi Android menukar **Google ID token** menjadi bearer/refresh token API.

## 1. Endpoint HRIS

```http
POST /api/v1/auth/google
Content-Type: application/json
```

Request:

```json
{
  "id_token": "<Google ID token>",
  "device_name": "Pixel 8",
  "platform": "android",
  "app_version": "1.0.0"
}
```

`id_token` wajib. `device_name`, `platform`, dan `app_version` opsional; nilai platform sebaiknya `android`.

Respons berhasil sama bentuknya dengan login kata sandi (`POST /api/v1/auth/login`):

```json
{
  "success": true,
  "data": {
    "tokens": {
      "token_type": "Bearer",
      "access_token": "ar_…",
      "expires_at": "2026-10-29T12:00:00+07:00",
      "expires_in": 28800,
      "refresh_token": "arr_…",
      "refresh_expires_at": "2026-11-28T04:00:00+07:00"
    },
    "employee": {
      "id": 42,
      "employee_code": "ARG-042",
      "full_name": "Nama Karyawan",
      "email": "karyawan@asiaraya.co.id",
      "is_active": true
    }
  },
  "meta": { "request_id": "req_…", "server_time": "…", "version": "…" }
}
```

| HTTP | `code` | Penanganan aplikasi |
|---|---|---|
| 401 | `INVALID_GOOGLE_TOKEN` | Token tidak valid/kedaluwarsa; minta pengguna mencoba login Google lagi. |
| 403 | `GOOGLE_ACCOUNT_NOT_ALLOWED` | Email belum cocok dengan karyawan aktif atau identitas Google sudah terhubung ke karyawan lain; arahkan ke HR. |
| 403 | `GOOGLE_LOGIN_DISABLED` | Login Google dimatikan oleh pengaturan HRIS; tampilkan login kata sandi. |
| 422 | `VALIDATION_ERROR` | Request tidak lengkap atau `id_token` terlalu panjang. |
| 429 | `TOO_MANY_ATTEMPTS` | Batasi percobaan dan izinkan mencoba lagi setelah satu menit. |
| 503 | `GOOGLE_LOGIN_UNAVAILABLE` | Client ID belum dikonfigurasi di server. |
| 503 | `GOOGLE_VERIFICATION_UNAVAILABLE` | Server tidak dapat mengambil kunci verifikasi Google atau OpenSSL tidak tersedia; tampilkan tombol coba lagi, jangan menyebut token salah. |

Setelah berhasil, semua endpoint yang memerlukan login tetap memakai:

```http
Authorization: Bearer <access_token>
```

Refresh dan logout tetap menggunakan `/api/v1/auth/refresh` dan `/api/v1/auth/logout`.

## 2. Aturan identitas dan konfigurasi Google

1. Gunakan **Google Cloud project yang sama** dengan login Google web live.
2. Di HRIS, pastikan `Pengaturan → Integrasi Google` mengizinkan login dan memiliki Google **Web OAuth Client ID**. Nilai ID ini tersedia untuk aplikasi Android (bukan rahasia); client secret tetap hanya di server.
3. Di Google Cloud Console, tambahkan OAuth Client jenis **Android** untuk package name aplikasi yang sebenarnya. Daftarkan SHA-1 signing certificate untuk debug dan release/Play App Signing. Client Android ini mengotorisasi aplikasi berdasarkan package + sertifikat.
4. Pada Android, `serverClientId` harus diisi dengan **Web OAuth Client ID yang sama persis dengan `google_client_id` HRIS**, bukan Android OAuth Client ID. ID token akan memiliki audience tersebut, yang diverifikasi backend.
5. Jangan menaruh Google client secret di APK. Jangan mengirim email/Google ID saja untuk login; backend hanya menerima ID token Google yang tanda tangan dan klaimnya valid.
6. Backend memerlukan ekstensi PHP OpenSSL serta outbound HTTPS ke `www.googleapis.com/oauth2/v3/certs` melalui cURL atau PHP streams (`allow_url_fopen`). Kunci publik Google di-cache di `storage/cache/google-jwks.json`; direktori `storage/cache` sebaiknya dapat ditulis proses PHP agar pengambilan kunci tidak diulang setiap login.
7. Setelah tanda tangan, issuer, audience, masa berlaku, dan `email_verified` lolos verifikasi, server mencocokkan email terverifikasi dengan `employees.email` karyawan berstatus `ACTIVE`, menyimpan `sub` Google ke `employees.google_id`, lalu menerbitkan token API. Akun HRIS tidak dibuat otomatis.

Skema sudah memiliki `employees.google_id`; untuk instalasi yang memakai skema repo terbaru tidak diperlukan tabel/kolom tambahan.

## 3. Dependensi Android

Gunakan versi stabil yang dikelola di version catalog proyek Android:

```kotlin
dependencies {
    implementation("androidx.credentials:credentials:<stable>")
    implementation("androidx.credentials:credentials-play-services-auth:<stable>")
    implementation("com.google.android.libraries.identity.googleid:googleid:<stable>")
}
```

Tambahkan `GOOGLE_WEB_CLIENT_ID` sebagai BuildConfig value (Client ID adalah identifier publik, bukan secret). Jangan hard-code client secret.

## 4. Mengambil ID token dengan Credential Manager

Contoh berikut menggunakan pilihan akun tersimpan Credential Manager. Panggil dari coroutine/UI event dan gunakan Activity context agar alur pemilihan akun dapat ditampilkan.

```kotlin
import android.app.Activity
import androidx.credentials.CredentialManager
import androidx.credentials.CustomCredential
import androidx.credentials.GetCredentialRequest
import com.google.android.libraries.identity.googleid.GetGoogleIdOption
import com.google.android.libraries.identity.googleid.GoogleIdTokenCredential

suspend fun requestGoogleIdToken(activity: Activity): String {
    val googleOption = GetGoogleIdOption.Builder()
        .setFilterByAuthorizedAccounts(false)
        .setServerClientId(BuildConfig.GOOGLE_WEB_CLIENT_ID)
        .setAutoSelectEnabled(false)
        .build()

    val request = GetCredentialRequest.Builder()
        .addCredentialOption(googleOption)
        .build()

    val result = CredentialManager.create(activity).getCredential(activity, request)
    val credential = result.credential
    check(
        credential is CustomCredential &&
            credential.type == GoogleIdTokenCredential.TYPE_GOOGLE_ID_TOKEN_CREDENTIAL
    ) { "Kredensial Google tidak berisi ID token." }

    return GoogleIdTokenCredential.createFrom(credential.data).idToken
}
```

Tangani pembatalan pengguna sebagai pembatalan biasa (jangan tampilkan error server). Bila perangkat tidak memiliki kredensial tersimpan, tampilkan fallback **Sign in with Google** menggunakan `GetSignInWithGoogleOption` dari Credential Manager sesuai dokumentasi Google Identity untuk versi dependency yang dipakai.

## 5. Memanggil endpoint dan menyimpan sesi

Contoh model Retrofit dengan `kotlinx.serialization`:

```kotlin
import kotlinx.serialization.SerialName
import kotlinx.serialization.Serializable

@Serializable
data class GoogleLoginRequest(
    @SerialName("id_token") val idToken: String,
    @SerialName("device_name") val deviceName: String? = null,
    val platform: String = "android",
    @SerialName("app_version") val appVersion: String? = null,
)

interface AuthApi {
    @POST("api/v1/auth/google")
    suspend fun loginWithGoogle(@Body request: GoogleLoginRequest): ApiEnvelope<AuthSession>
}
```

Urutan di repository/ViewModel:

1. Panggil `requestGoogleIdToken(activity)`.
2. Kirim hasilnya ke `POST /api/v1/auth/google` bersama nama perangkat dan versi aplikasi.
3. Pada HTTP 200, simpan **access token, refresh token, masa berlaku, dan profil** dengan mekanisme sesi terenkripsi yang juga dipakai login kata sandi.
4. Buang ID token Google setelah request. Jangan menyimpan ID token Google sebagai sesi HRIS dan jangan mencetak token/body ke log.
5. Arahkan pengguna ke Shell/Beranda. Semua request berikutnya memakai bearer token HRIS.
6. Saat logout, panggil endpoint logout HRIS dan hapus token/cache lokal. Bila produk ingin meminta pemilihan ulang akun Google, panggil `CredentialManager.clearCredentialState(...)` sebagai tambahan; ini tidak menggantikan logout API.

Aplikasi tetap harus menyediakan login kata sandi sebagai opsi/fallback. Jika endpoint mengembalikan 503 karena verifikasi Google sedang terganggu, tampilkan **Coba lagi** atau tawarkan login kata sandi; jangan menyimpulkan akun pengguna salah.

## 6. Checklist uji

- [ ] ID token dari Google Web Client ID yang benar menghasilkan pasangan token API dan profil karyawan.
- [ ] Karyawan aktif yang sudah login Google di web dapat memakai email Google yang sama di Android.
- [ ] ID token dengan tanda tangan rusak, audience berbeda, issuer salah, atau sudah kedaluwarsa ditolak (`401`).
- [ ] Email belum terdaftar atau karyawan tidak aktif ditolak (`403`); tidak ada akun karyawan baru yang dibuat.
- [ ] Jika `google_login_enabled` dimatikan, endpoint menolak login Google tetapi login kata sandi tetap tersedia.
- [ ] Token API yang diterbitkan dapat dipakai ke `GET /api/v1/auth/me`, di-refresh, dan dicabut lewat logout.
- [ ] Log aplikasi, crash report, dan analytics tidak memuat ID token, access token, refresh token, atau header Authorization.

Lihat juga kontrak API di [`openapi.yaml`](openapi.yaml) dan workflow Android di [`workflow/19-rest-api-android.md`](workflow/19-rest-api-android.md).
