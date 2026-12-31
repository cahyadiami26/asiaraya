# HRIS Enterprise — PT Asia Raya Group

Sistem Informasi Sumber Daya Manusia terpadu: data kepegawaian, jadwal & shift,
presensi geofence + selfie (PWA), lembur, cuti, komponen gaji, klaim &
reimbursement, papan pengumuman + notifikasi in-app, serta payroll multi-unit
dengan slip gaji ber-QR.

* **Backend** — PHP 8 (native, tanpa framework), arsitektur MVC ringan buatan sendiri
* **Database** — MySQL 8 / MariaDB 10.4+
* **PDF** — dompdf, dipasang **manual** di `vendor/dompdf` (bukan via Composer)
* **QR code** — library online (`qrserver`) dengan fallback lokal `phpqrcode`
* **UI** — CSS & JS tulisan sendiri, tanpa framework/CDN, responsif (mobile-first PWA)

---

## 1. Status pengembangan (batch)

| Batch | Cakupan | Status |
|-------|---------|--------|
| **1** | Fondasi: autentikasi (username/password + Google), RBAC (HR Administrator/Administrator/FIN/Karyawan), layout & design system, dashboard HR / Finance / Karyawan, profil, pencarian, notifikasi, mesin approval 2 tahap, installer | ✅ selesai |
| **2** | Pengaturan perusahaan, unit organisasi (business unit, departemen, posisi, logo), format ID karyawan otomatis, direktori & CRUD karyawan (kontrak, foto, resign) | ✅ selesai |
| **3** | Shift & jadwal kerja, penjadwalan per unit/departemen/karyawan (matriks harian), pengajuan & approval perubahan jadwal 2 tahap | ✅ selesai |
| **4** | Presensi PWA (GPS geofence + selfie ber-cap waktu), live monitoring, presensi harian, rekap bulanan + export CSV, pengaturan toleransi/denda/alpha | ✅ selesai |
| **5** | Lembur: pengajuan mandiri, approval dua tahap, lembur terjadwal massal, jam aktual, rekap & export CSV | ✅ selesai |
| **6** | Cuti: jenis & jatah, saldo tahunan (carry over), pengajuan + lampiran, approval dua tahap, integrasi presensi | ✅ selesai |
| **7** | Komponen gaji: master tunjangan/potongan, penugasan per karyawan/unit/departemen, simulasi take-home (PPh 21 TER/flat/progresif + BPJS), pengaturan payroll & BPJS | ✅ selesai |
| **8** | Payroll: periode per unit, kalkulasi slip dari presensi/lembur/komponen, rekap per departemen, slip gaji PDF ber-QR + verifikasi publik, alur HR → FIN → PAID | ✅ selesai |
| **9** | Laporan & cetak (PDF & CSV Excel-ready) untuk presensi/lembur/cuti/payroll, log aktivitas (audit trail) + retensi, pengaturan lanjutan (penandatangan laporan) | ✅ selesai |
| **10** | Keamanan akun & sesi: reset kata sandi mandiri (tautan sekali pakai), ganti sandi dengan verifikasi sandi lama, "ingat perangkat" 30 hari, batas sesi 8 jam / idle 2 jam, proteksi brute-force | ✅ selesai |
| **11** | Klaim & reimbursement: kategori dengan plafon, pengajuan + bukti, persetujuan atasan → HR/Finance, aksi massal, export CSV, integrasi otomatis ke slip payroll | ✅ selesai |
| **12** | Pengumuman & notifikasi in-app: papan pengumuman dengan audiens (semua/unit/departemen/jabatan/peran), jadwal terbit, pin, pelacakan dibaca, pusat notifikasi + lonceng | ✅ selesai |
| **13** | Penilaian kinerja: periode penilaian (self → atasan → kalibrasi HR → tutup), master indikator berbobot, self assessment karyawan, penilaian atasan, kalibrasi/nilai final + rating A–E, riwayat & konfirmasi hasil, export CSV/PDF | ✅ selesai |
| **14** | Pelatihan & sertifikasi: katalog program (kategori, durasi, biaya), jadwal sesi dengan kuota & pendaftaran daring, nominasi peserta oleh HR, presensi, nilai, sertifikat PDF, riwayat & sertifikat karyawan, export CSV | ✅ selesai |
| **15** | Rekrutmen & onboarding (ATS): lowongan multi-unit dengan kuota & status, pipeline pelamar APPLIED → SCREENING → INTERVIEW → OFFER, jadwal & pewawancara, rating, CV, konversi otomatis pelamar diterima menjadi karyawan (NIK, akun, notifikasi), export CSV | ✅ selesai |
| **16** | Offboarding & exit: pengunduran diri mandiri, PHK/akhir kontrak/pensiun oleh HR, persetujuan atasan → HR, checklist serah terima (aset, dokumen, akses, keuangan), exit interview + penyelesaian akhir, penonaktifan karyawan otomatis, export CSV | ✅ selesai |
| **17** | Register aset & BAST offboarding: daftar aset/inventaris yang dipegang karyawan (kode, qty, kondisi), status pengembalian per item, **BAST PDF** bertanda tangan, blokir penutupan offboarding bila aset belum kembali, serta halaman **Reset Sistem** (bersihkan data uji, akun admin dipertahankan) | ✅ selesai |
| **17.1** | Penyempurnaan: **target pengumuman berlapis** (unit bisnis, departemen, jabatan, peran, dan karyawan tertentu — bisa dikombinasikan) serta **denda keterlambatan progresif** berbasis tier 0–1 jam, 1–2 jam, 2–3 jam, dan >3 jam dengan batas & nominal yang dapat diatur | ✅ selesai |
| **18** | Email & penjadwal: konfigurasi SMTP (SSL/STARTTLS) + email uji, antrean email keluar dengan template ber-kop perusahaan (pengingat kontrak, sisa cuti, pengumuman, reset sandi), kirim ulang/batal, serta **cron job** (antrean email, pengingat kontrak H-N, pengingat sisa cuti, notifikasi pengumuman terjadwal) lengkap dengan riwayat eksekusi, mode otomatis, dan endpoint cron bertoken | ✅ selesai |
| **19** | Dokumen karyawan & riwayat jabatan: arsip digital berjenis (KTP, NPWP, KK, ijazah, sertifikat, kontrak, SK, BPJS, SIM, paspor) dengan nomor, masa berlaku, penanda rahasia, verifikasi HR + alasan penolakan, pencarian/filter/pagination, unggah mandiri karyawan, serta **riwayat jabatan** (pengangkatan, promosi, mutasi, demosi, kontrak, gaji, status) bertanggal efektif dengan snapshot organisasi dan penyelarasan data karyawan otomatis, plus job pengingat dokumen kedaluwarsa | ✅ selesai |
| **20** | Pajak & jaminan sosial: rekap PPh 21 setahun (biaya jabatan, PTKP, PKP, lapisan UU HPP), **bukti potong 1721-A1 PDF ber-QR** dengan verifikasi publik, penerbitan massal + penarikan, **export CSV siap olah e-SPT (1721-I)**, serta **rekap BPJS** Kesehatan & Ketenagakerjaan per program (KES, JHT, JP, JKK, JKM — porsi karyawan vs perusahaan), tren bulanan, kelengkapan nomor peserta, dan cetak PDF/CSV | ✅ selesai |
| **20.1** | Konfigurasi tampilan menu: berkas `app/config/menu.php` untuk meng-enable/disable setiap item & grup menu, plus tab **Pengaturan → Menu Navigasi** untuk mengaturnya dari aplikasi (per item/grup, item terkunci selalu tampil, tombol “Tampilkan Semua” & “Bawaan Config”) | ✅ selesai |
| **21** | **REST API `/api/v1` untuk aplikasi Android karyawan**: login token perangkat (bearer + refresh 30 hari, dapat dicabut), pengumuman, jadwal & pengajuan tukar shift, presensi online (geofence + selfie, `Idempotency-Key`), data presensi bulanan, lembur, cuti, slip gaji & bukti potong 1721-A1 (PDF via token atau URL bertanda tangan), klaim biaya, notifikasi, serta **kotak masuk persetujuan** (cuti/lembur/jadwal/klaim) untuk atasan langsung, HR, dan Finance — dilengkapi `docs/openapi.yaml` | ✅ selesai |
| **21.1** | Perbaikan: **dropdown departemen** pada tambah/ubah karyawan kini mengikuti unit bisnis yang dipilih (sebelumnya kosong karena atribut unit tidak ikut terkirim), plus **informasi shift pada presensi harian** diambil dari jadwal sehingga tidak lagi “Tanpa shift” sebelum karyawan check-in | ✅ selesai |
| **21.2** | Perbaikan privasi: pemberitahuan akun demo dihapus dari form login, dan data pengajuan (lembur, cuti, perubahan jadwal) hanya terlihat oleh pemiliknya — antrean persetujuan hanya untuk atasan langsung yang punya bawahan dan HR | ✅ selesai |
| **21.3** | Perbaikan: notifikasi persetujuan lembur ke atasan langsung tidak lagi berujung **403** — halaman `/overtime` kini bisa dibuka atasan (cakupan tim, tombol HR disembunyikan), begitu juga `/leave` dan `/schedules/requests` untuk atasan ber-peran FIN | ✅ selesai |
| **21.4** | Perbaikan: **ID karyawan otomatis** pada formulir tambah karyawan kini benar-benar mengikuti format di halaman *Organisasi → Format ID* (business unit + departemen pilihan), berubah langsung saat unit diganti, dan diterbitkan ulang dari counter saat disimpan sehingga tidak lagi memunculkan “ID karyawan sudah digunakan” | ✅ selesai |
| **21.5** | Perbaikan: **menu peran FIN** dilengkapi — grup *Layanan Mandiri* (profil, presensi, jadwal, pengajuan lembur & cuti, klaim, slip gaji, dokumen, riwayat jabatan, bukti potong) serta menu **Persetujuan Payroll** dengan badge antrean; peran HR ikut mendapat layanan mandiri yang sama | ✅ selesai |
| **21.6** | Perbaikan alur persetujuan: pengajuan milik **HR sendiri** (cuti, lembur, perubahan jadwal, klaim, offboarding) tidak lagi menggantung menunggu persetujuan diri sendiri — persetujuan atasan langsung menjadi **final**; larangan *self-approval* kini juga berlaku di offboarding dan aksi massal lembur; pengajuan yang tidak akan punya approver ditolak saat dibuat; tombol/centang keputusan hanya tampil bila pengguna benar-benar berhak | ✅ selesai |
| **21.7** | Penyempurnaan 21.6: pengajuan milik HR **selalu selesai di atasan langsung** (tidak menunggu HR walaupun ada akun HR lain), klaim milik HR/Finance juga berhenti di atasan, dan pengajuan lama yang telanjur `MANAGER_APPROVED` diselesaikan otomatis oleh **migrasi skema 24** — saldo cuti langsung terpotong, shift ditulis, lembur masuk payroll, klaim siap dibayar | ✅ selesai |
| **21.8** | **API profil karyawan** `GET /api/v1/me/profile`: identitas & status kepegawaian, masa kerja, kontrak (sisa hari + peringatan ≤ 60 hari), unit/departemen/jabatan, atasan langsung, kontak, data pribadi, payroll & bank (nomor rekening tersamar), saldo cuti tahun berjalan, serta ringkasan dokumen — dipakai layar *Profil & Pengaturan* aplikasi Android yang sebelumnya hanya memuat data sesi | ✅ selesai |
| **21.9** | Perbaikan **dashboard karyawan**: tabel *Riwayat Presensi* kini menampilkan **minggu berjalan** (Senin–Minggu) dengan tujuh baris tetap — shift terjadwal, jam masuk/keluar, durasi kerja, dan status per hari, baris hari ini disorot, plus ringkasan hadir/terlambat/cuti/alpha/jam kerja minggu tersebut. Hari tanpa baris presensi ditandai “Belum tercatat” (bukan alpha) | ✅ selesai |
| **21.10** | **Perbaikan data karyawan di aplikasi Android**: endpoint profil kini menerima alias path (`/api/v1/me`, `/api/v1/profile`), menyertakan blok datar `employee` (bentuk sama dengan `login`/`auth/me`), dan `/auth/me` membawa data kepegawaian lengkap (nama panggilan, status, kontrak, masa kerja, data pribadi, organisasi, atasan + email/jabatan) sehingga layar *Data Karyawan* terisi walau hanya memanggil satu endpoint. Header `Authorization` juga dibaca dari `REDIRECT_HTTP_AUTHORIZATION` (Apache/mod_rewrite) | ✅ selesai |
| **21.11** | **Perbaikan kepala slip gaji**: kop PDF, halaman detail, halaman verifikasi QR, dan PDF dari aplikasi Android kini mencetak **nama perusahaan** (badan hukum dari tabel `companies` unit karyawan, cadangan pengaturan `company_*`) dan **unit bisnis tempat karyawan terdaftar** (`employees.business_unit_id`) — sebelumnya unit diambil dari periode payroll sehingga bisa salah bila karyawan dipindahkan unit. Unit periode tetap ditampilkan sebagai keterangan bila berbeda | ✅ selesai |
| **21.12** | **Role Administrator** berada di bawah HR Administrator dan mewarisi hak operasional serta persetujuan HR (termasuk API, antrean approvals, dashboard, dan menu HR); khusus **Menu Navigasi** hanya dapat dilihat/diatur oleh HR Administrator, dengan proteksi juga pada akses URL dan POST langsung | ✅ selesai |

Seluruh dua puluh satu batch (plus penyempurnaan 17.1, 20.1, 21.1, 21.2, 21.3, 21.4, 21.5, 21.6, 21.7, 21.8, 21.9, 21.10, 21.11 & 21.12) sudah aktif — tidak ada lagi tautan mati atau menu
"Segera". Skema database dipasang sejak batch 1 sehingga setiap batch baru
cukup menambah query, rute, dan tampilan; penambahan tabel baru mengikuti
migrasi otomatis bernomor versi (`Schema::VERSION`).

---

## 2. Instalasi produksi (Apache/Nginx + PHP-FPM + MySQL)

### 2.1 Kebutuhan server
* PHP **8.0+** dengan ekstensi: `pdo_mysql`, `mbstring`, `gd`, `fileinfo`, `json`, `zip`, `dom`
  (opsional: `curl` untuk Google SSO dan QR online)
* MySQL 8 / MariaDB 10.4+
* Web server Apache (mod_rewrite) atau Nginx

### 2.2 Langkah
1. Upload seluruh repository ke server, arahkan **document root** ke folder `public/`.
2. **Pustaka pihak ketiga sudah disertakan** di `vendor/` (dipasang manual, bukan Composer):

```
vendor/autoload.php    # autoloader manual (PSR-4 + classmap dompdf)
vendor/dompdf/         # dompdf 3.1.6 (LGPL-2.1) + font DejaVu Sans/Serif
vendor/php-font-lib/   # dompdf/php-font-lib 1.0.2
vendor/php-svg-lib/    # dompdf/php-svg-lib 1.0.2
vendor/html5-php/      # masterminds/html5 2.12.0
vendor/phpqrcode/      # fallback QR lokal
```

   Tidak ada langkah `composer install`. Autoloader `app/bootstrap.php` memetakan
   namespace `Dompdf`, `FontLib`, `Svg`, dan `Masterminds` ke folder di atas, termasuk
   `vendor/dompdf/lib/Cpdf.php`. Bila ingin memperbarui dompdf, ganti isi `vendor/dompdf`
   (tag `v3.1.6`) beserta ketiga dependensinya.

3. QR code slip gaji memakai **API online** `api.qrserver.com` (default) dan otomatis
   beralih ke `vendor/phpqrcode` bila server tidak dapat mengakses internet. Hasil QR
   di-cache di `storage/uploads/qr/`.

4. Beri izin tulis pada `storage/`:

```bash
chmod -R 775 storage app/config
```

5. Buka `https://domain-anda/install.php`, isi kredensial MySQL, jalankan instalasi.
   Installer melewati data demo bila tabel karyawan sudah berisi data untuk mencegah
   duplikasi. Gunakan seeding installer **atau** impor `database/demo-data.sql`, jangan keduanya.
   Atau salin `app/config/env.example.php` → `app/config/env.php` lalu import skema:

```bash
mysql -u user -p asiaraya_hris < database/schema.sql
```

6. **Hapus/rename `public/install.php`** setelah selesai.
7. Login pertama: `hr@asiaraya.co.id` / `Password123!` (ganti kata sandi segera).

### 2.2.1 Berkas konfigurasi & data demo di repository
* `app/config/env.php` **ikut di-commit** sebagai profil pratinjau (SQLite +
  `demo_mode`, tanpa kredensial). Aman dibaca siapa pun; jangan menaruh kata
  sandi produksi di sana — pakai environment variables `HRIS_*`
  (`HRIS_DB_HOST`, `HRIS_DB_DATABASE`, `HRIS_DB_USERNAME`, `HRIS_DB_PASSWORD`,
  `HRIS_GOOGLE_CLIENT_SECRET`, dst.). Daftar kunci lengkap ada di
  `app/config/env.example.php`.
* `database/demo-data.sql` — **dump data demo** (39.953 baris pada 45 tabel
  berisi — dari 50 tabel skema, `INSERT` saja, ±20 MB) untuk MySQL/MariaDB,
  dibuat dari database pratinjau:

```bash
mysql -u user -p asiaraya_hris < database/schema.sql
mysql -u user -p asiaraya_hris < database/demo-data.sql
```

  Berkas diawali `SET SESSION sql_mode = 'NO_BACKSLASH_ESCAPES'` agar isi JSON
  (mis. snapshot BAST) tersimpan apa adanya. Impor ke database kosong.
* `database/demo-preview.sqlite` — salinan database SQLite pratinjau untuk
  menjalankan aplikasi tanpa instalasi:

```bash
cp database/demo-preview.sqlite storage/database.sqlite
```

  Memperbarui kedua berkas di atas setelah mengubah data demo:
  `node tools/preview/gen-dump.mjs` (membaca `storage/database.sqlite`).

* Isi data demo sepenuhnya fiktif (118 karyawan contoh, 5 pengajuan offboarding,
  presensi ±20.900 baris untuk 9 bulan, pelatihan, rekrutmen, BAST,
  135 dokumen kepegawaian dengan berkas PDF contoh, 24 catatan riwayat jabatan,
  **36 periode payroll (999 slip, Feb–Okt 2026) beserta 75 bukti potong
  1721-A1**, 135 email pada antrean keluar beserta riwayat cron). Untuk memulai
  dari nol, login sebagai HR lalu buka **Reset Sistem** (`/system/reset`).
* Driver email pada profil demo adalah **Log berkas** — email otomatis tetap
  terlihat di `/mail` (status *Terkirim*) tetapi hanya dicatat ke
  `storage/logs/mail.log`, tidak dikirim ke alamat asli. Isi kredensial SMTP
  sungguhan di **Pengaturan → Email** bila ingin pengiriman nyata.

### 2.3 Login dengan Google (semua domain)
1. Siapkan layar izin OAuth dan pilih audiens **External** bila karyawan memakai akun
   Google di luar domain Workspace perusahaan. Saat status masih *Testing*, masukkan
   akun penguji di daftar **Test users**.
2. Buat OAuth Client bertipe **Web application**. Daftarkan URI callback HTTPS penuh,
   misalnya `https://domain-anda/login/google/callback` (harus sama persis dengan
   `HRIS_GOOGLE_REDIRECT_URI` pada server).
3. Simpan Client ID pada **Pengaturan HR & Payroll → Integrasi & Login**. Simpan
   Client Secret dan redirect URI di environment server (`HRIS_GOOGLE_CLIENT_SECRET`
   dan `HRIS_GOOGLE_REDIRECT_URI`); jangan commit secret ke repository.
4. Akun Google dari **domain mana pun** dapat digunakan. Login hanya berhasil bila
   email Google terverifikasi cocok dengan `employees.email` karyawan berstatus
   `ACTIVE`; akun tidak dibuat otomatis.

---

## 2.4 Modul Batch 2

### Unit Organisasi (`/organisation`)
* Tab **Business Unit** — kode unik (dipakai token `{BU}`), tipe, kota, alamat,
  koordinat + radius geofence, cut-off & tanggal pembayaran payroll per unit, logo.
* Tab **Departemen** — kode (token `{DEPT}`), kepala departemen, filter per unit.
* Tab **Posisi & Level** — standar gaji pokok yang otomatis mengisi form karyawan.
* Penghapusan dijaga: unit/departemen/posisi yang masih dipakai akan menolak
  dihapus dengan pesan dependensi; gunakan status nonaktif sebagai alternatif.

### Format ID Karyawan
* Pola default `ARG-{BU}-{SEQ:4}` → `ARG-JKT-0124`.
* Token tersedia: `{COMPANY}` `{BU}` `{DEPT}` `{YEAR}` `{YY}` `{MONTH}` `{SEQ:n}`.
* Nomor urut disimpan di tabel `id_sequences`; cakupan `BU` (per unit) atau
  `GLOBAL`. Counter di-seed otomatis dari data karyawan yang sudah ada, sehingga
  aman diterapkan pada database lama. Menyimpan format baru mereset counter.

### Data Karyawan (`/employees`)
* Direktori dengan pencarian, filter unit/departemen/status/flag, pengurutan, dan
  paginasi 15 baris.
* Kartu ringkas: karyawan aktif, kontrak ≤ 45 hari, habis kontrak, resign.
* Form tambah/ubah dibagi per bagian: identitas, penempatan & atasan langsung,
  kontrak & remunerasi (`PKWT`/`Magang`/`Outsourcing` wajib tanggal akhir),
  bank/BPJS/NPWP, role & kata sandi, serta foto (GD resize ≤ 640 px).
* Halaman detail: masa kerja, status kontrak, presensi bulan ini, saldo cuti,
  slip gaji terakhir, log aktivitas, dan aksi **tandai resign** (soft, data tetap).
* Flag kontrak diperbarui otomatis saat direktori dibuka.
* Impor roster XLSX tersedia lewat `php database/import_employees.php` (dry-run)
  dan `--apply`; pemetaan, batasan, serta opsi update dijelaskan di
  [`docs/workflow/03-kepegawaian.md`](docs/workflow/03-kepegawaian.md).

---

## 2.5 Modul Batch 3

### Jadwal Kerja & Shift (`/shifts`)
* Kartu shift: jam masuk/pulang, durasi kerja bersih (dikurangi istirahat), jam
  istirahat, toleransi keterlambatan, hari kerja, tipe operasional
  (`NORMAL`/`SHIFT`/`WFH`/`FIELD`), warna penanda, dan cakupan unit.
* Shift lintas hari (mis. 22:00 → 07:00) dihitung otomatis.
* Shift yang sudah dipakai penugasan/pengajuan tidak dapat dihapus — nonaktifkan.

### Penjadwalan Karyawan (`/schedules`)
* **Matriks harian** karyawan × tanggal dengan chip shift berwarna; sel kosong
  dapat diklik untuk menetapkan shift pada tanggal tersebut (form terisi otomatis).
* **Penugasan massal** per karyawan terpilih, per business unit, per departemen,
  atau seluruh karyawan aktif, dengan opsi melewati hari non-kerja shift.
* **Pemecahan rentang otomatis**: mengubah satu atau beberapa hari di tengah
  rotasi bulanan akan memotong rentang lama menjadi sisa sebelum + penugasan baru
  + sisa sesudah, sehingga rotasi lain tidak hilang.
* Daftar penugasan berjalan dengan rentang, durasi hari, sumber, dan catatan.

### Perubahan Jadwal (`/schedules/requests`, `/me/schedule`)
* Karyawan melihat kalender jadwal pribadi (30 hari, bisa diubah rentangnya),
  shift hari ini, dan riwayat pengajuan.
* Pengajuan: shift pengganti, rentang tanggal, alasan. Satu karyawan hanya boleh
  memiliki satu pengajuan berjalan; tanggal lampau ditolak.
* Alur approval: **atasan langsung** (`PENDING → MANAGER_APPROVED`) → **HR Administrator/Administrator**
  (`→ APPROVED`). Hanya persetujuan final yang mengubah tabel `schedules`, dan
  hanya pada rentang yang diminta.
* Setiap keputusan mengirim notifikasi ke karyawan; penolakan tidak mengubah jadwal.
* **Pengajuan oleh HR Administrator/Administrator** selalu **selesai di atasan
  langsung**: tahap final dilewati agar pemohon tidak menyetujui pengajuannya
  sendiri. Approver final lain tidak boleh melompati tahap atasan pada pengajuan
  rekan HR Administrator/Administrator, dan pengajuan ditolak saat dibuat bila
  tidak ada approver sama sekali.

---

## 2.6 Modul Batch 4 — Presensi

### PWA seluruh aplikasi
* Layout aplikasi dan autentikasi memakai manifest serta service worker bersama; saat dipasang, aplikasi dimulai dari Dashboard dan tetap memakai sidebar role-aware seperti di web. Ikon PWA mengikuti logo dari Pengaturan Perusahaan, dengan ikon gedung generik hanya sebagai fallback sebelum logo diunggah.
* Tombol **Pasang aplikasi** tampil di topbar/menu mobile ketika browser mendukung pemasangan. Shortcut PWA mengikuti navigasi cepat yang juga tampil pada halaman Presensi: Beranda, Presensi, Jadwal, Cuti, dan Slip Gaji.
* Service worker mencakup seluruh route aplikasi, menyimpan aset statis dan halaman offline generik, tetapi tidak menyimpan halaman HTML berisi data karyawan, API, PDF, atau unggahan. Saat jaringan terputus, route menampilkan fallback offline dan aksi tetap membutuhkan koneksi.

### Presensi Saya (`/me/attendance`) — PWA
* Halaman mobile-first: jam live, shift hari ini, radius geofence unit, dan tombol
  **Check In / Check Out** yang aktif hanya bila syarat terpenuhi.
* **Geofence**: jarak dihitung dengan formula haversine antara koordinat GPS
  (`watchPosition`, akurasi tinggi) dan titik kantor unit + radius. Di luar radius
  presensi ditolak dengan pesan jarak sebenarnya; shift bertipe `WFH`/`FIELD` dapat
  melewati validasi ini (dapat dimatikan di pengaturan).
* **Selfie**: diambil dari kamera (`getUserMedia`) atau unggahan foto, dikompres di
  browser (lebar & kualitas dari pengaturan), lalu diproses ulang di server dengan GD
  dan diberi **cap waktu** di sudut foto. Berkas disimpan di
  `storage/uploads/attendance` dan disajikan lewat `/media/attendance/...`.
* Status dihitung server-side: `PRESENT` bila masih dalam toleransi, `LATE` beserta
  jumlah menit terlambat, `work_minutes` dan `early_leave_minutes` saat check-out.
* Mode demo sandbox menyediakan tombol **Simulasi presensi** (hanya ketika
  `demo_mode` aktif) untuk mencoba alur tanpa kamera/GPS sungguhan.

### Live Monitoring (`/attendance/live`)
* KPI: tingkat kehadiran, karyawan masih di kantor (sudah check-in belum check-out),
  belum presensi, dan status geofence per unit.
* Bar kehadiran per business unit, daftar karyawan yang belum check-in, dan tabel
  log presensi dengan jarak geofence, menit terlambat, selfie (klik untuk ukuran
  penuh), sumber presensi, serta penyegaran otomatis tiap 30 detik.

### Presensi Harian (`/attendance/daily`)
* Filter tanggal, unit, departemen, status (termasuk *masih di kantor* dan *belum
  presensi*), serta pencarian nama/NIK.
* Tombol **Tandai Alpha** membuat baris `ABSENT` bagi karyawan aktif tanpa catatan
  pada tanggal tersebut. Jika penanganan alpha aktif, saldo jenis cuti terpilih langsung
  dipotong sesuai `attendance_absent_leave_days`; pencatatan idempoten dan dipulihkan
  bila baris dikoreksi menjadi presensi atau `LEAVE`. Saldo tidak menjadi minus kecuali
  kebijakan cuti mengizinkannya. Tersedia juga **Export CSV** (Excel-ready, `;` + BOM).

### Rekap Bulanan (`/attendance/rekap`)
* Tren kehadiran harian (grafik batang), total hadir/telat/alpha/cuti, jam kerja, dan
  **denda keterlambatan per karyawan** mengikuti kebijakan aktif.
* Export CSV per periode, filter unit/departemen, navigasi bulan sebelumnya/berikutnya.

### Pengaturan Presensi (`/attendance/settings`)
* Jam kerja standar & toleransi (dipakai bila karyawan tanpa jadwal shift).
* Validasi: wajib selfie, wajib radius geofence, bypass untuk WFH/kerja lapangan.
* Denda keterlambatan: `PER_MINUTE`, `PER_DAY`, `FIXED`, `PERCENT`, atau
  **`PROGRESSIVE`** (tier 0–1 jam, 1–2 jam, 2–3 jam, >3 jam — batas & nominal
  dapat diubah, dasar per hari atau akumulasi bulanan), lengkap dengan tabel
  simulasi; serta penanganan alpha (potong cuti/gaji). Rincian pada §2.20.
* Kualitas foto: lebar maksimum dan kualitas JPEG.
* Rincian radius tiap unit ditampilkan di sini; perubahan koordinat dilakukan pada
  halaman Unit Organisasi.

> **Catatan produksi:** kamera dan GPS memerlukan **HTTPS** (secure context) serta
> izin pengguna pada browser. Semua perhitungan jarak, status, dan denda tetap
> divalidasi ulang di server sehingga tidak dapat dimanipulasi dari sisi klien.

---

## 2.7 Modul Batch 5 — Lembur

### Manajemen Lembur (`/overtime`) — HR
* KPI: menunggu atasan, menunggu HR, jam lembur disetujui, dan kompensasi bulan berjalan.
* Grafik sebaran jam lembur harian (akhir pekan/hari besar ditandai) + navigasi bulan.
* Tabel pengajuan dengan tab status (`Perlu Tindakan`, `Menunggu Atasan`, `Menunggu HR`,
  `Disetujui`, `Ditolak`), filter unit/departemen/jenis/pencarian, dan **export CSV**
  (siap dibuka di Excel; pemisah `;` + BOM).
* Aksi per baris: setujui/tolak (tahap HR), isi **jam aktual**, tombol *isi dari presensi*
  (menghitung selisih check-out dengan jam selesai lembur), dan pembatalan.
* **Keputusan massal**: centang beberapa pengajuan → setujui/tolak sekaligus dengan catatan.
* Panel kanan: kebijakan lembur, simulasi tarif, jam per unit, dan 5 karyawan dengan jam terbanyak.

### Lembur Terjadwal (`/overtime/schedules`) — HR
* Form penugasan massal: cakupan **seluruh unit**, **departemen**, atau **karyawan terpilih**
  (multi-select), rentang tanggal (maks 31 hari), jam mulai–selesai, preset cepat 1–4 jam.
* Opsi **lewati Sabtu/Minggu**, **lewati hari besar**, dan **langsung disetujui**.
* Validasi otomatis per karyawan: bentrok jam, duplikat tanggal, durasi < batas minimum,
  dan batas maksimum jam/hari — entri yang gagal dilewati dan dilaporkan.
* Daftar entri terjadwal dengan jam aktual, kompensasi, kalender jam bulanan, dan rekap per unit.
* Karyawan menerima notifikasi in-app untuk setiap penugasan terjadwal.

### Lembur Saya (`/me/overtime`) — semua peran
* Ringkasan bulan: jam disetujui, pengajuan berjalan, kompensasi, dan batas harian.
* Formulir pengajuan (tanggal, jam, uraian) dengan **estimasi durasi & kompensasi real-time**
  mengikuti tarif pribadi karyawan.
* Riwayat lengkap (pengajuan + penugasan HR) dengan indikator progres atasan → HR,
  serta pembatalan mandiri selama masih `PENDING`.

### Aturan perhitungan
| Komponen | Nilai |
| --- | --- |
| Jam lembur per jam | `overtime_hour_1_amount` … `overtime_hour_12_amount` — nominal Rupiah tetap yang dapat diatur sendiri untuk masing-masing jam hingga batas 12 jam |
| Hari libur (Sabtu/Minggu & `holidays`) | tarif tetap dikali `overtime_holiday_multiplier` (default 2) |
| Kompatibilitas awal | Jika tarif tetap belum pernah disimpan HR, kalkulasi lama berbasis `overtime_divisor`, `overtime_first_hour_multiplier`, dan `overtime_next_hour_multiplier` tetap dipakai |
| Batas jam per hari | `overtime_max_hours` (default 4 jam) — **ditolak** bila durasi melebihi batas |
| Kompensasi maksimum | `overtime_max_compensation` (default Rp3.500.000) — nominal dipotong, `0` = tanpa batas |
| Durasi minimum | `overtime_min_minutes` (30 menit) |

Status: `PENDING` → `MANAGER_APPROVED` → `APPROVED` (final), dengan `REJECTED` /
`CANCELLED` sebagai akhir alternatif. Kompensasi baru dihitung saat status menjadi
`APPROVED` dan dihitung ulang ketika jam aktual diubah — nilai inilah yang dipakai payroll.
Rumus kompensasi dipusatkan di `OvertimeModel::compensation()` sehingga approval engine,
halaman lembur, dan payroll selalu konsisten.

### Batas jam & kompensasi (dapat diatur approver)
* **Batas jam** ditegakkan pada semua jalur: pengajuan karyawan, entri manual HR,
  penjadwalan massal, perubahan jam rencana, dan pengisian jam aktual. Permintaan di atas
  batas **ditolak dengan pesan jelas** (bukan dipotong diam-diam), menyebutkan batas aktif.
* **Kompensasi maksimum** per pengajuan diterapkan saat perhitungan: nominal penuh tetap
  dihitung sebagai `amount_uncapped`, lalu dipotong ke batas. Baris yang terkena batas
  ditandai `batas Rp…`; lembur yang sudah disetujui sebelum kebijakan berubah tidak
  dihitung ulang dan diberi keterangan `di atas batas baru`.
* **Approver (HR) mengatur nilai maksimum** langsung dari panel *Kebijakan Lembur →
  Ubah batas & tarif per jam* di `/overtime` (route `POST /overtime/policy`): maksimum jam/hari
  (1–12), maksimum kompensasi (0 = tanpa batas), durasi minimum, tarif tetap masing-masing
  jam ke-1 sampai ke-12, serta multiplier hari libur. Tarif divalidasi dalam rentang
  Rp0–Rp100.000.000 per jam dan setiap perubahan dicatat pada log aktivitas (`overtime.policy`).
* Tabel simulasi pada panel kebijakan langsung memakai batas baru sehingga approver dapat
  melihat dampak perubahan sebelum menyimpan.

---

## 2.8 Modul Batch 6 — Cuti

### Perhitungan hari cuti
* Hanya **hari kerja** yang dihitung: Sabtu, Minggu, dan tanggal pada tabel `holidays`
  dilewati. Pengajuan Jumat→Senin bernilai **2 hari**, bukan 4.
* Hari besar yang dilewati ditampilkan per pengajuan (mis. *"Melewati hari besar: Hari
  Kemerdekaan RI (tidak dihitung cuti)"*).

### Jenis & Jatah Cuti (`/leave/types`) — HR
* CRUD jenis cuti: kode, nama, jatah tahunan, batas per pengajuan, minimal pemberitahuan,
  warna label, serta flag **dibayar**, **wajib lampiran**, **carry over**, **potong gaji**,
  dan status aktif.
* Saat mengubah jatah, tersedia opsi **sinkronkan jatah** ke seluruh baris saldo tahun
  berjalan dan seterusnya.
* Jenis yang sudah dipakai pengajuan/saldo tidak dapat dihapus (ditolak dengan penjelasan);
  gunakan nonaktif agar riwayat tetap utuh.

### Saldo Cuti (`/leave/balances`) — HR
* Tabel saldo per karyawan × jenis cuti × tahun: jatah, carry over, terpakai, sisa, dengan
  penyuntingan langsung (jatah & carry) pada tiap baris.
* Filter unit/departemen/jenis/tahun serta sorotan **Menipis (≤2 hari)** dan **Minus**.
* **Generate saldo tahunan** untuk semua karyawan aktif × jenis aktif (opsional per unit,
  opsional setel ulang jatah). Baris yang sudah ada dilewati sehingga aman diulang dan
  tidak menghapus pemakaian.

### Manajemen Cuti (`/leave`)
* KPI: menunggu atasan, menunggu HR Administrator/Administrator, hari cuti disetujui, saldo terpakai.
* Grafik hari cuti per jenis + daftar cuti berjalan (disetujui, tanggal ≥ hari ini).
* Antrean pengajuan dengan tab status, filter jenis/unit/departemen/year/pencarian,
  tombol **Setujui/Tolak** (atasan pada tahap 1, HR Administrator/Administrator pada tahap final),
  lampiran yang bisa dibuka, pembatalan oleh HR Administrator/Administrator (saldo
  dikembalikan otomatis), dan **Export CSV** per tahun.
* **Atasan langsung** membuka halaman yang sama dan hanya melihat pengajuan anggota timnya
  (blok KPI/filter HR disembunyikan); pengajuan milik sendiri tidak dapat diputus sendiri.
* **Pengajuan oleh HR Administrator/Administrator** berhenti di atasan langsung:
  persetujuan atasan menjadi final (`APPROVED`, `hr_id` kosong, audit `final_by: MANAGER`)
  dan saldo cuti langsung terpotong, tanpa menunggu approver final lain.

### Cuti Saya (`/me/leave`)
* Kartu saldo per jenis (sisa, jatah, terpakai, carry) + ringkasan tahun.
* Formulir pengajuan dengan **perhitungan hari kerja & validasi real-time** di browser
  (batas per pengajuan, minimal pemberitahuan, sisa saldo) yang tetap divalidasi ulang di
  server; unggah lampiran PDF/JPG/PNG (maks 5 MB) untuk jenis yang mewajibkannya.
* Riwayat 40 pengajuan terakhir dengan progres atasan → HR Administrator/Administrator, lampiran, dan pembatalan
  mandiri selama masih `PENDING`.

### Efek persetujuan (integrasi lintas modul)
| Tahap | Efek |
| --- | --- |
| Atasan menyetujui | status `MANAGER_APPROVED`, notifikasi ke karyawan |
| HR menyetujui (final) | status `APPROVED`, **saldo `used` bertambah**, hari kerja pada rentang ditandai `LEAVE` di tabel presensi |
| Atasan menyetujui = final (pemohon berperan HR) | status langsung `APPROVED` dengan efek yang sama seperti persetujuan HR |
| Ditolak / dibatalkan | saldo **tidak** berubah; bila cuti yang sudah `APPROVED` dibatalkan, `used` dikurangi kembali dan penanda presensi dihapus |
| Presensi | baris yang sudah ada (mis. karyawan tetap masuk) **tidak** ditimpa; hanya baris kosong/`ABSENT` yang diubah menjadi `LEAVE` |

Validasi server pada pengajuan: jenis aktif, `end ≥ start`, rentang ≤ `leave_max_range_days`
(default 90 hari), minimal 1 hari kerja, batas `max_per_request`, minimal pemberitahuan,
alasan wajib, lampiran wajib bila jenis mensyaratkannya, tidak beririsan dengan pengajuan
lain, serta saldo mencukupi kecuali `leave_allow_negative` diaktifkan.

---

## 2.9 Modul Batch 7 — Komponen Gaji & Pengaturan Payroll

### Master komponen (`/components`) — HR
* Dua kelompok: **Tunjangan** (menambah bruto) dan **Potongan** (mengurangi take-home
  di luar BPJS & PPh).
* CRUD penuh: kode unik, nama, tipe perhitungan **nominal tetap / persentase / prorata**,
  dasar persentase (gaji pokok atau bruto), flag **objek PPh 21**, **dasar BPJS**,
  **terapkan otomatis** ke karyawan aktif, serta aktif/nonaktif.
* Nilai persentase dibatasi 0–100%; nominal tidak boleh negatif.
* Kode sistem (`BASIC`, `BPJS_KES_EE`, `BPJS_JHT_EE`, `BPJS_JP_EE`, `PPH21`) tidak dapat
  dihapus; komponen yang masih ditugaskan juga ditolak saat dihapus (nonaktifkan dulu).

### Penugasan komponen
* Tiga cakupan: **karyawan terpilih** (multi-select), **seluruh karyawan aktif pada unit**,
  atau **seluruh karyawan aktif pada departemen**.
* Setiap baris penugasan menyimpan `amount_override` (override nominal per karyawan,
  isi `0` untuk meniadakan), `effective_date`, `end_date`, dan status aktif.
* Penugasan massal **tidak menimpa** override/end-date khusus yang sudah ada: nilai kosong
  berarti "pertahankan nilai karyawan".
* Tabel penugasan bisa difilter komponen/unit/departemen/pencarian, diubah inline,
  atau dilepas satu per satu; tombol **Terapkan Komponen Default** menugaskan seluruh
  komponen bertanda default ke semua karyawan aktif sekaligus.
* KPI halaman: komponen aktif (tunjangan/potongan), jumlah penugasan, cakupan karyawan (%),
  dan jumlah komponen default; dilengkapi bilah cakupan per unit.

### Simulasi take-home pay
Mesin hitung `SalaryModel::preview()` (dipakai juga oleh modal **Simulasi** dan endpoint
`/components/simulate/{employee}`):

| Langkah | Rumus |
| --- | --- |
| Bruto | gaji pokok + seluruh tunjangan aktif (persentase berbasis BASIC dihitung lebih dulu, lalu berbasis GROSS) |
| BPJS karyawan | Kesehatan `min(upah, plafon) × %`, JHT `upah × %`, JP `min(upah, plafon) × %` |
| Dasar PPh | bruto − komponen tunjangan non-objek pajak − iuran BPJS karyawan |
| PPh 21 | **TER** (tarif efektif rata-rata berjenjang, PP 58/2023), **FLAT** (satu tarif), atau **PROGRESSIVE** (proyeksi setahun: bruto × 12 − biaya jabatan 5% (maks Rp 6 jt) − PTKP, lalu lapisan UU HPP 5/15/25/30/35%) |
| Potongan lain | seluruh komponen potongan aktif (mis. koperasi, absensi) |
| Take home | bruto − BPJS karyawan − PPh 21 − potongan lain |
| Biaya perusahaan | bruto + BPJS perusahaan (Kesehatan, JHT, JP, JKK, JKM) |

PTKP mengikuti status karyawan: TK/0 54 jt, TK/1 & K/0 58,5 jt, TK/2 & K/1 63 jt,
TK/3 & K/2 67,5 jt, K/3 72 jt. Pembulatan PPh mengikuti `payroll_pph_round` (default Rp 100).

### Pengaturan HR & Payroll (`/settings`) — HR
Empat tab, seluruhnya tersimpan di tabel `settings`:

| Tab | Isi |
| --- | --- |
| **Payroll** | tanggal cutoff (default 25), tanggal pembayaran (28), cutoff otomatis; ringkasan estimasi biaya 5 karyawan bergaji tertinggi |
| **PPh 21** | aktif/nonaktif, metode (TER/FLAT/PROGRESSIVE), tarif flat 0–35%, contoh perhitungan gaji terendah & tertinggi, tabel lapisan UU HPP |
| **BPJS** | toggle Kesehatan & Ketenagakerjaan, persentase karyawan/perusahaan (Kesehatan 1%/4%, JHT 2%/3,7%, JP 1%/2%, JKK 0,24%, JKM 0,3%), plafon upah Kesehatan Rp 12 jt & JP Rp 10 jt, pratinjau dampak ke take-home |
| **Integrasi & Login** | tombol Google Sign-In on/off, OAuth Client ID, URI callback, ringkasan identitas perusahaan (edit di `/company`) |

Validasi server: tanggal 1–31, metode PPh dikenal, tarif 0–35%, rentang persentase tiap
iuran, dan plafon upah 0–100 jt. Semua perubahan langsung dipakai simulasi berikutnya.

---

## 2.10 Modul Batch 8 — Payroll & Slip Gaji

### Periode Payroll (`/payroll`) — HR & Finance
* Satu periode = **satu business unit + satu bulan**; duplikat unit/bulan ditolak.
  Tanggal mulai/akhir, `cutoff_date`, dan `pay_date` otomatis mengikuti
  `payroll_cutoff_day` & `payroll_pay_day` (dipotong ke jumlah hari bulan tersebut).
* Daftar periode: filter unit/tahun/status/pencarian, KPI (periode aktif, menunggu
  finance, net & BPJS perusahaan tahun berjalan), tren net 6 periode, dan paginasi.
* HR membuat/menghapus periode; HR dan Finance sama-sama dapat membuka detail.

### Kalkulasi slip
`POST /payroll/{id}/calculate` menghitung ulang seluruh karyawan aktif pada unit itu:

| Komponen | Sumber |
| --- | --- |
| Gaji pokok | `employees.basic_salary` |
| Tunjangan/potongan | komponen aktif karyawan (`SalaryModel::preview`) |
| Bruto | gaji pokok + tunjangan + **lembur disetujui** (`overtime_requests.status = APPROVED`) |
| Kehadiran | `attendance`: hadir, absen, hari & menit terlambat, cuti |
| Denda keterlambatan | `late_minutes × attendance_late_deduction_value` (PER_MINUTE/PER_DAY/FIXED) |
| Potongan absen | opsional, aktif bila `attendance_absent_deduct_salary = 1` (upah harian = pokok/22) |
| Cuti tanpa upah | `leave_requests` APPROVED dengan jenis `is_paid = 0` atau `deduct_salary = 1` × upah harian |
| BPJS karyawan | Kesehatan + JHT + JP (plafon upah diterapkan) |
| PPh 21 | dihitung ulang atas dasar pengenaan **+ lembur**, metode TER/FLAT/PROGRESIF |
| Net | bruto − BPJS karyawan − PPh 21 − potongan komponen − denda/absen/cuti |

Setiap slip menyimpan nomor `SLIP/{KODE-UNIT}/{YYYYMM}/{urut}`, data presensi,
rincian komponen (`payroll_item_components`: `COMPONENT`/`OVERTIME`/`BPJS`/`TAX`/
`ATTENDANCE`), dan total periode (karyawan, bruto, potongan, net, BPJS perusahaan).

### Alur status
| Status | Aksi | Pelaku |
| --- | --- | --- |
| `DRAFT` | periode dibuat | HR |
| `CALCULATED` | **Hitung / Hitung Ulang** (boleh berkali-kali selama belum dikirim) | HR |
| `SENT_TO_FINANCE` | tanda tangan HR + notifikasi ke seluruh user Finance | HR |
| `FINANCE_APPROVED` | tanda tangan Finance; slip sudah dapat diunduh karyawan | FIN |
| `PAID` | semua item `payment_status = PAID` + notifikasi "slip tersedia" | FIN |

HR dapat **menarik kembali** periode `SENT_TO_FINANCE`/`FINANCE_APPROVED`
(tanda tangan dihapus, status kembali `CALCULATED`). Periode `PAID` tidak dapat diubah
dan periode yang sudah dikirim tidak dapat dihapus.

### Rekap & export
* Rekap per **departemen** (orang, bruto, potongan, net, PPh, BPJS) + komposisi
  potongan (PPh, BPJS karyawan, denda, absen/cuti).
* **Export CSV** `GET /payroll/{id}/export` — 16 kolom siap Excel (UTF-8 BOM): no. slip,
  NIK, nama, departemen, gaji pokok, hadir, absen, menit terlambat, jam lembur,
  tunjangan, bruto, BPJS karyawan, PPh 21, potongan, net, status.

### Slip gaji PDF ber-QR
* `GET /payroll/items/{id}/pdf` merender `app/Views/payroll/slip_pdf.php` dengan
  **dompdf** (A4, satu halaman): kop perusahaan + NPWP, data karyawan & rekening,
  kolom tunjangan/potongan berdampingan, blok take-home pay, ringkasan presensi,
  tanda tangan HR & Finance, dan QR verifikasi. `?download=1` memaksa unduhan.
* QR berisi URL **absolut** `GET /verify/slip/{id}/{token}`; token =
  `HMAC-SHA256("payslip:{id}", app_key)` sehingga tidak memerlukan tabel tambahan.
* Halaman verifikasi **publik** menampilkan "Dokumen Sah" dengan nama disamarkan,
  periode, unit, dan gaji bersih; token salah menampilkan "Dokumen tidak valid".
* Hak akses PDF: HR, Finance, atau karyawan pemilik slip — selain itu `404`.

### Slip Gaji Saya (`/me/payslip`) — semua peran
* Kartu ringkas (jumlah slip, total net, slip terakhir) + riwayat slip berstatus
  `FINANCE_APPROVED`/`PAID` dengan tautan detail dan unduh PDF.

## 2.11 Modul Batch 9 — Laporan & Cetak, Log Aktivitas

### Pusat Laporan (`/reports`) — HR & Finance
Lima laporan dengan tab terpisah, semuanya membaca data operasional terkini
(bukan tabel salinan): **Rekap Presensi**, **Rekap Lembur**, **Rekap Cuti**,
**Rekap Klaim & Reimbursement**, dan **Rekap Payroll**. Filter yang tersedia menyesuaikan jenis laporan:

| Laporan | Filter | Kolom kunci |
|---------|--------|-------------|
| Presensi | bulan, unit, departemen, pencarian | hadir, terlambat (hari/menit), absen, cuti, jam kerja, kehadiran %, tanpa check-out |
| Lembur | bulan, unit, departemen, pencarian | pengajuan, disetujui, menunggu atasan, menunggu HR, ditolak, jam disetujui, kompensasi |
| Cuti | tahun, unit, departemen, jenis cuti, pencarian | jatah, carry over, terpakai, sisa, disetujui, pengajuan menunggu + rekap per jenis |
| Klaim & reimbursement | bulan klaim, unit, departemen, kategori, status, pencarian | no. klaim, tanggal, karyawan, kategori, nominal, status, persetujuan, slip/pay date |
| Payroll | tahun, unit, periode | ringkasan per periode/unit (bruto, potongan, net, BPJS perusahaan) atau detail slip bila periode dipilih |

* Setiap laporan punya baris **TOTAL** dan kartu KPI di atas tabel.
* `/reports/payroll` adalah alias langsung ke tab payroll (dipakai menu).

### Export CSV & PDF
* `GET /reports/{type}/csv` — CSV ber-BOM UTF-8 (langsung rapi di Excel),
  nama berkas `laporan-{type}-{periode}.csv`, satu baris TOTAL di akhir.
* `GET /reports/{type}/pdf` — dompdf A4 **landscape**, berkop identitas perusahaan
  (nama, alamat, telepon, email, NPWP dari `/company`), judul + periode,
  keterangan "Dicetak … oleh …", tabel zebra dengan angka rata kanan
  (format Rupiah/ribuan Indonesia), baris TOTAL, blok tanda tangan
  **Disusun oleh (HR)** & **Disetujui oleh (Finance)**, serta catatan kaki.
* Maksimal 400 baris per PDF (data lebih besar tetap lengkap di CSV); jumlah
  baris total selalu dicantumkan agar pemotongan transparan.
* Setiap ekspor dicatat ke audit trail (`report.export`).

### Log Aktivitas (`/logs`) — HR
* KPI: total log, aktivitas hari ini, pengguna aktif, login gagal.
* Filter: modul (login, payroll, komponen, pengaturan, karyawan, presensi,
  lembur, cuti, jadwal, organisasi), rentang tanggal, dan pencarian bebas
  (aksi/entitas/meta/IP) — 30 baris per halaman.
* Detail meta ditampilkan sebagai JSON yang bisa dibuka per baris; kolom IP dan
  perangkat membantu investigasi.
* `GET /logs/export` — CSV maksimal 5.000 baris terbaru sesuai filter.
* `POST /logs/purge` — hapus log lebih tua dari batas retensi (tombol
  "Bersihkan" dengan konfirmasi). Batas retensi diambil dari pengaturan,
  minimal 30 hari, dan aksi pembersihan itu sendiri ikut tercatat.

### Pengaturan Lanjutan (`/settings?tab=advanced`) — HR
* **Penandatangan laporan**: nama HR & Finance yang tercetak pada blok tanda
  tangan PDF (kosong = "HR Department" / "Finance Division").
* **Retensi log audit**: 30–1825 hari (default 180).
* Ringkasan status log (total baris, log terlama, batas retensi aktif) dan
  pintasan ke halaman log serta export CSV.

## 2.12 Modul Batch 10 — Keamanan Akun & Sesi

### Lupa kata sandi (`/forgot-password`) — publik
* Form email perusahaan. Respons **selalu sama** (tidak membocorkan apakah email
  terdaftar) dan diproses hanya untuk karyawan berstatus `ACTIVE`.
* Tautan reset dibuat dengan token 64 heksadesimal; yang disimpan hanya
  `sha256` token, berlaku **60 menit**, dan **sekali pakai** (`used_at`).
* Batas frekuensi: maksimal 1 permintaan/menit dan 5 per jam per email.
* Tanpa SMTP: tautan ditulis ke `storage/logs/password-reset.log` (dan
  ditampilkan langsung pada `demo_mode`). Setiap permintaan dicatat sebagai
  `password.request` di log aktivitas.

### Atur ulang kata sandi (`/reset-password?token=…`) — publik
* Token diverifikasi ulang saat form dibuka **dan** saat disimpan; token
  kedaluwarsa/dipakai ulang menampilkan halaman "Tautan tidak berlaku".
* Kata sandi baru minimal 8 karakter + konfirmasi, disimpan sebagai hash bcrypt
  dalam satu transaksi bersama penandaan `used_at` dan penghapusan token lain.
* Efek samping: seluruh token "ingat perangkat" milik karyawan dicabut
  (`password.reset` tercatat di audit trail), lalu pengguna diarahkan ke login.

### Ganti kata sandi dari profil (`/me/profile`)
* Mengisi kata sandi baru kini **wajib menyertakan kata sandi saat ini**;
  kesalahan verifikasi menampilkan pesan pada field tersebut dan tidak
  menyimpan apa pun.
* Perubahan dicatat sebagai `password.change`, dan semua perangkat lain yang
  memakai "ingat saya" otomatis dikeluarkan.

### Ingat perangkat (30 hari)
* Checkbox "Ingat perangkat ini selama 30 hari" membuat token
  `selector:validator` pada tabel `remember_tokens` (yang disimpan hanya
  `sha256(validator)`), cookie `HttpOnly` + `SameSite=Lax` (+ `Secure` pada HTTPS).
* Setiap pemakaian token **dirotasi**; token kedaluwarsa/tidak cocok langsung
  dihapus. Logout dan reset kata sandi mencabut token terkait.
* Pemulihan sesi berjalan otomatis di bootstrap (`login_remember` di audit trail).

### Batas sesi & proteksi brute-force
* Sesi absolut **8 jam** (`session_life`) dan **idle 2 jam** (`session_idle`,
  dapat diubah di `app/config/config.php` atau env `HRIS_SESSION_IDLE`).
  Kedaluwarsa → sesi dibersihkan, `session.timeout` tercatat, pengguna kembali
  ke halaman login dengan pesan.
* Login dibatasi **5 kegagalan per 15 menit** untuk kombinasi identifier + IP.
  Percobaan berikutnya ditolak dengan pesan sisa waktu, dan aksi blokir
  tercatat sebagai `login_blocked` (aksi ini terlihat di `/logs`).
* Semua halaman autentikasi kini menampilkan pesan flash (mis. sesi berakhir,
  reset berhasil) — sebelumnya hanya halaman di dalam aplikasi.

## 2.13 Modul Batch 11 — Klaim & Reimbursement

### Kategori Klaim (`/claims/categories`) — HR
* Master kategori: kode, nama, deskripsi, **plafon per klaim** (opsional), dan
  penanda **wajib bukti**.
* Kategori yang sudah dipakai pengajuan tidak dapat dihapus — nonaktifkan agar
  riwayat tetap utuh (penghapusan hanya untuk kategori tanpa pemakaian).
* Contoh bawaan: Transportasi Lokal, Kesehatan & Medis, Perjalanan Dinas,
  Konsumsi & Jamuan, Komunikasi & Internet, Lain-lain.

### Klaim Saya (`/me/claims`) — semua peran
* Kartu ringkas: total klaim, nilai yang masih diproses, dibayarkan bulan ini,
  dan total reimbursement diterima.
* Formulir pengajuan: kategori, tanggal transaksi, nominal, keterangan, dan
  lampiran bukti (PDF/JPG/PNG maks 4 MB).
* Validasi: kategori aktif, nominal > 0 dan tidak melebihi plafon, tanggal tidak
  melewati hari ini dan tidak lebih lama dari **batas usia klaim** (default 90
  hari, diatur di `/settings?tab=advanced`), bukti wajib bila diminta kategori.
* Nomor klaim otomatis berformat `KLM/{UNIT}/{YYYYMM}/{0001}`.
* Atasan langsung otomatis mendapat **inbox "Persetujuan Klaim Tim"** di
  halaman yang sama; karyawan dapat membatalkan klaim selama belum disetujui final.

### Antrean Klaim (`/claims`) — HR & Finance
* Filter status (default: semua yang berjalan), kategori, unit, departemen,
  bulan transaksi, dan pencarian (nomor klaim/keterangan/nama/NIK).
* Lima kartu KPI: menunggu atasan, menunggu HR/Finance, siap dibayar (beserta
  nominal disetujui), masuk payroll, dan pembayaran bulan berjalan.
* **Aksi massal**: centang beberapa klaim → "Setujui Terpilih"/"Tolak Terpilih".
* `GET /claims/export` — CSV 5.000 baris terbaru sesuai filter, lengkap dengan
  baris TOTAL.

### Alur status
```
PENDING ──atasan──▶ MANAGER_APPROVED ──HR/Finance──▶ APPROVED
   │                      │                            │
   ├──ditolak atasan──▶ REJECTED                        ├──masuk payroll──▶ SCHEDULED ──payroll dibayar──▶ PAID
   └──dibatalkan pengaju──▶ CANCELLED                   └──transfer FIN──▶ PAID
```
Karyawan tanpa atasan langsung melewati tahap 1 (`PENDING` → `MANAGER_APPROVED`
otomatis). Setiap keputusan mengirim notifikasi ke pengaju; persetujuan atasan
juga memberi tahu HR.

Approver final adalah **HR atau Finance**, jadi klaim tidak pernah boleh diputus
pengajunya sendiri. Bila pemohon berperan HR/Finance dan punya atasan langsung,
persetujuan atasan langsung langsung final (`APPROVED`, siap dibayarkan). Bila
pemohon belum punya atasan langsung dan tidak ada HR/Finance lain, klaim
ditolak saat dibuat dengan pesan agar atasan langsung ditetapkan lebih dulu.
Kotak masuk klaim tidak menampilkan klaim sendiri maupun klaim rekan HR/Finance
yang masih menunggu atasan.

### Integrasi payroll
* Saat periode payroll dihitung, klaim berstatus `APPROVED` yang tanggal
  transaksinya berada dalam rentang periode **otomatis masuk slip** sebagai
  komponen `REIMBURSEMENT` (jenis BENEFIT, tidak menambah dasar pengenaan PPh)
  dan ditandai `SCHEDULED`.
* Saat periode ditandai dibayar, klaim terkait berubah `PAID` beserta tanggal
  dan penerima pembayaran.
* Hitung ulang, reopen, atau hapus periode melepas kembali klaim menjadi
  `APPROVED` sehingga tidak ada tautan menggantung ke slip yang dihapus
  (idempoten — diuji hitung ulang dua kali tanpa duplikasi).
* Finance tetap dapat membayar klaim di luar payroll lewat tombol
  **"Tandai Dibayarkan"** pada halaman detail (khusus peran FIN).

### Detail klaim (`/claims/{id}`)
Halaman detail menampilkan rincian, lampiran (gambar dipratinjau, PDF dibuka di
tab baru), dan **timeline persetujuan**: pengajuan → atasan → HR/Finance →
pembayaran. Akses dibatasi untuk pemilik, atasan langsungnya, HR, dan Finance.

## 2.14 Modul Batch 12 — Pengumuman & Notifikasi In-App

### Papan pengumuman (`/announcements`) — semua peran
* Feed kartu berisi pengumuman yang **sesuai audiens** karyawan. Sejak 17.1
  target dapat berupa **kombinasi** beberapa unit bisnis, departemen, jabatan,
  peran sistem, dan karyawan tertentu (lihat §2.20). HR melihat seluruh
  pengumuman yang sudah terbit.
* Kategori: Informasi, Kebijakan, Acara & Kegiatan, Darurat, Payroll & Benefit —
  masing-masing dengan warna dan ikon sendiri.
* Pengumuman **penting (pin)** selalu tampil paling atas, penanda "Baru" muncul
  untuk yang belum dibaca, dan banner ringkas menampilkan jumlah belum dibaca.
* Filter: pencarian judul/isi, kategori, serta "hanya belum dibaca".
* Detail `/announcements/{id}`: isi terformat (paragraf, daftar `- `, penekanan
  `**teks**`), lampiran PDF/gambar, panel detail audiens, dan – untuk HR/Finance –
  statistik keterbacaan (berapa penerima sudah membuka).
* Tandai dibaca: otomatis saat detail dibuka, atau lewat tombol
  **Tandai Semua Dibaca**.

### Kelola pengumuman (`/announcements/manage`) — HR
* Statistik: terbit, draf, terjadwal, diarsipkan, total dibaca, rata-rata dibaca.
* Tabel pengumuman dengan filter status/kategori/pencarian, aksi cepat
  terbitkan, ubah, dan hapus (menghapus juga lampiran + riwayat baca).
* Formulir tulis/ubah: judul, kategori, **audiens berlapis** — mode *semua
  karyawan* atau *target tertentu* dengan pilihan ganda unit bisnis, departemen,
  jabatan, peran, dan karyawan tertentu (dikirim sebagai `audience_targets[]`
  berisi `TYPE:VALUE`), isi, lampiran (PDF/JPG/PNG maks 5 MB), penanda penting,
  dan pilihan publikasi: **terbit sekarang**, **jadwalkan** (tanggal + jam),
  atau **simpan draf**.
* Masa berlaku opsional (`expires_at`) — setelah tanggal tersebut pengumuman
  hilang dari feed karyawan.
* Saat terbit, notifikasi lonceng dikirim ke seluruh karyawan aktif pada audiens
  tersebut (sekali saja; pengumuman terjadwal baru mengirim notifikasi ketika
  waktunya tiba).

### Notifikasi in-app (`/notifications`)
* **Lonceng topbar** menampilkan jumlah belum dibaca + 5 notifikasi terbaru;
  badge diperbarui ringan tiap 60 detik lewat `GET /notifications/latest`
  (JSON, hanya untuk pengguna yang login, berhenti saat tab tidak aktif).
* Pusat notifikasi: filter belum dibaca/tipe/pencarian, tombol "Buka" untuk
  langsung menuju halaman terkait (sekaligus menandai dibaca), serta paginasi.
* Tipe notifikasi: informasi, berhasil, perhatian, penting, payroll, pengumuman,
  dan persetujuan — masing-masing dengan ikon/warna.
* Notifikasi dibuat modul lain (jadwal, lembur, cuti, payroll, klaim,
  pengumuman) dan bersifat best-effort: kegagalan menulis notifikasi tidak
  pernah memutus proses bisnis.

### Catatan teknis
* Tabel baru: `announcements` + `announcement_reads` (satu baris baca per
  karyawan per pengumuman) dan index `notifications (employee_id, read_at)`.
* Lampiran pengumuman disimpan di `storage/uploads/announcements` (di luar
  document root) dan diakses lewat `/media/announcements/{file}`.
* Upgrade skema otomatis (versi 12) saat basis data lama dibuka — idempoten dan
  tidak menyentuh data operasional.

---

## 2.15 Modul Batch 13 — Penilaian Kinerja (Performance Review)

### Ringkasan alur
**DRAFT** → **SELF** → **MANAGER** → **CALIBRATION** → **CLOSED**. Setiap periode
hanya menilai karyawan berstatus `ACTIVE` pada unit bisnis periode tersebut
(seluruh unit bila periode tidak dibatasi unit).

### Periode penilaian (`/performance/periods`) — HR
* Tabel periode: nama, jenis (Tahunan / Semesteran / Triwulan / Probation), rentang
  tanggal, tenggat self assessment & atasan, bobot self (%), unit bisnis, dan status
  dengan warna tahap.
* Formulir buat/ubah periode: nama, jenis, tanggal mulai–selesai, tenggat self &
  atasan, unit bisnis (opsional), bobot self 0–100, dan catatan.
* Aksi per periode: **Buka** (membuat baris penilaian untuk semua karyawan aktif
  pada cakupan unit, menyiapkan skor tiap indikator, dan mengirim notifikasi
  "Self assessment dibuka"), **Kalibrasi** (memindahkan tahap ke CALIBRATION),
  **Tutup** (CLOSED; periode dengan penilaian belum final tetap ditutup dengan
  peringatan jumlah yang tertinggal), dan **Hapus** (hanya untuk periode `DRAFT`).
* Periode yang sudah pernah dibuka tidak dapat dibuka ulang, dan penilaian pada
  periode `CLOSED` dikunci dari pengubahan.

### Indikator penilaian (`/performance/indicators`) — HR
* Master indikator dengan kode unik, nama, kategori (**Kompetensi**, **Hasil**,
  **Perilaku**), bobot, urutan tampil, dan status aktif.
* Bobot dipakai untuk merata-ratakan nilai per indikator menjadi nilai akhir
  karyawan; indikator nonaktif tidak lagi dipakai pada periode baru tetapi tetap
  tersimpan pada riwayat.
* Indikator yang sudah dipakai pada penilaian tidak dapat dihapus — nonaktifkan
  saja agar riwayat tetap utuh.

### Penilaian Tim (`/performance/team`) — atasan langsung
* Ringkasan bawahan: berapa yang belum mengisi self, menunggu dinilai, dan sudah
  final, plus tenggat periode berjalan.
* Daftar bawahan langsung dengan status tahap, nilai self, nilai atasan, dan
  nilai akhir bila ada.
* Formulir penilaian `/performance/team/{reviewId}`: skor 1–5 per indikator,
  panel panduan skala, ringkasan self assessment karyawan, serta catatan atasan.
  Hanya atasan langsung karyawan tersebut (atau HR) yang dapat menilai, dan hanya
  setelah self assessment terkirim.

### Penilaian Saya (`/me/performance`) — semua peran
* Kartu siklus berjalan: status tahap, tenggat self & atasan, bobot self, dan
  ajakan mengisi bila masih `PENDING`.
* Formulir self assessment dikelompokkan per kategori indikator (skor 1–5 +
  catatan), dengan panduan skala di sampingnya.
* Riwayat penilaian lintas periode, nilai akhir, rating (A–E), dan status
  konfirmasi karyawan.
* Detail `/me/performance/{id}`: rincian skor per indikator, nilai akhir,
  kalibrasi HR, dan tombol **Konfirmasi hasil**.
* **Nilai atasan & nilai akhir hanya tampil setelah HR menetapkan hasil final.**

### Daftar & detail penilaian (`/performance`, `/performance/{id}`) — HR
* Statistik: periode berjalan, penilaian menunggu, hasil final, dan rata-rata
  nilai akhir.
* Distribusi rating A–E dengan bar peringkat, filter periode/status/rating/unit
  dan pencarian nama atau NIK, serta ekspor **CSV/PDF** (`/performance/export`).
* Detail penilaian: rincian skor self vs atasan per indikator, nilai berbobot,
  panel kalibrasi, riwayat aktivitas (self terkirim → atasan menilai → final →
  dikonfirmasi), dan form penetapan hasil.
* Kalibrasi HR: nilai akhir dihitung dari
  `(self × bobot_self + atasan × (100 − bobot_self)) / 100`, atau **diisi manual**
  (1–5) untuk override; rating A≥4,5 · B≥3,5 · C≥2,5 · D≥1,5 · E<1,5. Menetapkan
  hasil mengubah status menjadi `FINAL` dan mengirim notifikasi ke karyawan.

### Catatan teknis
* Tabel baru: `review_periods`, `review_indicators`, `performance_reviews`, dan
  `performance_scores` (satu baris skor per indikator per penilaian), plus index
  `performance_reviews (period_id, status)` dan `(employee_id)`.
* Bobot indikator disalin ke `performance_scores.weight` saat periode dibuka,
  sehingga riwayat tidak berubah bila bobot master diperbarui.
* Badge navigasi: `performance` (HR, jumlah hasil menunggu kalibrasi) dan
  `performance_team` (atasan, jumlah bawahan yang menunggu dinilai).
* Notifikasi dikirim ke karyawan (self dibuka, hasil final) dan ke atasan
  (self assessment masuk).
* Upgrade skema otomatis (versi 13) saat basis data lama dibuka — idempoten dan
  tidak menyentuh data operasional.

---

## 2.16 Modul Batch 14 — Pelatihan & Sertifikasi

### Katalog pelatihan (`/trainings/catalog`) — HR
* Master program: kode unik, nama, kategori (**Teknis**, **Soft Skill**,
  **Kepemimpinan**, **Kepatuhan & Regulasi**, **Onboarding**), jenis
  (internal/eksternal/online), penyedia/narasumber, deskripsi, durasi jam, biaya
  acuan per peserta, penanda **wajib**, dan status aktif.
* Program yang sudah dipakai pada sesi tidak dapat dihapus — nonaktifkan saja
  agar riwayat peserta & sertifikat tetap utuh.

### Jadwal pelatihan (`/trainings`) — HR
* Statistik: program aktif, sesi berjalan, peserta terdaftar, total jam, biaya
  kumulatif, tingkat kehadiran, dan jumlah pendaftaran menunggu persetujuan.
* Tabel sesi dengan filter status/program/mode/pencarian: program + kategori,
  rentang tanggal & batas pendaftaran, mode/lokasi, keterisian kuota (bar), status.
* Formulir sesi: program, mode (tatap muka/daring/hybrid), lokasi atau tautan,
  tanggal mulai–selesai, batas pendaftaran, kuota (0 = tanpa batas), catatan.
* Alur status: **DRAF** → **Pendaftaran Dibuka** → **Berlangsung** → **Selesai**,
  dengan **Dibatalkan** sebagai jalur pembatalan. Sesi draf/batal dapat dihapus.

### Detail sesi (`/trainings/{id}`) — HR
* Panel informasi sesi, statistik peserta (terdaftar, hadir, absen, rata-rata
  nilai, biaya, jam), dan keterisian kuota.
* **Nominasi peserta**: pilih beberapa karyawan aktif sekaligus; peserta nominasi
  HR langsung berstatus *Terdaftar* dan menerima notifikasi.
* **Persetujuan pendaftaran mandiri**: setujui/tolak per peserta atau
  **Setujui Semua**; pendaftar yang disetujui otomatis diberi notifikasi.
* **Presensi**: tandai hadir/absen per peserta atau **Tandai Semua Hadir**.
* **Hasil & sertifikat**: nilai 0–100, jam hadir, nomor sertifikat, catatan, serta
  unggah berkas sertifikat (PDF/JPG/PNG maks 4 MB) yang menggantikan berkas lama.
* Ekspor peserta ke CSV (`/trainings/{id}/export`).

### Pelatihan Saya (`/me/trainings`) — semua peran
* Kartu ringkasan: pelatihan selesai, jam pelatihan, jumlah sertifikat, dan
  rata-rata nilai.
* **Pendaftaran dibuka**: sesi yang masih menerima pendaftaran beserta sisa kursi;
  karyawan mendaftar sendiri dan menunggu persetujuan HR.
* **Jadwal mendatang**: status pendaftaran (menunggu persetujuan/terdaftar) dan
  tombol pembatalan selama sesi belum berlangsung.
* **Riwayat pelatihan**: kehadiran, jam, nilai, nomor sertifikat, dan tautan
  unduh berkas sertifikat.

### Catatan teknis
* Tabel baru: `trainings`, `training_sessions`, dan `training_participants`
  (satu baris per karyawan per sesi), plus index unik
  `training_participants (session_id, employee_id)`.
* Berkas sertifikat disimpan di `storage/uploads/trainings` (di luar document
  root) dan disajikan lewat `/media/trainings/{file}` untuk pengguna yang login.
* Badge navigasi `training` menampilkan jumlah pendaftaran mandiri yang menunggu
  persetujuan HR.
* Notifikasi: pendaftaran dibuka (seluruh karyawan aktif), nominasi/disetujui
  (karyawan terkait), dan pembatalan sesi (peserta terdampak).
* Ekspor CSV memakai argumen *escape* eksplisit agar bebas peringatan PHP 8.4.
* Upgrade skema otomatis (versi 14) saat basis data lama dibuka — idempoten dan
  tidak menyentuh data operasional.

---

## 2.17 Modul Batch 15 — Rekrutmen & Onboarding (ATS)

### Lowongan & pipeline (`/recruitment`) — HR
* Statistik rekrutmen: lowongan dibuka, pelamar aktif, pelamar baru (belum
  disaring), wawancara mendatang, dan pelamar diterima.
* Daftar lowongan dengan filter status/pencarian: kode lowongan, posisi, unit &
  departemen, jenis kepegawaian, mode kerja (onsite/hybrid/remote), kuota,
  keterisian, hiring manager, periode buka–tutup, dan status.
* Formulir lowongan: kode unik, judul, unit/departemen/posisi, jenis
  kepegawaian (**PKWTT**, **PKWTT (Probation)**, **PKWT**, **Magang**,
  **Outsourcing**), mode kerja, lokasi, kuota, rentang gaji, tanggal buka/tutup,
  hiring manager, deskripsi & kualifikasi.
* Alur status: **DRAF** → **Dibuka** → **Ditahan** → **Ditutup**. Perpindahan
  status tercatat di audit trail dan dinotifikasi ke hiring manager.

### Detail lowongan (`/recruitment/jobs/{id}`) — HR
* **Papan pipeline** empat kolom (Applied, Screening, Interview, Offer) dengan
  kartu pelamar: nama, sumber, pendidikan, pengalaman, rating bintang, dan jadwal
  wawancara. Klik kartu untuk membuka detail pelamar.
* **Corong seleksi** (funnel) berisi jumlah pelamar per tahap beserta konversi
  persentase terhadap total pelamar lowongan.
* Daftar pelamar terbaru, ringkasan kuota vs pelamar diterima, serta aksi cepat
  buka/tahan/tutup lowongan.

### Data pelamar (`/recruitment/candidates`) — HR
* Kartu ringkasan status (baru, screening, wawancara, ditawarkan, diterima) dan
  tabel pelamar dengan filter lowongan/tahap/sumber/pencarian serta paginasi.
* **Tambah pelamar**: pilih lowongan, identitas (nama, email, telepon, tanggal
  lahir, jenis kelamin), pendidikan, pengalaman, perusahaan/posisi saat ini,
  ekspektasi gaji, sumber (**Website Karier**, **Referensi Karyawan**,
  **LinkedIn**, **Portal Lowongan**, **Walk-in**, **Lainnya**), rating awal,
  unggah CV, dan catatan pelamar.
* Email pelamar unik antar pelamar untuk mencegah entri ganda.
* Ekspor CSV seluruh pelamar terfilter (`/recruitment/export`).

### Detail pelamar (`/recruitment/candidates/{id}`) — HR
* Profil lengkap + tautan CV, rating bintang, riwayat tahapan (timeline audit:
  tahap asal → tujuan, catatan, aktor, waktu), serta formulir edit data pelamar
  (termasuk ganti CV dan rating 1–5).
* **Pindahkan tahap**: Applied → Screening → Interview → Offer, dengan jadwal
  wawancara (`datetime-local`), mode wawancara (tatap muka/daring/telepon),
  pewawancara (dipilih dari karyawan aktif), dan catatan tahap. Perpindahan ke
  tahap wawancara mewajibkan jadwal.
* **Terima sebagai karyawan**: satu klik mengubah pelamar menjadi karyawan —
  NIK dibuat otomatis lewat `EmployeeCode::next()` (format per unit/departemen),
  username dari email, peran **KARYAWAN**, kata sandi awal `Password123!`, unit,
  departemen, posisi, atasan langsung, status kepegawaian, gaji pokok, tanggal
  bergabung, dan akhir kontrak (wajib untuk PKWT/Magang/Outsourcing).
* **Tolak** dengan alasan wajib, atau **mengundurkan diri**; kedua status akhir
  mengunci pipeline namun menyimpan riwayat untuk audit.

### Catatan teknis
* Tabel baru: `job_vacancies`, `candidates`, dan `candidate_stages` (satu baris
  per perpindahan tahap), dengan index unik `job_vacancies.code` dan index pada
  `candidates(job_id)`, `candidates(status)`, `candidates(email)`, serta
  `candidate_stages(candidate_id)`.
* CV disimpan di `storage/uploads/recruitment` (di luar document root) dan
  disajikan lewat `/media/recruitment/{file}` untuk pengguna yang login.
* Badge navigasi `recruitment` menampilkan jumlah pelamar baru yang belum
  disaring pada lowongan yang masih dibuka.
* Notifikasi: lowongan dibuka/ditahan/ditutup (hiring manager), pelamar masuk
  tahap wawancara/penawaran, dan sambutan akun untuk karyawan baru hasil konversi.
* Ekspor CSV memakai argumen *escape* eksplisit agar bebas peringatan PHP 8.4.
* Upgrade skema otomatis (versi 15) saat basis data lama dibuka — idempoten dan
  tidak menyentuh data operasional.

---

## 2.18 Modul Batch 16 — Offboarding & Exit Management

### Antrean HR (`/offboarding`) — HR
* Statistik: pengajuan menunggu atasan, menunggu HR, serah terima berjalan,
  selesai bulan ini, jumlah karyawan keluar dalam 30 hari, dan rata-rata masa
  pemberitahuan (dibandingkan standar `resign_notice_days`).
* Tabel pengajuan dengan filter status/jenis/unit/departemen/pencarian: nomor
  pengajuan, karyawan, jenis, hari terakhir kerja + hitungan hari tersisa,
  notice, progres checklist, dan status. Baris dengan sisa ≤ 7 hari disorot.
* Panel **Kontrak Berakhir ≤ 90 Hari** menampilkan karyawan aktif yang kontraknya
  segera habis beserta tombol **Proses** (form terisi otomatis) atau tautan ke
  pengajuan yang sudah berjalan.
* **Mulai offboarding**: karyawan, jenis (**Mengundurkan Diri**, **PHK**,
  **Akhir Kontrak**, **Pensiun**, **Mangkir**), kategori alasan, tanggal
  pengajuan, hari terakhir kerja, penerima serah terima, dan catatan. Pengajuan
  buatan HR langsung masuk tahap *Menunggu HR* (tanpa approval atasan).
* Ekspor CSV seluruh pengajuan terfilter (`/offboarding/export`).

### Portal karyawan (`/me/offboarding`) — semua peran
* Kartu ringkasan status pengajuan aktif, hari terakhir kerja, progres serah
  terima, dan standar masa pemberitahuan.
* **Ajukan pengunduran diri**: hari terakhir kerja (minimal hari ini), alasan
  utama, penerima serah terima, dan catatan; pengajuan otomatis diteruskan ke
  atasan langsung (atau HR bila tidak ada atasan).
* **Batalkan pengajuan** selama proses belum ditutup.
* **Umpan balik keluar** (exit feedback + rekomendasi) yang dapat diisi kapan
  saja sebelum proses selesai.
* **Persetujuan tim**: atasan langsung melihat dan meninjau pengajuan anggota
  timnya langsung dari portal ini.
* Riwayat seluruh pengajuan atas nama karyawan.

### Detail pengajuan (`/offboarding/{id}`)
* Stepper status: Pengajuan → Persetujuan Atasan → Serah Terima → Selesai
  (plus penanda merah untuk status Ditolak/Dibatalkan).
* Ringkasan: profil karyawan, unit/departemen/posisi, masa kerja, jenis, alasan,
  notice, penerima serah terima, status kepegawaian & akhir kontrak, waktu
  persetujuan atasan dan HR, serta kronologi.
* **Checklist serah terima**: progress bar + item per kategori (**Serah Terima
  Pekerjaan**, **Aset & Perangkat**, **Dokumen**, **Keuangan**, **Akses
  Sistem**, **Lainnya**) dengan PIC (HR/atasan/Finance/IT) dan status
  *Belum Selesai / Selesai / Dikecualikan*. HR dapat menambah item, menandai
  semua selesai, atau menghapus item. **Finance** dapat membuka halaman detail
  dan hanya menyelesaikan item berkategori *Keuangan* (item lain ditolak 403).
* **Exit interview & penyelesaian akhir**: jadwal wawancara, pewawancara,
  rekomendasi (ya/mungkin/tidak), catatan wawancara, nominal + rincian
  penyelesaian (gaji prorata, sisa cuti, potongan).
* **Aksi**: setujui sebagai atasan, setujui HR (membuat checklist otomatis),
  tutup offboarding (wajib checklist 100%), tolak dengan alasan, batalkan
  (karyawan/HR), dan hapus pengajuan draf/ditolak/dibatalkan.
* **Timeline** seluruh perpindahan status beserta aktor dan catatan.

### Catatan teknis
* Tabel baru: `offboarding_requests`, `offboarding_clearance`, dan
  `offboarding_stages`, dengan index unik `offboarding_requests.request_number`.
* Menutup offboarding (`complete`) berjalan dalam satu transaksi: status
  pengajuan menjadi **COMPLETED** dan karyawan di-set `flag = 'RESIGN'` dengan
  `resign_date` = hari terakhir kerja.
* Satu karyawan hanya boleh memiliki satu pengajuan aktif (DRAFT/SUBMITTED/
  MANAGER_APPROVED/IN_PROGRESS) — pengajuan kedua ditolak dengan pesan jelas.
* Badge navigasi `offboarding` menampilkan jumlah pengajuan yang menunggu
  keputusan (atasan/HR).
* Masa pemberitahuan resign dapat diatur HR di **Pengaturan → Laporan & Audit**
  (`resign_notice_days`, 7–180 hari); nilainya dipakai form karyawan, form
  offboarding HR, dan kartu statistik.
* Halaman detail karyawan menampilkan kartu **Offboarding & Exit** berisi
  riwayat pengajuan beserta tautan langsung ke prosesnya (tombol *Mulai
  Offboarding* mengisi form HR otomatis untuk karyawan tersebut).
* Notifikasi: karyawan (persetujuan/penolakan/penutupan), atasan (pengajuan baru,
  serah terima dimulai), HR (pengajuan baru & selesai), dan Finance (penyelesaian
  keuangan).
* Ekspor CSV memakai argumen *escape* eksplisit agar bebas peringatan PHP 8.4.
* Upgrade skema otomatis (versi 16) saat basis data lama dibuka — idempoten dan
  tidak menyentuh data operasional.

---

## 2.19 Modul Batch 17 — Register Aset, BAST & Reset Sistem

### Register aset & inventaris (`/offboarding/{id}#aset`) — HR
* Setiap pengajuan offboarding memiliki **register aset** terpisah dari checklist
  proses: nama aset, **kode aset/serial**, kategori (**Laptop/Komputer**,
  **Telepon/Gadget**, **Kartu Identitas**, **Kartu Akses/Kunci**, **Peralatan
  Kerja**, **Seragam/APD**, **Kendaraan**, **Lainnya**), jumlah (qty), kondisi
  (**Baik**, **Cukup**, **Rusak**, **Hilang**), dan catatan.
* Empat aset default dibuat otomatis saat HR menyetujui pengajuan (laptop &
  adaptor, ID card, kartu akses & kunci, seragam/APD) — dapat diedit/dihapus.
* Status per item: **Belum Kembali** → **Dikembalikan** / **Dikecualikan** /
  **Tidak Dipegang** / **Hilang/Diganti**, diubah langsung dari tabel
  (dropdown inline) dan tercatat siapa penerima serta kapan.
* Tombol **Semua Dikembalikan** menuntaskan sisa item sekaligus.
* Progress serah terima kini **gabungan**: 4 item checklist + 5 aset = 9 item;
  penutupan offboarding **ditolak** selama masih ada aset berstatus
  *Belum Kembali*.

### BAST — Berita Acara Serah Terima (`/offboarding/{id}#bast`)
* HR menerbitkan BAST setelah tahap serah terima dimulai. Penerbitan **ditolak**
  bila masih ada aset belum kembali, kecuali dicentang *"Terbitkan BAST dengan
  catatan aset belum kembali"* (dokumen memuat peringatan).
* Isi dokumen: kop perusahaan, nomor BAST (`BAST/{tahun}/{urut}`), data karyawan
  penyerah (NIK, jabatan, departemen, unit, jenis keluar, hari terakhir kerja),
  tabel aset lengkap (kode, nama, kategori, qty, kondisi, status, catatan),
  total unit, paragraf pernyataan, keterangan, dan tiga kolom tanda tangan
  (**Yang Menyerahkan**, **Yang Menerima**, **Saksi**) + footer penerbit.
* Dokumen dirender **dompdf** → `/offboarding/{id}/bast` (inline) dan
  `?download=1` (unduh). Data aset disimpan sebagai **snapshot JSON** saat
  terbit, sehingga dokumen tidak berubah bila register diperbarui kemudian.
* Bisa diterbitkan ulang (nomor urut baru) dengan penerima/saksi berbeda.

### Reset Sistem (`/system/reset`) — HR
* Halaman khusus untuk membersihkan **seluruh jejak ujicoba/demo** sebelum
  go-live, dengan ringkasan jumlah baris per kelompok data.
* Opsi penghapusan (masing-masing dapat dicentang):
  1. **Data operasional** — presensi, lembur, cuti & saldo, jadwal, payroll &
     slip, klaim, penilaian kinerja, pelatihan, rekrutmen, offboarding (BAST,
     register aset, checklist, riwayat), pengumuman, notifikasi, log aktivitas,
     token remember/password reset.
  2. **Master data organisasi** — unit, departemen, posisi, shift, komponen
     gaji, jenis cuti, kategori klaim, katalog pelatihan, indikator penilaian,
     hari libur, sequence nomor ID.
  3. **Seluruh karyawan kecuali administrator** — akun & profil lain dihapus.
  4. **Berkas unggahan** — foto, bukti klaim, sertifikat, CV, lampiran
     (foto administrator dipertahankan).
* **Selalu dipertahankan:** akun administrator yang menjalankan reset (login,
  kata sandi, peran HR), tabel `settings` (identitas perusahaan, kebijakan
  presensi/payroll/BPJS, versi skema), dan data badan hukum perusahaan.
* Pengaman: wajib mengetik **RESET** + verifikasi **kata sandi** akun sendiri,
  konfirmasi dialog, CSRF, dan catatan audit `system.reset`. Halaman menampilkan
  waktu & pelaksana reset terakhir.
* Setelah reset, sesi tetap aktif dan HR langsung dapat membuat unit organisasi
  serta karyawan baru.

### Catatan teknis
* Tabel baru (versi skema 17): `offboarding_assets` dan `offboarding_bast`
  (index unik `bast_number`).
* `OffboardingModel::progress()` menghitung checklist + aset; `complete()`
  memblokir penutupan bila aset belum tuntas; penghapusan pengajuan ikut
  menghapus aset & BAST.
* Reset berjalan tanpa `FOREIGN KEY` (skema tidak memakai constraint fisik),
  tetapi relasi akun administrator (`business_unit_id`, `department_id`,
  `position_id`, `direct_manager_id`) dilepas sebelum master/karyawan dihapus.
* `resign_notice_days` dapat diubah di **Pengaturan → Laporan & Audit**.

---

## 2.20 Penyempurnaan 17.1 — Target Pengumuman Berlapis & Denda Progresif

### Target pengumuman berlapis (`/announcements/create`)
* Form pengumuman kini punya dua mode audiens: **Semua karyawan aktif** atau
  **Target tertentu**.
* Mode *target* menyediakan lima kelompok pilihan yang dapat **dikombinasikan
  sekaligus**:
  1. **Unit bisnis** (boleh lebih dari satu)
  2. **Departemen** (boleh lebih dari satu)
  3. **Jabatan**
  4. **Peran sistem** (HR / Finance / Karyawan)
  5. **Karyawan tertentu** — dicari berdasarkan nama atau NIK
* Penerima akhir adalah **gabungan (union)** seluruh pilihan tanpa duplikat;
  setiap kelompok menampilkan jumlah pilihan aktif dan bisa dilipat.
* Contoh: pengumuman K3 dikirim ke **Unit Surabaya Plant + Departemen Produksi +
  Rina Kusuma** — karyawan unit lain tidak melihatnya walau beda departemen.
* Penerapan aturan: feed karyawan, halaman detail, penanda "sudah dibaca",
  pencarian, dan **notifikasi lonceng** semuanya memakai daftar target yang sama,
  sehingga jumlah penerima pada statistik keterbacaan akurat.
* Penyimpanan: tabel baru `announcement_targets`
  (`announcement_id`, `target_type`, `target_value`, unik per kombinasi).
  Kolom lama `announcements.audience`/`audience_value` tetap diisi sebagai
  ringkasan (`ALL`, tipe tunggal, atau `MULTI`) agar data lama dan laporan tetap
  kompatibel — pengumuman lama tanpa baris target dibaca dengan aturan lama.

### Denda keterlambatan progresif (`/attendance/settings`)
* Tipe perhitungan baru **PROGRESSIVE** di samping `PER_MINUTE`, `PER_DAY`,
  `FIXED`, dan `PERCENT`.
* Empat tier dengan batas menit dan nominal yang dapat diubah:

  | Tier | Rentang default | Denda default |
  |------|-----------------|---------------|
  | T1 | 0–60 menit (0–1 jam) | Rp 25.000 |
  | T2 | 61–120 menit (1–2 jam) | Rp 50.000 |
  | T3 | 121–180 menit (2–3 jam) | Rp 75.000 |
  | T4 | > 180 menit (> 3 jam) | Rp 125.000 |

* Dua dasar perhitungan:
  * **Per hari terlambat (DAILY)** — setiap hari terlambat dikenakan denda sesuai
    tier-nya lalu dijumlahkan dalam satu periode payroll.
  * **Akumulasi per bulan (MONTHLY)** — total menit terlambat sebulan dipetakan
    ke satu tier dan dikenakan sekali.
* Perhitungan memakai **rincian menit per hari** dari tabel `attendance`
  (bukan rata-rata), sehingga hari 15 menit dan hari 200 menit dihitung pada
  tier berbeda.
* Batas tier divalidasi otomatis (harus naik: `0 < T1 < T2 < T3`) baik di server
  maupun di form, dan berlaku sama pada **rekap presensi bulanan** serta
  **kalkulasi payroll** (kolom `late_deduction` pada slip).
* Rekap menampilkan tier tertinggi yang terkena beserta tooltip rincian menit
  per hari; halaman pengaturan menampilkan simulasi denda untuk 3 hari
  terlambat pada berbagai durasi.

### Catatan teknis
* Versi skema naik ke **18** (`announcement_targets` + indeks unik).
* `AnnouncementModel` menambah `targetsOf()`, `targetKeys()`, `syncTargets()`,
  `normalizeTargets()`, `audienceSummary()`, dan `audienceBreakdown()`;
  `audienceScope()`/`audienceEmployees()`/`canView()` memakai target berlapis
  dengan fallback ke kolom lama.
* `AttendanceModel` menambah `lateTiers()`, `tierFor()`, `progressiveDeduction()`,
  dan `lateMinutesPerDay()`; `lateDeduction()` menerima parameter keempat berupa
  rincian menit per hari (opsional, kompatibel dengan pemanggil lama).
* Setelan baru: `attendance_late_tier_mode`, `attendance_late_tier_{1..3}_max`,
  `attendance_late_tier_{1..4}_amount`.

---

## 2.21 Batch 18 — Email/SMTP & Penjadwal Tugas (Cron)

### Konfigurasi email (`/settings?tab=email`) — HR
* Tiga driver pengiriman, semuanya **native PHP tanpa library**:
  * **SMTP** — soket langsung via `stream_socket_client()`, mendukung
    **SSL (port 465)** maupun **STARTTLS (port 587)**, autentikasi `AUTH LOGIN`
    dan `AUTH PLAIN`, timeout koneksi yang dapat diatur.
  * **`mail()` PHP** — untuk shared hosting yang memakai sendmail.
  * **Log berkas** — mode uji; email tidak dikirim, hanya dicatat ke
    `storage/logs/mail.log` (+ `mail-outbox.log` berisi HTML lengkap).
* Identitas pengirim: email & nama **From**, **Reply-To**, serta timeout.
  Password disimpan di tabel `settings` dan hanya ditimpa bila field diisi
  (ada opsi *hapus password tersimpan*).
* Tombol **Kirim email uji** mengirim pesan contoh ke alamat pilihan dan
  menampilkan hasil nyata (berhasil/gagal beserta pesan server) sebagai flash.
* Tab yang sama menampilkan status antrean (menunggu/terkirim/gagal/hari ini),
  daftar template, dan tips penyedia populer (Gmail App Password, Outlook 365,
  cPanel mail.domain.tld).

### Antrean email (`/mail`) — HR
* **Setiap** email otomatis masuk tabel `email_queue` lebih dulu: penerima,
  template, subjek, isi HTML + teks, status, percobaan, driver, error,
  jadwal percobaan berikutnya, waktu kirim.
* Status: `PENDING` → `SENT` / `FAILED` (setelah **3 percobaan** dengan jeda
  mundur 5, 10, 15 menit) / `CANCELLED`.
* Halaman antrean: kartu ringkasan, filter status/template/pencarian,
  pagination 20 baris, aksi **kirim ulang** dan **batal** per baris,
  tombol **kirim antrean sekarang**, pembersihan riwayat lama (> 7–730 hari),
  serta grafik distribusi per template.
* Halaman detail `/mail/{id}` menampilkan **pratinjau HTML asli** di iframe
  ber-sandbox, versi teks fallback, detail percobaan, dan pesan error terakhir.
* Template email (`app/Views/mail/`): `layout` (kop + footer inline CSS agar
  aman di Gmail/Outlook), `generic`, `contract_expiry`, `leave_expiry`,
  `announcement`, `password_reset`, `test`. Template tak dikenal otomatis
  memakai `generic`.
* Semua tautan aksi di dalam email dibuat **absolut** (memakai `app_url` bila
  diisi, jika tidak dari host request) sehingga tombol tetap berfungsi di luar
  aplikasi.

### Penjadwal tugas (`/scheduler`) — HR
Lima job bawaan, semuanya dapat dijalankan manual dari UI:

| Job | Isi | Interval otomatis |
|-----|-----|-------------------|
| `email_queue` | Mengirim email `PENDING` yang jatuh tempo (batch 1–200) | 5 menit |
| `contract_expiry` | Pengingat kontrak berakhir H-N (default 30 hari): email + notifikasi lonceng | 12 jam |
| `leave_expiry` | Pengingat sisa cuti menjelang 31 Desember (jendela H-N, default 70 hari) | 24 jam |
| `document_expiry` | Pengingat dokumen karyawan (KTP, paspor, SIM, sertifikat, kontrak) yang mendekati kedaluwarsa; dokumen rahasia dilewati | 24 jam |
| `announcement_publish` | Mengirim notifikasi (opsional email) untuk pengumuman terjadwal yang jadwal tayangnya tiba | 15 menit |

* **Idempoten** — pengingat kontrak/cuti tidak dikirim dua kali untuk penerima
  dan subjek yang sama dalam jendela dedup 60/30 hari; notifikasi pengumuman
  dideteksi lewat baris `notifications` dengan tautan pengumuman tersebut.
* Setiap eksekusi dicatat ke `cron_runs` (job, status, sumber `MANUAL`/`CRON`/`AUTO`,
  jumlah data, durasi, pesan) dan ditampilkan sebagai riwayat 15 baris terakhir
  + kartu statistik (total, hari ini, gagal, eksekusi terakhir).
* Preferensi job: aktif/nonaktif per job, jendela pengingat kontrak & cuti,
  ukuran batch email, retensi riwayat, serta opsi **email pengumuman**.
* Tiga cara menjalankan:
  1. **Cron server** (disarankan) — `php public/cron.php [job]`
  2. **HTTP bertoken** — `/cron?token=…` (token dibuat/di-rotasi dari halaman
     penjadwal; juga diterima lewat header `X-Cron-Token`), atau
     `public/cron.php?token=…`
  3. **Mode otomatis** — sapuan ringan sekali per menit saat ada halaman dibuka,
     memakai lock file `storage/cache/cron.lock` agar tidak dobel; dapat
     dimatikan bila cron server sudah dipasang.
* Contoh crontab ditampilkan langsung di halaman penjadwal (path absolut
  aplikasi + alternatif `curl`).

### Integrasi dengan modul lain
* **Reset kata sandi** (`/forgot-password`) kini mengirim tautan sekali pakai
  lewat email (`password_reset`), bukan hanya menulis `password-reset.log`.
  Tautan tetap dicatat di log untuk audit/keadaan darurat.
* **Pengumuman** — audiens berlapis (Batch 17.1) dipakai apa adanya untuk
  notifikasi lonceng dan email pengumuman.
* **Kontrak** — data `employees.contract_end` menjadi sumber pengingat;
  karyawan non-aktif tidak dikirimi email.
* **Cuti** — `leave_balances` (jatah + carry − terpakai) menjadi dasar
  pengingat; info carry over ikut memengaruhi catatan di email.

### Catatan teknis
* Versi skema naik ke **19**; tabel baru `email_queue` (indeks status+publish,
  karyawan, tanggal) dan `cron_runs` (indeks job+tanggal).
* `App\Core\Mailer` — driver & antrean (`queue()`, `deliver()`,
  `processQueue()`, `sendTemplate()`, `sendTest()`, `toEmployee()`, `stats()`),
  penyusun pesan MIME multipart/alternative dengan quoted-printable dan
  encoded-word UTF-8 untuk subjek/nama.
* `App\Core\Scheduler` — definisi job, `run()/runAll()/autoRun()`, `due()`,
  riwayat & statistik, `prune()`, plus `cronLines()` untuk panduan crontab.
* Model: `MailModel` (query antrean, retry/cancel/prune, template, stats) dan
  `SchedulerModel` (job + preferensi + token). Controller baru:
  `MailController`, `SchedulerController`; `SettingsController` mendapat
  `saveEmail()`/`testEmail()`.
* Setelan baru: `mail_{enabled,driver,host,port,encryption,username,password,`
  `from_email,from_name,reply_to,timeout}` dan
  `cron_{auto,job_*,contract_lead_days,leave_lead_days,email_batch,`
  `announcement_email,prune_days,secret}`.

## 2.22 Batch 19 — Dokumen Karyawan & Riwayat Jabatan

### Arsip dokumen (`/documents`) — HR
* Satu tempat untuk **KTP, NPWP, KK, ijazah, sertifikat, kontrak kerja, SK,
  BPJS Kesehatan, BPJS Ketenagakerjaan, SIM, paspor, foto, dan dokumen lain**.
  Jenis beserta ikon, kebutuhan masa berlaku, dan labelnya didefinisikan di
  `DocumentModel::TYPES`.
* Unggah **PDF/JPG/PNG maksimal 5 MB** (validasi MIME asli, bukan sekadar
  ekstensi) ke `storage/uploads/documents/{id_karyawan}/` — di luar web root,
  sehingga tidak bisa diakses langsung tanpa login.
* Metadata: judul, nomor dokumen, tanggal terbit, berlaku sampai, catatan,
  serta penanda **rahasia** (hanya HR yang dapat membuka).
* Status verifikasi **Belum diverifikasi → Terverifikasi / Ditolak**; penolakan
  wajib menyertakan alasan dan otomatis mengirim notifikasi lonceng ke karyawan.
  Unggahan HR dapat langsung ditandai terverifikasi.
* Filter: pencarian (judul/nomor/nama/NIK), jenis, status, masa berlaku
  (akan kedaluwarsa / sudah kedaluwarsa / tanpa masa berlaku), dan unit bisnis.
  15 baris per halaman, ringkasan kartu (total, belum diverifikasi, akan
  kedaluwarsa, cakupan arsip), komposisi per jenis, serta panel "perlu
  perhatian" berisi dokumen terdekat kedaluwarsa.
* Unduh lewat `GET /documents/{id}/download` — memeriksa peran, kepemilikan,
  flag rahasia, dan **realpath containment** sebelum mengirim berkas; setiap
  unduhan dicatat di log audit.

### Portal karyawan (`/me/documents`) — semua peran
* Karyawan melihat dokumennya sendiri (yang **tidak** rahasia) lengkap dengan
  status verifikasi dan sisa masa berlaku.
* Formulir unggah mandiri: berkas baru masuk sebagai **Belum diverifikasi** dan
  HR menerima notifikasi lonceng.
* HR juga dapat mengunggah dokumen untuk karyawan mana pun dari halaman detail
  karyawan (`/employees/{id}#documents`).

### Riwayat jabatan (`/careers`) — HR
* Mencatat **pengangkatan awal, promosi, mutasi, demosi, perpanjangan kontrak,
  penyesuaian gaji, dan perubahan status** dengan tanggal efektif (dan tanggal
  berakhir untuk kontrak berjangka), nomor SK, serta catatan.
* Setiap baris menyimpan **snapshot** nama unit/departemen/jabatan sehingga
  riwayat tetap terbaca walau master organisasi berubah. Nilai gaji sebelumnya
  disimpan untuk perbandingan.
* Opsi **perbarui data karyawan** (default aktif) menyelaraskan
  `employees.business_unit_id/department_id/position_id/employment_status/`
  `basic_salary` dengan catatan baru, lalu mengirim notifikasi ke karyawan.
* Halaman HR: kartu ringkasan (total catatan, promosi vs mutasi, tahun ini,
  perubahan gaji), filter pencarian/jenis/tahun/unit, linimasa per baris,
  daftar "paling dinamis", dan penghapusan catatan.
* Linimasa juga tampil di detail karyawan (`/employees/{id}#career`) dan pada
  portal karyawan (`/me/career`) berikut ringkasan posisi saat ini.

### Integrasi & otomatisasi
* Job `document_expiry` pada `/scheduler` mengirim email + notifikasi untuk
  dokumen yang kedaluwarsa dalam jendela H-N (default **60 hari**, dapat diubah
  di Preferensi Job). Dokumen bertanda rahasia **tidak** dikirimi email.
* Badge sidebar "Dokumen Karyawan" menampilkan jumlah dokumen yang menunggu
  verifikasi; badge diperbarui pada setiap halaman.
* Reset Sistem (Batch 17) ikut membersihkan `employee_documents` dan
  `employee_job_history`.

### Catatan teknis
* Versi skema naik ke **20**; tabel baru `employee_documents` (indeks
  karyawan+status, kedaluwarsa, karyawan+jenis) dan `employee_job_history`
  (indeks karyawan+tanggal, jenis+tanggal).
* Model: `DocumentModel` (filter, pagination, statistik, verifikasi,
  `expiryState()`, opsi karyawan) dan `CareerModel` (filter, riwayat per
  karyawan, rekam jejak sebelumnya, statistik, `create()` dengan snapshot).
* Controller: `DocumentController` (`index/create/store/mine/storeMine/verify/`
  `edit/update/download/destroy`) dan `CareerController`
  (`index/create/store/mine/destroy`).
* Rute baru: `/documents*` (HR), `/me/documents` (semua peran), `/careers*`
  (HR), `/me/career` (semua peran).
* Data demo: `database/seed_documents.php` membuat 135 dokumen contoh beserta
  berkas PDF satu halaman di `storage/uploads/documents/…`, plus 24 catatan
  riwayat jabatan untuk 9 karyawan. Berkas tersebut **dibuat saat seeding**;
  bila hanya mengimpor `database/demo-data.sql` ke MySQL, tautan unduh dokumen
  contoh akan kosong — jalankan seeding ulang (`/system/reset` → instalasi baru)
  atau unggah berkas sendiri.

---

## 2.23 Batch 20 — Pajak (PPh 21, 1721-A1, e-SPT) & Rekap BPJS

Semua angka berasal dari **komponen payroll periode final**
(`payroll_items` + `payroll_item_components` berstatus *Finance Approved* atau
*Paid*), jadi rekap pajak/BPJS selalu sama dengan slip gaji yang dibagikan —
tidak ada tabel angka bayangan.

### Rekap PPh 21 (`/tax`) — HR & Finance
* Satu baris per karyawan setahun: bruto, biaya jabatan 5 % (maks Rp 6 juta),
  iuran pensiun/JHT karyawan, neto, PTKP, PKP, PPh terutang, PPh sudah
  dipotong, dan selisihnya.
* Kartu ringkasan (karyawan, bruto, neto, PKP, PPh terutang, sudah dipotong,
  selisih), **setoran per masa** (bar progres tiap bulan), **sebaran PTKP**,
  dan panel selisih kurang/lebih potong.
* Filter tahun pajak, unit bisnis, dan pencarian nama/NIK/NPWP. Aksi
  **Terbitkan Semua** menghormati filter yang aktif.
* Rumus sama persis dengan mesin payroll (`SalaryModel::biayaJabatan()` dan
  `SalaryModel::progressiveTax()`): PKP dibulatkan ke bawah ribuan, lapisan
  UU HPP 5 / 15 / 25 / 30 / 35 %.
* Selama tahun pajak belum 12 masa, selisih ditandai **“selisih berjalan”**
  (bukan kurang/lebih potong final) karena PPh bulanan masih memakai proyeksi
  setahun dan baru dinolkan pada masa Desember.

### Bukti potong 1721-A1 (`/tax/{id}`)
* Halaman rincian: identitas, urutan perhitungan setahun, komposisi penghasilan
  bruto (gaji pokok, tunjangan, lembur, THR, lain-lain), daftar slip bulanan
  yang dipakai, dan panel bukti potong.
* **PDF 1721-A1** resmi (dompdf, kop perusahaan + NPWP pemotong) memuat nomor
  bukti potong, identitas penerima, rincian bruto/pengurang/neto/PKP/lapisan
  tarif, PPh terutang vs dipotong, kolom tanda tangan HR & Finance, serta
  **QR verifikasi publik** (`/tax/verify/{id}/{tahun}`).
* Cetak pertama oleh HR/Finance **menerbitkan nomor otomatis** (`1.1-{tahun}-{urut}`)
  dan menyimpan **snapshot angka** ke `tax_slips.detail_snapshot`, sehingga
  revisi payroll berikutnya tidak mengubah dokumen yang sudah diserahkan.
* Bukti potong dapat **diterbitkan ulang** (memperbarui snapshot) atau
  **ditarik kembali** dari halaman rincian; keduanya tercatat di log aktivitas.

### Export e-SPT (`/tax/export`)
* CSV UTF-8 (BOM, delimiter koma, format angka polos) berisi satu baris per
  karyawan dengan kolom 1721-I: NIK, NPWP, nama, status PTKP, masa, bruto,
  biaya jabatan, iuran pensiun, neto, PTKP, PKP, PPh terutang, PPh dipotong,
  selisih — ditutup baris `TOTAL`. Siap diolah/diimpor ke aplikasi e-SPT DJP
  atau dijadikan lampiran SPT.

### Rekap BPJS (`/bpjs`) — HR & Finance
* Ringkasan per program **KES, JHT, JP, JKK, JKM** dengan porsi perusahaan vs
  karyawan, jumlah peserta, dan total setoran; filter tahun, bulan
  (termasuk **Semua bulan**), dan unit bisnis.
* Rincian per peserta: nomor BPJS Kesehatan & Ketenagakerjaan, upah, iuran tiap
  program, total perusahaan/karyawan.
* **Tren 12 bulan** (kolom setoran per masa), serta indikator **kelengkapan
  nomor peserta** (berapa karyawan aktif yang nomornya belum diisi).
* Export **CSV** dan **PDF landscape** siap dilampirkan ke laporan Finance.

### Portal karyawan (`/me/tax`)
* Karyawan melihat daftar bukti potong 1721-A1 miliknya per tahun pajak,
  ringkasan PPh terakhir & akumulasi, lalu mengunduh PDF-nya. Nomor bukti
  potong, bruto, PPh, dan tanggal terbit ditampilkan apa adanya dari arsip HR.
* Karyawan tidak dapat membuka bukti potong rekan lain (`403`) maupun halaman
  rekap HR.

### Catatan teknis
* Versi skema naik ke **21**; tabel baru `tax_slips` (unik per
  `employee_id + tax_year`, indeks tahun) menyimpan snapshot bukti potong.
* `PayrollModel::calculate()` kini juga menyimpan **komponen BPJS sisi
  perusahaan** (`type = 'EMPLOYER'`, `kind = 'BPJS'`) agar rekap per program
  dapat dirinci tanpa menghitung ulang persentase.
* `SalaryModel` mendapat `biayaJabatan()` dan `progressiveTax()` — dipakai
  bersama oleh kalkulasi payroll dan rekap 1721-A1 sehingga angkanya identik.
* Model: `TaxModel` (filter, rekap tahunan/bulanan, sebaran PTKP, rincian
  karyawan, penerbitan/penarikan bukti potong, snapshot) dan `BpjsModel`
  (program, rincian peserta, ringkasan, tren bulanan, kelengkapan nomor).
* Controller: `TaxController` (`index/show/issue/issueAll/revoke/pdf/verify/`
  `export/mine`) dan `BpjsController` (`index/csv/pdf`).
* Rute baru: `/tax*`, `/bpjs*` (HR & Finance), `/tax/{id}/pdf` (HR/FIN atau
  pemilik), `/me/tax` (semua peran), `/tax/verify/{id}/{tahun}` (publik,
  tanpa login — dipakai QR bukti potong).
* Menu baru **Pajak & Jaminan Sosial** (HR/FIN) dan **Bukti Potong Pajak** di
  portal karyawan.
* Data demo: `database/seed_payroll.php` melengkapi presensi 9 bulan, membuat
  36 periode payroll per unit lewat **mesin payroll asli** (bukan angka
  hardcode), memindahkan status ke `FINANCE_APPROVED`/`PAID` beserta tanda
  tangan, lalu menerbitkan 75 dari 111 bukti potong — sisanya dibiarkan agar
  aksi “Terbitkan Semua” dapat diuji.

---

## 2.24 Penyempurnaan 20.1 — Visibilitas Menu per Role

Menu samping dapat diatur tanpa menyentuh kode:

1. **Berkas konfigurasi** — `app/config/menu.php` (nilai bawaan untuk semua
   server, ikut di-commit):

```php
return [
    'hidden'        => ['logs.index', 'attendance.settings'], // default item
    'hidden_groups' => ['recruit'],                          // default grup
    'locked'        => ['dashboard', 'settings.index'],       // item terkunci
];
```

2. **Pengaturan → Menu Navigasi** (`/settings?tab=menu`, HR Administrator)
   menampilkan tabel dengan satu baris per grup dan item, serta kolom checkbox
   bagi HR Administrator (`HR`), Administrator (`ADMIN`), Finance (`FIN`), dan
   Karyawan (`KARYAWAN`). Matriks disimpan sebagai JSON pada `settings`
   (`menu_visibility_by_role`); setiap role dapat memiliki pilihan berbeda.

* **Nilai awal** — sebelum matriks disimpan, `roles` pada katalog menu menjadi
  nilai awal visibilitas item, lalu `hidden`/`hidden_groups` pada config
  menyembunyikan item atau grup untuk semua role. Pengaturan global lama
  (`menu_hidden_items`, `menu_hidden_groups`) tetap diterapkan sampai HR
  menyimpan matriks pertama kali; setelah itu matriks per-role menjadi sumber
  pengaturan, dan tombol **Bawaan Config** menghapus matriks maupun nilai lama.
* **Kunci menu** — Dashboard, Pengaturan HR & Payroll, serta item pada kunci
  `locked` tidak dapat dimatikan untuk role yang memang mendapat menu tersebut.
  Grup yang memuat item terkunci (`main`, `system`) juga tidak dapat dimatikan.
  Kunci tidak memberikan menu/akses tambahan kepada role yang tidak memilikinya.
* **Grup dan item** — checkbox grup adalah gerbang tambahan yang menyembunyikan
  semua item grup tersebut untuk role terkait; checkbox item mengatur tautannya
  secara individual. Tombol **Tampilkan Semua** mengaktifkan seluruh kombinasi
  menu-role yang dapat diubah.
* **Visibilitas bukan hak akses** — pengaturan hanya mengubah sidebar. Route
  dan controller tetap menegakkan RBAC, sehingga menampilkan tautan untuk role
  lain tidak memberi izin untuk membuka route. Sebaliknya, menyembunyikan tautan
  tidak mencabut izin route yang memang dimiliki role tersebut. Pengaturan menu
  hanya dapat diubah oleh HR Administrator, dan setiap penyimpanan dicatat
  sebagai `settings.menu` pada log aktivitas.
* Tidak ada perubahan skema basis data; pengaturan memakai tabel `settings`
  yang sudah ada. Pengaturan payroll/cut-off tidak terpengaruh.

---

## 2.25 Batch 21 — REST API `/api/v1` untuk Aplikasi Android

Aplikasi Android karyawan berbicara dengan server lewat REST API JSON di
`/api/v1` (spesifikasi lengkap: **`docs/openapi.yaml`**, OpenAPI 3.1 — bisa
dibuka di Swagger Editor/Postman). API memakai model, aturan, dan mesin
persetujuan yang sama dengan aplikasi web, jadi tidak ada logika ganda.

### Autentikasi token

```bash
# 1) Login kata sandi → dapat access + refresh token
curl -X POST https://hris.asiaraya.co.id/api/v1/auth/login \
  -H 'Content-Type: application/json' \
  -d '{"identifier":"dimas.aditya@asiaraya.co.id","password":"<kata-sandi>","device_name":"Pixel 8","platform":"android","app_version":"1.0.0"}'

# 1a) Atau login Google: Android mendapat id_token dari Credential Manager
curl -X POST https://hris.asiaraya.co.id/api/v1/auth/google \
  -H 'Content-Type: application/json' \
  -d '{"id_token":"<Google ID token>","device_name":"Pixel 8","platform":"android","app_version":"1.0.0"}'

# 2) Pakai token HRIS pada setiap request
curl https://hris.asiaraya.co.id/api/v1/auth/me -H 'Authorization: Bearer ar_…'
```

* **Access token** berlaku 8 jam, **refresh token** 30 hari dan **dirotasi**
  setiap kali dipakai (`POST /auth/refresh`). Keduanya opaque dan disimpan
  sebagai SHA-256 di tabel `api_tokens`, sehingga bisa dicabut seketika
  (`POST /auth/logout`, atau seluruh perangkat sekaligus oleh HR).
* Maksimal **10 perangkat aktif** per karyawan; token kedaluwarsa dibersihkan
  otomatis saat login berikutnya.
* Login dibatasi 5 kegagalan/menit per IP (`429 TOO_MANY_ATTEMPTS`).

### Format balasan

```json
{ "success": true, "data": { }, "meta": { "request_id": "req_…", "server_time": "2026-10-30T06:34:05+07:00", "version": "2.17.5" } }
{ "success": false, "code": "VALIDATION_ERROR", "message": "Alasan cuti wajib diisi.", "errors": { "reason": "Alasan cuti wajib diisi." }, "meta": { } }
```

Daftar berhalaman selalu menyertakan `meta.pagination`
(`page`, `per_page`, `total`, `total_pages`, `has_more`). Setiap respons
membawa header **`X-Request-Id`** (kirim sendiri untuk memakai ID yang sama di
log aplikasi) dan `Accept-Language` tidak dipakai — seluruh pesan berbahasa
Indonesia.

### Daftar endpoint

| Kelompok | Endpoint |
|----------|----------|
| Auth | `POST /auth/login`, `POST /auth/google`, `POST /auth/refresh`, `POST /auth/logout`, `GET /auth/me`, `GET /app/config` |
| Profil | `GET /me/profile?year=` — data kepegawaian lengkap pemilik token (alias: `GET /me`, `GET /profile`; blok datar `data.employee`) |
| Pengumuman | `GET /announcements`, `GET /announcements/{id}`, `POST /announcements/{id}/read` |
| Jadwal | `GET /schedule/today`, `GET /schedule?from&to`, `GET /shifts`, `GET /schedule-requests`, `POST /schedule-requests`, `POST /schedule-requests/{id}/cancel` |
| Presensi | `GET /attendance/today`, `POST /attendance/punch`, `GET /attendance/history?month`, `GET /attendance/summary?month` |
| Lembur | `GET /overtimes`, `GET /overtimes/policy`, `POST /overtimes`, `POST /overtimes/{id}/cancel` |
| Cuti | `GET /leave/types`, `GET /leave/balances`, `GET /leaves`, `GET /leaves/{id}`, `POST /leaves`, `POST /leaves/{id}/cancel` |
| Slip gaji | `GET /payslips`, `GET /payslips/{id}`, `GET /payslips/{id}/pdf` |
| Klaim | `GET /claim-categories`, `GET /claims`, `GET /claims/{id}`, `POST /claims`, `POST /claims/{id}/cancel` |
| Pajak | `GET /tax-slips`, `GET /tax-slips/{year}`, `GET /tax-slips/{year}/pdf` |
| Notifikasi | `GET /notifications`, `POST /notifications/{id}/read`, `POST /notifications/read-all` |
| Persetujuan | `GET /approvals?type=`, `GET /approvals/summary`, `POST /approvals/{type}/{id}/decide` |

### Profil karyawan (`GET /me/profile`)

Layar *Profil & Pengaturan* di aplikasi Android memakai endpoint khusus ini,
bukan `/auth/me` (yang hanya berisi sesi + penghitung beranda):

```bash
curl 'https://hris.asiaraya.co.id/api/v1/me/profile?year=2026' \
  -H 'Authorization: Bearer ar_…'
```

| Blok | Isi |
|------|-----|
| `profile` | NIK, nama, nama panggilan, foto, peran + label, status kepegawaian |
| `employee` | **bentuk datar** (sama dengan `data.employee` pada `login`/`auth/me`): id, NIK, nama, panggilan, email, telepon, alamat, peran, status, kontrak, masa kerja, data pribadi, organisasi, atasan |
| `employment` | status PKWT/PKWTT, tanggal bergabung, `tenure` (masa kerja + label), kontrak (`remaining_days`, `expiring_soon` ≤ 60 hari), tanggal resign |
| `organization` | unit bisnis, departemen, jabatan (id, nama, kode) |
| `manager` | atasan langsung: nama, email, jabatan, departemen, status (null bila belum ditetapkan) |
| `contact` | email perusahaan, username, telepon, alamat, `google_linked` |
| `personal` | tanggal lahir, umur, jenis kelamin, status pernikahan, agama |
| `payroll` | gaji pokok + label rupiah, status pajak, NPWP, BPJS Kesehatan/Ketenagakerjaan, bank & nomor rekening tersamar |
| `leave` | ringkasan cuti tahun `?year=` + saldo per jenis (kuota, terpakai, sisa, progress) |
| `documents` | jumlah dokumen total/terverifikasi/belum/ditolak/akan kedaluwarsa |
| `permissions` | peran, `can_approve`, `is_manager`, `editable_fields`, `email_change_requires_hr` |

Endpoint bersifat *employee-scoped* — tidak ada parameter id karyawan, sehingga
hanya data pemilik token yang dapat dibaca; tanpa token → `401 UNAUTHENTICATED`.
Alias `GET /api/v1/me` dan `GET /api/v1/profile` mengembalikan respons yang sama
persis; token dibaca dari `Authorization: Bearer`, cadangan `X-Api-Token`
(atau `?access_token=`) untuk klien yang tidak bisa mengirim header.

### Presensi dari Android

`POST /attendance/punch` menerima JSON (selfie sebagai data URL base64) atau
`multipart/form-data` (berkas `photo`). Aturan web tetap berlaku: koordinat
wajib, geofence unit (radius per unit bisnis, bypass untuk shift WFH sesuai
pengaturan), selfie wajib bila diaktifkan, dan cap waktu ditambahkan server.

```bash
curl -X POST https://hris.asiaraya.co.id/api/v1/attendance/punch \
  -H 'Authorization: Bearer ar_…' \
  -H 'Content-Type: application/json' \
  -H 'Idempotency-Key: 5f0c1e6a-punch-in' \
  -d '{"type":"in","lat":-6.2242,"lng":106.8090,"accuracy":12,"photo":"data:image/jpeg;base64,…","note":"Datang lebih awal"}'
```

* **`Idempotency-Key`** (opsional, maks 80 karakter) menyimpan hasil presensi di
  tabel `api_punch_logs`. Retry dengan kunci sama mengembalikan hasil yang sama
  (`meta.idempotent_replay = true`) tanpa membuat baris presensi kedua — aman
  untuk mode offline/antrean di aplikasi.
* Sumber presensi dicatat sebagai `ANDROID` (web: `PWA`) sehingga mudah
  dibedakan pada Live Monitoring.
* Batas 30 permintaan presensi/menit per karyawan.

### Unduhan PDF (slip gaji & 1721-A1)

DownloadManager Android tidak bisa mengirim header, jadi setiap slip/bukti
potong menyertakan `download_url` bertanda tangan:

```
/api/v1/payslips/897/pdf?employee=4&expires=1793317201&signature=c350e1aa…
```

Tanda tangan HMAC-SHA256 (`app_key`) terikat pada **resource + id + employee +
waktu kedaluwarsa** dan berlaku **5 menit**; nilai yang diubah atau kedaluwarsa
ditolak `401`. Dengan header `Authorization` biasa, endpoint yang sama juga
bisa dipakai langsung (HR/Finance boleh mengunduh milik karyawan lain).

### Kotak masuk persetujuan

`GET /approvals` mengembalikan pengajuan yang menunggu keputusan **pengguna
yang login**:

* **Atasan langsung** (`employees.direct_manager_id`) melihat pengajuan timnya
  pada tahap `PENDING`.
* **HR Administrator/Administrator** melihat semua `PENDING` dan `MANAGER_APPROVED`
  (cuti, lembur, jadwal, klaim) — tahap final — kecuali pengajuan sesama approver final
  yang masih menunggu atasan.
* **Finance** melihat klaim yang menunggu keputusan akhir.
* Pengajuan sendiri **tidak pernah** muncul di kotak masuk pengguna.

`POST /approvals/{leave|overtime|schedule|claim}/{id}/decide` dengan
`{"decision":"APPROVED|REJECTED","note":"…"}` menjalankan **`ApprovalEngine`**
yang sama dengan halaman web: atasan → `MANAGER_APPROVED`, HR Administrator/Administrator
→ `APPROVED` final, penolakan mengakhiri pengajuan. Efek samping ikut berjalan (saldo cuti
dipotong, presensi ditandai `LEAVE`, shift ditulis ulang, kompensasi lembur
dihitung, notifikasi + audit `approval.MANAGER`/`approval.HR`). Pengguna tidak
bisa memutus pengajuannya sendiri.

Respons `decide` memuat `stage` (`MANAGER`/`HR`/`FINAL`) dan `final` (boolean).
Untuk pengajuan milik HR Administrator/Administrator (atau HR Administrator/Administrator/Finance
pada klaim), `stage` tetap `MANAGER` tetapi `final: true` karena keputusan atasan
langsung sudah mengakhiri pengajuan.

### Skema & data demo

* `Schema::VERSION` kini **24** — versi 24 menyelesaikan otomatis pengajuan
  lama milik HR/Finance yang masih tertahan pada `MANAGER_APPROVED`
  (`ApprovalEngine::finalizeLegacy()`), lihat batch 21.7.
* `Schema::VERSION` naik ke **22** — tabel baru `api_tokens`
  (employee, hash access/refresh, perangkat, masa berlaku, `revoked_at`) dan
  `api_punch_logs` (idempotensi presensi). Migrasi berjalan otomatis saat
  bootstrap.
* `database/seed_api.php` membuat **token demo** (hanya pada instalasi demo):
  `DEMO-API-HR-TOKEN-0001`, `DEMO-API-MANAGER-TOKEN-0002`,
  `DEMO-API-EMPLOYEE-TOKEN-0004` (berlaku 1 tahun). Pada instalasi produksi
  tabel kosong dan token dibuat lewat login.

### Catatan teknis

* `App\Core\ApiRequest` (header/JSON/idempotency/request-id),
  `App\Core\ApiAuth` (token, rotasi, signature unduhan),
  `App\Core\ApiController` (amplop JSON, validasi, PDF) dan
  `App\Core\ApprovalEngine` (mesin persetujuan bersama web & API).
* `App\Controllers\Api\V1\*` — 11 controller tipis di atas model yang sudah
  ada; `ApiPresenter` menyeragamkan bentuk JSON.
* `Auth::findById()`, `Auth::setUser()`, `Auth::verifyCredentials()` baru agar
  request API memakai Auth/model yang sama tanpa sesi cookie.
* `AttendanceModel::checkIn()` menerima parameter `$source` (`PWA`/`ANDROID`).
* Route API didaftarkan dengan `auth=false, csrf=false` (stateless, bearer) dan
  404 pada `/api/*` selalu JSON.
* Tidak ada CORS: klien native tidak memerlukannya, dan cookie sesi tidak
  dipakai pada jalur API.

---

## 2.26 Perbaikan 21.1 — Dropdown Departemen & Shift Presensi Harian

Dua keluhan operasional yang diperbaiki tanpa perubahan skema
(`Schema::VERSION` tetap **22**).

### 1. Dropdown departemen kosong pada tambah/ubah karyawan

* **Gejala** — memilih Business Unit (atau membuka form ubah karyawan yang
  unitnya sudah terisi) membuat daftar **Departemen** kosong, sehingga
  karyawan tidak bisa diberi departemen.
* **Penyebab** — `EmployeeModel::departmentsOf()` hanya mengambil
  `id, name, code`. Formulir mengandalkan atribut `data-unit` pada setiap
  `<option>` untuk menyaring departemen sesuai unit; karena kolom
  `business_unit_id` tidak ikut di-query, semua opsi ber-`data-unit="0"`
  dan skrip penyaring menyembunyikan seluruhnya.
* **Perbaikan**
  * `departmentsOf()` mengembalikan `business_unit_id`; `positionsOf()`
    mengembalikan `department_id` dan `basic_salary` (sebelumnya kosong pada
    mode tanpa filter, sehingga penyaringan posisi per departemen dan
    pengisian gaji pokok otomatis tidak berjalan).
  * Penyaring di `employees/form.php` ditulis ulang (`applyFilter()`): tetap
    menyaring per unit/departemen, tetapi bila **belum ada pemetaan** (unit
    belum punya departemen, atau departemen belum punya posisi) semua opsi
    ditampilkan kembali disertai petunjuk “Belum ada departemen untuk unit
    ini — daftar menampilkan semua departemen. Lengkapi pemetaan unit di Unit
    Organisasi.” Formulir tidak lagi buntu karena data master belum lengkap.
  * Pilihan yang sudah tersimpan tetap terpilih saat halaman ubah dibuka.

### 2. Presensi harian menampilkan “Tanpa shift”

* **Gejala** — karyawan sudah dijadwalkan shift, tetapi kolom **Shift** pada
  `/attendance/daily` tetap “Tanpa shift” sampai ia melakukan check-in.
* **Penyebab** — kolom `attendance.shift_id` baru diisi saat check-in
  (`AttendanceModel::checkIn`), sedangkan daftar harian hanya membaca
  `work_shifts` lewat `a.shift_id`. Baris tanpa check-in (belum presensi) dan
  baris ALPA lama karena itu kehilangan informasi shift.
* **Perbaikan**
  * `AttendanceModel::daily()` melengkapi baris tanpa `shift_id` dari tabel
    `schedules` untuk tanggal yang sedang dilihat — satu query batch
    (dipecah per 500 karyawan) agar tetap ringan, aturan pemilihan shift sama
    dengan `shiftOn()` yang dipakai saat check-in. Kolom shift, jam masuk/
    keluar, dan toleransi kini tampil sejak sebelum presensi.
  * `dailyStats()` tidak menjalankan pencarian tambahan karena hanya
    membutuhkan status dan durasi.
  * Riwayat presensi karyawan (`/me/attendance`) kini punya **kolom Shift**
    (nama + jam masuk–keluar) dan endpoint
    `GET /api/v1/attendance/history` juga memakai jadwal sebagai cadangan,
    sehingga hari ALPA/izin tetap menampilkan shift yang seharusnya.
  * `markAbsent()` menyimpan `shift_id` + `operational_type` dari jadwal saat
    membuat baris ALPA, jadi data presensi baru konsisten sejak awal.

### Catatan teknis

* Berkas berubah: `app/Models/EmployeeModel.php`,
  `app/Models/AttendanceModel.php`, `app/Views/employees/form.php`,
  `app/Views/attendance/mine.php`, `app/bootstrap.php`
  (versi **2.17.1**, build `2026.11.02`).
* Tidak ada perubahan API/kontrak: bentuk JSON tetap sama; endpoint riwayat
  presensi hanya kini lebih sering mengisi `shift_name`.
* Verifikasi: 12 departemen tampil dan tersaring per unit (unit 1 → 5, unit 2
  → 3, unit 3 → 2, unit 4 → 2), edit karyawan tetap memilih departemen
  tersimpan; presensi harian
  tanpa baris presensi menampilkan “Shift Pagi 08:00–17:00”, baris ALPA
  lama juga, `mark-absent` massal menulis shift untuk 111 baris, riwayat
  karyawan menampilkan kolom Shift, halaman harian/live/rekap/export serta
  `/me/attendance` dan API tetap 200.

---

## 2.27 Perbaikan 21.2 — Privasi Pengajuan & Login Tanpa Akun Demo

Fokus batch ini adalah **privasi data pengajuan** dan kebersihan halaman masuk.
Tidak ada perubahan skema (`Schema::VERSION` tetap **22**) maupun kontrak API.

### 1. Pemberitahuan akun demo dihapus dari form login

* Kotak “Akun demo untuk pengujian” beserta tombol isi-otomatis (email +
  kata sandi) dihapus dari `app/Views/auth/login.php`, termasuk metode
  `AuthController::demoAccounts()` dan CSS `.demo-cred` yang menjadi mati.
* Kredensial demo tetap tersedia di dokumentasi (readme §1 dan seeder) untuk
  kebutuhan pengujian internal, tetapi **tidak pernah lagi dirender** di
  halaman publik. Halaman login kini hanya berisi formulir, tombol Google,
  dan kontak bantuan.

### 2. Setiap pengguna hanya melihat pengajuannya sendiri

Aturan yang berlaku sekarang:

| Peran | Lembur | Cuti | Perubahan jadwal |
|---|---|---|---|
| **Karyawan (tanpa bawahan)** | `Lembur Saya` — hanya miliknya | `Cuti Saya` — hanya miliknya | `Jadwal Saya` — hanya pengajuannya |
| **Atasan langsung (punya bawahan)** | pengajuannya sendiri | antrean **anggota timnya saja** | antrean **anggota timnya saja** |
| **HR** | seluruh perusahaan | seluruh perusahaan | seluruh perusahaan |
| **FIN** | — (tanpa menu) | — (tanpa menu) | — (tanpa menu) |

Yang diubah:

* **Guard URL** — `LeaveController::index()` dan
  `ScheduleController::requests()` mengarahkan karyawan **tanpa bawahan**
  ke halaman pribadinya (`/me/leave`, `/me/schedule`). Sebelumnya halaman
  `/schedules/requests` terbuka untuk semua peran karyawan dan menampilkan
  **seluruh pengajuan perubahan jadwal perusahaan** (nama, ID, divisi, dan
  alasan) — sekarang hanya tim sendiri, atau dialihkan bila tidak punya tim.
* **Filter tim di query** — `ScheduleModel::requests()`,
  `countRequests()`, dan `requestStats()` menerima filter `manager`
  (`e.direct_manager_id = ?`) sehingga angka statistik dan daftar mengikuti
  cakupan tim, bukan total perusahaan.
* **Menu** — item “Persetujuan Cuti Tim” dan “Perubahan Jadwal” memakai
  penanda `requires_reports` di `app/Core/Nav.php`, sehingga hanya tampil
  bila pengguna benar-benar membawahi karyawan aktif (HR selalu melihatnya).
  Tombol “Status Pengajuan” di `/me/schedule` diganti “Persetujuan Tim” dan
  hanya tampil untuk atasan.
* **Badge angka** — `DashboardModel::badges()` menghitung antrean perusahaan
  hanya untuk HR/Finance. Karyawan biasa melihat jumlah pengajuan
  **miliknya sendiri**, jadi angka di sidebar tidak lagi membocorkan volume
  pengajuan orang lain.
* **Pemeriksaan IDOR** (sudah benar, ditambah uji regresi): `GET
  /api/v1/leaves/{id}`, `POST /api/v1/leaves/{id}/cancel`, dan `POST
  /api/v1/overtimes/{id}/cancel` mengembalikan `404 NOT_FOUND` untuk
  pengajuan milik orang lain; `POST /leave/{id}/decide` menolak pengguna yang
  bukan atasan/HR dan tidak mengubah status apa pun.

### Catatan teknis

* Berkas berubah: `app/Core/Auth.php` (helper `hasReports()`),
  `app/Core/Nav.php`, `app/Controllers/AuthController.php`,
  `app/Controllers/LeaveController.php`, `app/Controllers/ScheduleController.php`,
  `app/Models/DashboardModel.php`, `app/Models/ScheduleModel.php`,
  `app/Views/auth/login.php`, `app/Views/schedules/{mine,requests}.php`,
  `public/assets/css/app.css`, `app/bootstrap.php` (versi **2.17.2**).
* Verifikasi: halaman login tidak lagi memuat email/kata sandi demo;
  karyawan tanpa bawahan → `/leave` & `/schedules/requests` dialihkan (302);
  atasan 73 bawahan hanya melihat pengajuan timnya (uji 2 pengajuan
  perubahan jadwal: milik tim tampil, milik karyawan lain tidak);
  HR melihat seluruh data; `/me/leave`, `/me/overtime`, `/me/schedule` tetap
  menampilkan data pribadi; API karyawan mengembalikan 404 untuk ID asing.

---

## 2.28 Perbaikan 21.3 — Notifikasi Persetujuan ke Atasan (403 Akses Ditolak)

### Gejala

Staf mengajukan lembur → atasan langsung menerima notifikasi
“Pengajuan lembur baru — Menunggu persetujuan Anda sebagai atasan langsung.”
Begitu notifikasi diklik, halaman tujuan menampilkan **403 Akses Ditolak**.

### Penyebab

1. Notifikasi menyimpan tautan `/overtime?status=OPEN`, sedangkan rute
   `/overtime` hanya dibuka untuk peran **HR**. Atasan yang berperan
   `KARYAWAN` (atau `FIN`) selalu ditolak router sebelum sampai ke controller.
2. Lebih dalam lagi: **tidak ada halaman persetujuan lembur untuk atasan**.
   Satu-satunya halaman lembur adalah milik HR, sehingga tautan itu memang
   tidak punya tujuan yang sah bagi atasan.
3. Masalah serupa ditemukan pada pemeriksaan menyeluruh:
   * `/leave` dan `/schedules/requests` juga hanya dibuka untuk
     `HR` + `KARYAWAN`. **Atasan langsung yang berperan FIN** (mis. Finance
     Manager dengan 3 bawahan) kena 403 pada notifikasi cuti & perubahan
     jadwal, padahal ia justru approver tahap 1.
   * Endpoint `POST /overtime/{id}/decide`, `/leave/{id}/decide`, dan
     `/schedules/requests/{id}/decide` menolak peran FIN dengan alasan yang
     sama.

### Perbaikan

* **Halaman persetujuan lembur tim** — `/overtime` kini dibuka untuk semua
  peran yang menjadi atasan langsung (`HR`, `KARYAWAN`, `FIN`). Bila pengguna
  bukan HR:
  * data dibatasi lewat filter baru `OvertimeModel::where(['manager' => id])`
    (`e.direct_manager_id`), termasuk angka KPI dan statistik;
  * status bawaan menjadi *Perlu Tindakan*;
  * seluruh kontrol HR disembunyikan — tambah lembur manual, bulk decide,
    input jam aktual, pembatalan, grafik sebaran jam, kebijakan (termasuk
    form ubah), rekap per unit, jam terbanyak, dan export CSV;
  * tombol setujui/tolak tetap ada dan memanggil `ApprovalEngine` yang sama
    (atasan → `MANAGER_APPROVED`, HR → final).
* **Karyawan tanpa bawahan** yang membuka `/overtime`, `/leave`, atau
  `/schedules/requests` dialihkan (302) ke halaman pribadinya
  (`/me/overtime`, `/me/leave`, `/me/schedule`) — tidak ada lagi 403.
* **Role FIN** ditambahkan pada rute `/leave`, `/overtime`,
  `/schedules/requests`, dan ketiga endpoint keputusan, sehingga atasan
  berperan FIN dapat memproses pengajuan timnya.
* **Menu** — item baru “Persetujuan Lembur Tim” (grup portal, penanda
  `requires_reports`), dan grup portal tidak lagi hilang total untuk peran
  non-karyawan: bila yang lolos filter hanya menu persetujuan, label grupnya
  menjadi “Persetujuan Tim”. Menu hanya tampil untuk pengguna yang benar-benar
  membawahi karyawan aktif.

### Hasil pemeriksaan tautan notifikasi

| Notifikasi | Penerima | Tautan | Sebelum | Sesudah |
|---|---|---|---|---|
| Pengajuan lembur baru | Atasan langsung | `/overtime?status=OPEN` | **403** | 200 (halaman tim) |
| Pengajuan cuti baru | Atasan langsung | `/leave?status=OPEN` | 403 bila atasan berperan FIN | 200 (halaman tim) |
| Pengajuan perubahan jadwal | Atasan langsung | `/schedules/requests` | 403 bila atasan berperan FIN | 200 (halaman tim) |
| Status lembur/cuti/klaim untuk pemohon | Karyawan | `/me/overtime`, `/me/leave`, `/claims/{id}` | 200 | 200 |
| Klaim biaya menunggu persetujuan | Atasan langsung | `/claims/{id}` | 200 (controller mengizinkan atasan) | 200 |
| Offboarding menunggu persetujuan | Atasan langsung | `/offboarding/{id}` | 200 | 200 |
| Penilaian kinerja menunggu Anda | Atasan langsung | `/performance/team/{id}` | 200 | 200 |
| Pengumuman, kontrak, dokumen, pelatihan, slip | Karyawan | `/me/*`, `/announcements/{id}` | 200 | 200 |

### Catatan teknis

* Berkas berubah: `app/Controllers/OvertimeController.php`,
  `app/Models/OvertimeModel.php`, `app/Views/overtime/index.php`,
  `app/Core/Nav.php`, `public/index.php`, `app/bootstrap.php`
  (versi **2.17.3**).
* Tidak ada perubahan skema (`Schema::VERSION` tetap **22**) maupun kontrak
  REST API.
* Verifikasi end-to-end: pengajuan lembur karyawan → notifikasi atasan →
  klik → halaman 200 (bukan 403) → setujui → status `MANAGER_APPROVED` dengan
  `manager_id` atasan; alur yang sama diuji untuk cuti dan perubahan jadwal;
  atasan berperan FIN dapat membuka ketiga halaman dan memutus pengajuan
  (status berubah, bukan 403); karyawan tanpa bawahan selalu dialihkan ke
  halaman pribadi; halaman HR tetap lengkap (bulk decide, grafik, kebijakan,
  rekap unit, export).
* Temuan terpisah yang **belum diubah**: notifikasi rekrutmen ke
  *hiring manager* non-HR masih menautkan `/recruitment/candidates/{id}` yang
  khusus HR (akan 403 bila hiring manager berperan FIN/Karyawan). Perlu
  keputusan apakah halaman pelamar dibuka mode baca untuk hiring manager.

---

## 2.29 Perbaikan 21.4 — ID Karyawan Otomatis Tidak Mengikuti Format Organisasi

### Gejala

Menambah karyawan dari `/employees/create` selalu gagal dengan pesan
**“ID karyawan … sudah digunakan”**, padahal HR baru pertama kali membuka
formulir. ID yang tampil di formulir juga tidak sama dengan format yang
disetel di *Organisasi → Format ID* (mis. muncul `ARG-HQ-0001` sementara
format aktif `ARG-{BU}-{SEQ:4}` untuk unit Jakarta).

### Penyebab

1. **Preview dihitung sebelum unit dipilih.** `EmployeeController::create()`
   hanya membaca `?unit=` dan memanggil `EmployeeCode::preview(null)`;
   `render()` lalu memakai nilai cadangan `HQ` untuk `{BU}`. Saat formulir
   disimpan dengan unit sebenarnya (mis. `JKT`), kode yang terkirim tidak
   pernah cocok dengan format maupun nomor urut yang berlaku.
2. **Preview dan penerbitan memakai sumber nomor berbeda.**
   `preview()` memakai `existingMax()` (nomor terbesar pada kode lama),
   sedangkan `next()` memakai `id_sequences` yang **dikosongkan** setiap kali
   format disimpan (`saveIdFormat()`). Counter kembali ke 1 sementara data
   lama sudah memakai 1100-an → kode baru bertabrakan dengan kode lama.
3. **Formulir mengirim ID "jadi".** Kolom `employee_code` sudah terisi nilai
   preview, sehingga `store()` menganggapnya ID ketikan HR: alih-alih
   menerbitkan nomor baru, ia hanya memeriksa duplikat lalu menolak.
4. **Tidak ada reaksi saat unit/departemen diganti.** Memilih unit lain di
   formulir tidak memperbarui ID yang tampil.
5. **Pembacaan nomor urut terlalu longgar.** `existingMax()` mengambil digit
   terakhir kode, sehingga format seperti `{YEAR}-{BU}-{SEQ:3}-{MONTH}`
   terbaca salah.
6. **`id_sequences.scope_key` tidak unik**, jadi dua permintaan bersamaan
   dapat membuat baris counter ganda.

### Perbaikan

* **Satu sumber nomor untuk preview dan penerbitan.**
  `EmployeeCode::preview()` kini memakai `max(counter, existingMax()) + 1`,
  sama seperti `next()`; `existingMax()` menjadi *lantai* di `next()` sehingga
  counter yang tertinggal (reset format, impor data) tidak pernah menerbitkan
  nomor yang sudah terpakai.
* **Preview benar sejak awal.** `create()` memakai unit aktif pertama bila
  `?unit=` tidak ada, dan meneruskan `?department=`; fallback `HQ` tidak lagi
  muncul di formulir. Halaman *Organisasi → Format ID* memakai fungsi yang
  sama sehingga contohnya identik.
* **Formulir hidup.** Rute baru `GET /employees/next-code?unit=&department=`
  (peran HR, tanpa efek samping) dipanggil JavaScript setiap kali business
  unit/departemen berubah — badge dan kolom ID ikut diperbarui.
* **ID otomatis bukan ID manual.** Formulir mengirim `code_source`
  (`auto`/`manual`); `store()` menerbitkan ulang ID lewat
  `EmployeeCode::nextUnique()` selama HR tidak mengetik sendiri. Klien lama
  yang tidak mengirim `code_source` tetap dilayani dengan membandingkan nilai
  terkirim terhadap preview terbaru.
* **Pembacaan nomor mengikuti format.** `sequenceOf()` menyusun pola regex dari
  token format aktif (`{SEQ}` ditangkap; `{YEAR}`, `{YY}`, `{MONTH}`,
  `{COMPANY}`, `{BU}`, `{DEPT}` dicocokkan sesuai bentuknya) dan hanya jatuh
  ke digit terakhir untuk kode warisan yang tidak mengikuti format.
* **Unik & aman balapan.** `id_sequences.scope_key` diberi indeks unik
  (`uq_id_sequences_scope`), `next()` menangani tabrakan insert dengan
  membaca ulang baris counter, dan konversi pelamar menjadi karyawan
  (`RecruitmentController`) memakai `nextUnique()`.

### Hasil pengujian

| Skenario | Sebelum | Sesudah |
|---|---|---|
| Buka formulir tanpa `?unit=` | `ARG-HQ-0001` | `ARG-JKT-1105` (unit aktif pertama, format aktif) |
| Simpan dengan unit BDG, kolom masih berisi ID JKT (JS mati) | ID JKT tersimpan / “sudah digunakan” | `ARG-BDG-0528` — ID diterbitkan ulang sesuai unit |
| Simpan dua karyawan berturut-turut dengan ID awal yang sama | karyawan kedua ditolak | `ARG-BDG-0528` lalu `ARG-BDG-0529` |
| HR mengetik ID sendiri (`code_source=manual`) | tersimpan | tetap `CUSTOM-001`, duplikat tetap ditolak |
| Format diubah ke `{COMPANY}/{YY}{MONTH}/{BU}-{DEPT}-{SEQ:3}` | preview ≠ hasil simpan | `ARG/2611/JKT-HRGA-1105` pada preview, simpan, dan halaman Organisasi |
| Ganti unit/departemen di formulir | ID tidak berubah | badge & kolom ID diperbarui via `/employees/next-code` |

### Catatan teknis

* Berkas berubah: `app/Core/EmployeeCode.php`,
  `app/Controllers/EmployeeController.php`,
  `app/Controllers/RecruitmentController.php`,
  `app/Views/employees/form.php`, `public/index.php`,
  `database/schema.sql`, `app/Core/Schema.php` (`Schema::VERSION` **23**),
  `app/bootstrap.php` (versi **2.17.4**).
* Migrasi hanya menambah indeks unik `uq_id_sequences_scope`; data karyawan
  tidak diubah. Nomor urut tetap lompat (tidak didaur ulang) bila ada kode
  lama di unit yang sama — ini disengaja agar ID yang pernah dipakai tidak
  terbit kembali.
* Tidak ada perubahan kontrak REST API.

---

## 2.30 Perbaikan 21.5 — Menu & Hak Akses Peran FIN

### Gejala

Pengguna berperan **FIN** (Finance) hanya melihat segelintir menu: *Dashboard*,
*Perubahan Jadwal*, *Payroll*, *Klaim*, *Laporan*, *PPh 21*, *BPJS*, *Penilaian
Tim*, *Penilaian Saya*, *Pelatihan Saya*, *Pengunduran Diri Saya*, *Pengumuman*,
dan *Notifikasi*. Menu untuk **mengajukan lembur/cuti sendiri**, **melihat
presensi, jadwal, slip gaji, dokumen, bukti potong**, serta **antrean persetujuan
payroll** tidak muncul — padahal rute `/me/*` terbuka untuk semua peran login dan
`POST /payroll/{id}/approve|pay` memang khusus FIN.

### Penyebab

1. Seluruh item `me.*` (Profil Saya, Presensi Saya, Jadwal Saya, Lembur Saya,
   Cuti Saya, Klaim Saya, Slip Gaji, Dokumen Saya, Riwayat Jabatan Saya, Bukti
   Potong Pajak) dideklarasikan `roles => ['KARYAWAN']` di `app/Core/Nav.php`,
   sehingga FIN (dan HR) tidak pernah melihatnya walaupun route-nya tidak
   membatasi peran.
2. **Tidak ada menu persetujuan payroll.** Halaman `/payroll` menampilkan semua
   periode; tombol *Setujui*/*Bayar* hanya muncul setelah periode dibuka, dan
   tidak ada tautan langsung ke antrean `SENT_TO_FINANCE` (yang justru tugas
   utama Finance).
3. Grup portal hanya diberi label “Persetujuan Tim” untuk peran non-karyawan,
   sehingga tidak ada tempat untuk layanan mandiri bila ditambahkan.
4. Badge antrean payroll belum ada, dan item menu tidak mendukung filter query
   (mis. `?status=SENT_TO_FINANCE`).

### Perbaikan

* **Layanan mandiri untuk semua peran.** Sepuluh item `me.*` kini memakai
  `roles => ['HR', 'FIN', 'KARYAWAN']` — sesuai dengan route `/me/*` yang memang
  terbuka untuk semua pengguna yang login (dan sudah ditautkan dari menu akun di
  topbar). Karyawan biasa tidak berubah sama sekali.
* **Grup dipisah untuk non-karyawan.** Grup portal dipecah menjadi
  **Layanan Mandiri** (halaman pribadi) dan **Persetujuan Tim** (cuti, lembur,
  perubahan jadwal) agar jelas mana tugas pribadi dan mana antrean persetujuan.
  Karyawan tetap memakai satu grup “Portal Karyawan”.
* **Menu Persetujuan Payroll (FIN).** Item baru menuju
  `/payroll?status=SENT_TO_FINANCE` dengan badge jumlah periode yang menunggu
  persetujuan. `Nav` sekarang mendukung atribut `query` pada item: URL diberi
  query string dan status *active* hanya menyala bila query-nya cocok — jadi
  menu *Payroll* dan *Persetujuan Payroll* tidak menyala bersamaan.
* **Badge antrean Finance.** `DashboardModel::badges()` menambah kunci `payroll`,
  dan `Controller::notificationContext()` menghitung antrean `SENT_TO_FINANCE`
  untuk peran FIN di setiap halaman (satu query ringan), sehingga badge tampil
  konsisten termasuk di halaman Payroll.
* **Badge antrean mengikuti peran.** Badge cuti/lembur/perubahan jadwal kini
  dihitung sesuai cakupan halaman yang dibuka:
  * **HR** → seluruh perusahaan (tidak berubah);
  * **FIN & karyawan yang menjadi atasan** → hanya bawahan langsung, dengan
    status *OPEN* yang sama seperti daftar di halaman persetujuan (sebelumnya
    FIN melihat angka perusahaan — mis. badge 4 padahal timnya hanya 1);
  * **karyawan tanpa bawahan** → jumlah pengajuan sendiri (tidak berubah).
  Item *Persetujuan Cuti Tim* dan *Persetujuan Lembur Tim* kini memakai badge
  tersebut.
* **Pengaturan menu ikut mengenali item baru** (`payroll.approvals`) sehingga HR
  dapat menyembunyikannya dari *Pengaturan → Menu Navigasi* bila tidak dipakai.

### Hasil pengujian (akun `finance@asiaraya.co.id`)

| Menu | Sebelum | Sesudah |
|---|---|---|
| Profil / Presensi / Jadwal Saya | tidak ada | ✅ `/me/profile`, `/me/attendance`, `/me/schedule` |
| **Pengajuan lembur** | tidak ada | ✅ `/me/overtime` (Lembur Saya) |
| **Pengajuan cuti** | tidak ada | ✅ `/me/leave` (Cuti Saya) |
| Klaim Saya / Slip Gaji / Dokumen / Riwayat / Bukti Potong | tidak ada | ✅ lima menu di *Layanan Mandiri* |
| **Persetujuan Payroll** | tidak ada | ✅ `/payroll?status=SENT_TO_FINANCE` + badge antrean |
| Persetujuan Cuti & Lembur Tim | ada (grup “Persetujuan Tim”) | tetap ada, grup dipisah |
| Menu peran KARYAWAN | 12 item, grup “Portal Karyawan” | tidak berubah |
| Menu peran HR | tanpa layanan mandiri | + grup *Layanan Mandiri* (10 item) |
| Badge *Persetujuan Cuti/Lembur Tim* (FIN) | 4 = antrean seluruh perusahaan | 1 = bawahan langsung (sama dengan daftar di halaman) |

Seluruh halaman `me.*`, `/payroll`, `/claims`, `/reports`, `/tax`, `/bpjs`,
`/performance/team`, `/schedules/requests`, `/overtime`, dan `/leave` diuji
dengan akun FIN dan mengembalikan **200**.

### Catatan teknis

* Berkas berubah: `app/Core/Nav.php`, `app/Core/Controller.php`,
  `app/Models/DashboardModel.php`, `app/bootstrap.php` (versi **2.17.5**).
* Tidak ada perubahan skema (`Schema::VERSION` tetap **23**) maupun kontrak REST
  API; hak akses data tetap dijaga RBAC di router & controller — perbaikan ini
  hanya menyelaraskan navigasi dengan hak yang sudah ada.

---

## 3. Struktur proyek

```
app/
  bootstrap.php          # autoloader, config, session, DB, settings, auth
  config/config.php      # default + override env.php + environment variables
  config/menu.php        # enable/disable item & grup menu samping (nav)
  Core/                  # Database, Router, Auth, View, Session, Settings,
                         # Validator, Schema, Audit, Nav, GoogleAuth, Mailer,
                         # Scheduler, helpers
  Controllers/           # Auth, Dashboard, Approval, Org, Employee, Media, Shift, Schedule, Attendance, Overtime, Leave, Component, Settings, Payroll, Expense, Announcement, Notification, Performance, Training, Recruitment, Offboarding, System, Report, Log, Mail, Scheduler, Document, Career, Tax, Bpjs, Placeholder
  Models/                # Dashboard, Org, Employee, Schedule, Attendance, Overtime, Leave, Salary, Payroll, Expense, Announcement, Notification, Performance, Training, Recruitment, Offboarding, System, Report, Mail, Scheduler, Document, Career, Tax, Bpjs (query/aggregation layer)
  Views/                 # layouts, partials, auth, dashboard, errors, mail/ (template email)
database/
  schema.sql             # skema kanonik MySQL (portabel; dipakai SQLite preview)
  seed.php               # data contoh PT Asia Raya Group (orkestrator)
  import_employees.php   # dry-run/import roster XLSX, terpisah dari data demo
  seed_documents.php     # 135 dokumen kepegawaian + PDF contoh, 24 riwayat jabatan
  seed_payroll.php       # 36 periode payroll (Feb–Okt 2026) + 75 bukti potong 1721-A1
  seed_api.php           # token demo REST API (khusus instalasi demo)
  demo-data.sql          # dump INSERT data demo untuk MySQL/MariaDB
  demo-preview.sqlite    # salinan SQLite siap pakai untuk pratinjau
public/
  index.php              # front controller (semua route terdaftar di sini)
  cron.php               # entry penjadwal untuk crontab server (CLI/HTTP bertoken)
  install.php            # wizard instalasi
  assets/{css,js,img}    # design system, progressive enhancement, aset visual
  sw.js                  # service worker (offline shell aset + logo perusahaan)
                           # PWA manifest disajikan dinamis di /manifest.webmanifest
vendor/                  # dompdf 3.1.6 + font/svg/html5 libs & phpqrcode (manual, tanpa Composer)
docs/
  openapi.yaml           # spesifikasi REST API /api/v1 (OpenAPI 3.1)
  android-app-prompt.md  # brief siap pakai untuk membangun aplikasi Android (Kotlin)
  android-google-login.md # panduan Credential Manager → login Google API
  workflow/              # dokumentasi fungsi, workflow, dan role per modul (01–22)
tools/preview/           # runtime pratinjau sandbox (bukan untuk produksi)
storage/                 # logs, cache, uploads, database preview
```

---

## 4. Matriks hak akses

| Modul | HR Administrator | Administrator | FIN | Karyawan |
|-------|------------------|---------------|-----|----------|
| Data karyawan (CRUD, kontrak, foto, resign, ID otomatis mengikuti format unit/departemen) | ✅ | ✅ | – | baca (diri sendiri) |
| Unit organisasi (unit/departemen/posisi), format ID, pengaturan perusahaan | ✅ | ✅ | – | – |
| Shift & jadwal (master shift, matriks penjadwalan) | ✅ | ✅ | – | lihat jadwal sendiri |
| Approval perubahan jadwal | ✅ | ✅ | – | pengajuan sendiri (status di Jadwal Saya) + persetujuan atasan langsung |
| Presensi (live monitoring, harian, rekap, pengaturan termasuk denda progresif) | ✅ | ✅ | – | presensi diri (PWA) |
| Lembur (approval, setting, terjadwal) | ✅ semua | ✅ semua | – | pengajuan & status sendiri; persetujuan tim bila jadi atasan langsung |
| Cuti (approval, jenis & jatah) | ✅ semua | ✅ semua | – | pengajuan & status sendiri; persetujuan tim bila jadi atasan langsung |
| Komponen gaji & pengaturan payroll/BPJS | ✅ | ✅ | – | – |
| Payroll & slip gaji | ✅ proses & kirim | ✅ proses & kirim | ✅ setujui periode (*Persetujuan Payroll*), bayar (PAID), cetak | slip sendiri |
| Klaim & reimbursement | ✅ semua + kategori | ✅ semua + kategori | ✅ setujui & bayar | ajukan & pantau sendiri |
| Pengumuman | ✅ tulis, terbitkan, arsipkan, target berlapis (unit/departemen/jabatan/peran/karyawan) | ✅ tulis, terbitkan, arsipkan, target berlapis (unit/departemen/jabatan/peran/karyawan) | baca (sesuai audiens) | baca (sesuai audiens) |
| Notifikasi in-app | ✅ inbox + lonceng | ✅ inbox + lonceng | ✅ inbox + lonceng | ✅ inbox + lonceng |
| Layanan mandiri (profil, presensi, jadwal, lembur, cuti, klaim, slip, dokumen, riwayat jabatan, bukti potong) | ✅ grup *Layanan Mandiri* | ✅ grup *Layanan Mandiri* | ✅ grup *Layanan Mandiri* | ✅ grup *Portal Karyawan* |
| Penilaian kinerja | ✅ periode, indikator, kalibrasi & final | ✅ periode, indikator, kalibrasi & final | – | self assessment, lihat hasil sendiri |
| Pelatihan & sertifikasi | ✅ katalog, sesi, nominasi, presensi, sertifikat | ✅ katalog, sesi, nominasi, presensi, sertifikat | – | daftar pelatihan, riwayat & sertifikat sendiri |
| Rekrutmen & onboarding | ✅ lowongan, pipeline, pelamar, konversi karyawan | ✅ lowongan, pipeline, pelamar, konversi karyawan | – | – |
| Offboarding & exit | ✅ pengajuan, persetujuan, checklist serah terima, exit interview | ✅ pengajuan, persetujuan, checklist serah terima, exit interview | lihat proses + selesaikan item keuangan | ajukan pengunduran diri, umpan balik, setujui tim |
| Register aset & BAST | ✅ register aset, status pengembalian, terbitkan BAST | ✅ register aset, status pengembalian, terbitkan BAST | baca BAST | unduh BAST sendiri |
| Reset sistem | ✅ bersihkan data uji (akun admin dipertahankan) | ✅ bersihkan data uji (akun admin dipertahankan) | – | – |
| Pengaturan Menu Navigasi | ✅ atur visibilitas | – (khusus HR Administrator) | – | – |
| Laporan | ✅ | ✅ | ✅ | – |
| Log aktivitas | ✅ | ✅ | – | – |
| Email & penjadwal (SMTP, antrean email, cron job) | ✅ | ✅ | – | – |
| Dokumen karyawan (arsip KTP/NPWP/ijazah/kontrak/sertifikat, verifikasi, unduh) | ✅ semua dokumen | ✅ semua dokumen | – | unggah & unduh dokumen sendiri (non-rahasia) |
| Riwayat jabatan & mutasi | ✅ catat, ubah data karyawan otomatis | ✅ catat, ubah data karyawan otomatis | – | lihat linimasa sendiri |
| PPh 21 & bukti potong 1721-A1 | ✅ rekap, terbitkan/tarik, cetak, export e-SPT | ✅ rekap, terbitkan/tarik, cetak, export e-SPT | ✅ rekap, cetak, export | unduh bukti potong sendiri |
| Rekap BPJS (Kesehatan & Ketenagakerjaan) | ✅ semua program, cetak PDF/CSV | ✅ semua program, cetak PDF/CSV | ✅ semua program, cetak PDF/CSV | – |
| REST API `/api/v1` (aplikasi Android) | ✅ semua endpoint + persetujuan akhir | ✅ semua endpoint + persetujuan akhir | ✅ slip/klaim/BPJS + persetujuan klaim | ✅ data & pengajuan sendiri + persetujuan tim (hanya bila punya bawahan) |

Alur approval berjenjang: **Direct Manager → HR Administrator/Administrator**. Kotak persetujuan tim
(cuti, lembur, perubahan jadwal) hanya dibuka untuk atasan yang benar-benar
punya bawahan aktif; karyawan lain hanya melihat pengajuannya sendiri. Finance
hanya menerima data payroll final, menandai pembayaran, dan mencetak laporan. Slip gaji ditandatangani
oleh HR dan FIN (nama + timestamp) serta disematkan QR validasi.

**Tidak ada self-approval, tidak ada pengajuan menggantung.** Siapa pun —
termasuk HR Administrator, Administrator, dan Finance — tidak dapat memutus
pengajuannya sendiri. Karena HR Administrator/Administrator adalah approver final,
pengajuan milik keduanya mengikuti aturan khusus:

| Kondisi | Hasil |
|---------|-------|
| HR Administrator/Administrator punya atasan langsung | Atasan menyetujui = **final** (`APPROVED`, `hr_id` kosong, audit `final_by: MANAGER`); saldo cuti, shift, dan kompensasi lembur langsung dihitung |
| Tanpa atasan langsung, ada approver final lain | Approver final lain memutus dari `PENDING` |
| Tanpa atasan langsung & tanpa approver final lain | Pengajuan **ditolak saat dibuat** dengan pesan agar atasan langsung ditetapkan |
| Sudah telanjur `MANAGER_APPROVED` (data lama) | Diselesaikan otomatis oleh migrasi skema **24**: status `APPROVED` + efek sampingnya, sehingga lembur ikut payroll dan saldo cuti terpotong |

Aturan yang sama berlaku untuk klaim (approver final HR Administrator,
Administrator **atau** Finance) dan offboarding (atasan langsung membuka
`IN_PROGRESS` bila pemohon merupakan approver final). Pengajuan rekan HR
Administrator/Administrator yang masih `PENDING` tidak boleh dilompati approver
final lain, dan tombol keputusan di UI hanya tampil bila pengguna benar-benar
berhak. Rincian: [`docs/workflow/README.md`](docs/workflow/README.md) bagian
*Bila yang mengajukan adalah HR Administrator atau Administrator*.

---

## 4.1 Dokumentasi modul & workflow

Rincian **fungsi, langkah workflow, dan role pengguna** untuk setiap modul
tersedia di [`docs/workflow/`](docs/workflow/README.md) — 22 berkas:

| Kelompok | Berkas |
|----------|--------|
| Dasar & kepegawaian | 01 autentikasi & akun · 02 organisasi & format ID · 03 kepegawaian · 04 shift & jadwal |
| Operasional harian | 05 presensi · 06 lembur · 07 cuti |
| Penggajian | 08 komponen gaji · 09 payroll · 10 klaim & reimbursement |
| Komunikasi | 11 pengumuman & notifikasi |
| Pengembangan SDM | 12 penilaian kinerja · 13 pelatihan & sertifikasi · 14 rekrutmen & onboarding · 15 offboarding & aset · 16 dokumen & riwayat jabatan |
| Pelaporan & sistem | 17 pajak & BPJS · 18 laporan & log aktivitas · 19 REST API Android · 20 menu navigasi & RBAC · 21 antrean email · 22 penjadwal & cron |

Setiap berkas memakai struktur sama: *Fungsi → Role → Workflow → Status →
Rute & berkas kode → Catatan*, sehingga bisa dipakai untuk operasional, UAT,
maupun onboarding tim HR/Finance.

---

## 5. Pratinjau di sandbox (tanpa PHP/MySQL terpasang)

Sandbox Arena tidak menyediakan binary PHP maupun server MySQL, sehingga repo
menyertakan jembatan pratinjau berbasis **php-wasm (PHP 8.4)** + **SQLite**.
Kode aplikasi tetap ditulis untuk MySQL; SQL dijaga pada subset portabel.

```bash
cd tools/preview
npm install        # sekali saja
PORT=8080 node server.mjs
```

Server akan otomatis membuat `app/config/env.php` (profil SQLite + demo) bila
belum ada, memasang skema, dan mengisi data contoh. Folder ini **tidak**
diperlukan pada server produksi dan aman untuk dihapus.

---

## 6. Catatan keamanan
* Kata sandi: `password_hash()` bcrypt; CSRF token pada seluruh form POST.
* Email keluar: password SMTP disimpan di tabel `settings` (tidak pernah
  ditampilkan ulang ke form), pengiriman lewat koneksi TLS/SSL, dan seluruh upaya
  tercatat di `email_queue` + `storage/logs/mail.log` untuk audit.
* Endpoint cron HTTP wajib menyertakan token rahasia 160-bit
  (`hash_equals`), dapat di-rotasi dari UI, dan dapat dimatikan dengan
  mengosongkan token.
* Reset kata sandi: token acak 256-bit (disimpan sebagai hash), berlaku 60 menit,
  sekali pakai, dibatasi frekuensinya; ganti sandi mandiri mewajibkan sandi lama.
* Sesi: batas absolut 8 jam + idle 2 jam; "ingat perangkat" 30 hari dengan token
  yang dirotasi setiap pemakaian dan dicabut saat logout/ganti sandi.
* Login dibatasi 5 kegagalan/15 menit per identifier + IP (brute-force).
* Berkas sensitif — bukti klaim (`claims`), sertifikat pelatihan (`trainings`), CV pelamar
  (`recruitment`), dan lampiran pengumuman (`announcements`) — disimpan di `storage/uploads` (di luar
  document root) dan hanya dapat diakses pengguna yang sudah login lewat rute
  `/media/{folder}/{file}`.
* Semua query memakai prepared statement (PDO), tanpa konkatenasi input.
* Cookie sesi `HttpOnly`, `SameSite=Lax`, `Secure` otomatis pada HTTPS.
* Audit trail: login, login gagal, approval, perubahan data.
* Upload disimpan di `storage/uploads` (di luar document root) dan disajikan
  melalui rute aplikasi `/media/{folder}/{file}` yang memvalidasi sesi, ekstensi,
  dan memastikan path tetap berada di dalam folder upload. Pada produksi rute ini
  boleh dipetakan langsung oleh web server untuk performa.
* Matikan `demo_mode` dan hapus data contoh sebelum go-live.
