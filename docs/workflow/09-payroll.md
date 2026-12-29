# 09 — Payroll & Slip Gaji

> Perhitungan gaji per unit per bulan, alur persetujuan HR → Finance, pembayaran,
> dan slip gaji PDF ber-QR dengan verifikasi publik.

## 1. Fungsi

* **Periode payroll** per **business unit + bulan + tahun** (unik per kombinasi).
* **Kalkulasi otomatis** dari: presensi (hari hadir, alpha, denda), lembur
  disetujui, komponen gaji, cuti tidak berbayar, dan klaim yang sudah disetujui.
* **Alur status**: `DRAFT → CALCULATED → SENT_TO_FINANCE → FINANCE_APPROVED → PAID`.
* **Slip gaji PDF** ber-QR per karyawan + **verifikasi publik** tanpa login.
* Rekap per departemen, tren 6 bulan, ekspor CSV, cetak massal.
* Perbaikan periode: `reopen` (HR), hapus periode (HR, hanya sebelum dikirim).
* Karyawan melihat slip sendiri di `/me/payslip`.

## 2. Role yang berperan

| Role | Peran dalam modul | Hak |
|------|-------------------|-----|
| HR | Pembuat & pengirim | Buat periode, kalkulasi, kirim ke Finance, reopen, hapus, ekspor; dapat menyetujui dan menandai dibayar bila dipilih pada Pengaturan Payroll |
| FIN | Approver & pembayar | Selalu dapat menyetujui periode dan menandai lunas (PAID), cetak & ekspor |
| ADMIN | Administrator | Dapat mengambil alih finalisasi bila dipilih terpisah pada Pengaturan Payroll |
| Karyawan | Penerima | Lihat & unduh slip sendiri, verifikasi QR |

Delegasi HR/ADMIN dinonaktifkan secara bawaan dan dapat dipilih per role pada Pengaturan → Payroll. Bila HR/ADMIN menyetujui, slip tetap menampilkan penandatangan **Finance Division**; pelaksana sebenarnya tetap tercatat terpisah pada `finance_approved_by` dan audit log.

## 3. Workflow

```text
[HR] Buat periode (unit + bulan)
        │  status DRAFT
        ▼
[HR] Hitung (calculate)
        │  presensi + lembur + komponen + klaim APPROVED
        │  → payroll_items per karyawan
        │  status CALCULATED
        ▼
[HR] Kirim ke Finance (submit)
        │  status SENT_TO_FINANCE  ── muncul di menu “Persetujuan Payroll” (FIN / HR/ADMIN terpilih)
        ▼
[FIN atau HR/ADMIN terpilih] Setujui (approve)
        │  status FINANCE_APPROVED
        ▼
[FIN atau HR/ADMIN terpilih] Bayar (pay)
        │  status PAID  + payment_status slip = PAID
        ▼
   slip PDF ber-QR tersedia; klaim terkait ditandai PAID
```

1. **Periode baru** hanya boleh satu per unit per bulan (unique index).
2. **Kalkulasi** mengambil data pada rentang tanggal cut-off (default tanggal
   25) dan menghitung PPh/BPJS memakai pengaturan pada modul 08.
3. **Submit** mengunci periode dari perubahan; `reopen` oleh HR mengembalikan ke
   `CALCULATED` (selama belum `PAID`).
4. **Approve** oleh Finance atau role HR/ADMIN yang diberi delegasi menandai persetujuan beserta waktu; pada slip, penandatangan tetap Finance Division saat aksi dilakukan HR/ADMIN.
5. **Pay** menandai seluruh slip lunas dan klaim yang menempel menjadi `PAID`; pelaksana dicatat sebagai pembayar.
6. Setiap perubahan status dicatat di audit log dan memicu notifikasi.

### 3.1 Klaim & lembur dalam payroll

* Lembur `APPROVED` dihitung sebagai komponen pendapatan.
* Klaim `APPROVED` pada rentang periode diikutkan, lalu ditautkan ke slip
  (`expense_claims.payroll_item_id`) dan berstatus `SCHEDULED`; saat periode
  `PAID`, klaim berubah `PAID`.

### 3.2 Slip & verifikasi

```text
/payroll/items/{id}/pdf  (atau /me/payslip → PDF)
        │
        ▼
kop slip: NAMA PERUSAHAAN (badan hukum pemilik unit)
          UNIT BISNIS tempat karyawan terdaftar (kode · tipe · kota)
          alamat/telepon/email/NPWP perusahaan
        ▼
badan slip: karyawan, pembayaran, rincian komponen, take home pay,
            rekap presensi, tanda tangan HR & Finance, QR verifikasi
```

* Slip memuat rincian pendapatan/potongan, tanda tangan HR & Finance, dan QR.
* QR menuju `/verify/slip/{id}/{token}` (publik, tanpa login) untuk memastikan
  keaslian slip.
* **Kop selalu menyebut perusahaan + unit bisnis karyawan**, bukan unit periode
  payroll:
  * `PayrollModel::findItem()` mengambil unit dari `employees.business_unit_id`
    (`unit_name`, `unit_code`, `unit_city`, `unit_type`) dan menyimpan unit
    periode sebagai `period_unit_name` / `period_unit_code`;
  * perusahaan diambil dari tabel `companies` milik unit karyawan
    (`company_name`, `company_legal_name`, alamat, telepon, email, NPWP) dengan
    cadangan pengaturan `company_*` di Settings;
  * `PayrollController::slipUnit()` + `slipCompany()` merapikan data itu untuk
    `payroll/slip_pdf.php` (kop), `payroll/item.php` (kepala halaman) dan
    `payroll/verify.php` (halaman publik hasil pindai QR).
* Bila karyawan **dipindahkan unit** setelah periode berjalan, slip mencetak
  unit tempat ia terdaftar sekarang dan menambahkan keterangan kecil
  “periode payroll: <unit periode>” di baris *Unit Kerja* — tidak ada data yang
  disembunyikan maupun salah sebut.
* Kop yang sama dipakai tiga jalur: halaman detail `/payroll/items/{id}`
  (`payroll/item.php`), PDF `slip_pdf.php` (web maupun `GET
  /api/v1/payslips/{id}/pdf`), dan halaman verifikasi publik
  `/verify/slip/{id}/{token}` (`payroll/verify.php`).

## 4. Status

| Status | Arti | Aktor berikutnya |
|--------|------|------------------|
| `DRAFT` | Periode dibuat, belum dihitung | HR |
| `CALCULATED` | Sudah dihitung, masih bisa diubah | HR |
| `SENT_TO_FINANCE` | Menunggu persetujuan Finance | FIN atau HR/ADMIN yang diberi delegasi |
| `FINANCE_APPROVED` | Disetujui Finance, menunggu pembayaran | FIN atau HR/ADMIN yang diberi delegasi |
| `PAID` | Lunas | — |

## 5. Rute & berkas kode

| Rute | Controller@method | Keterangan |
|------|-------------------|------------|
| `GET /payroll` | `PayrollController@index` | Daftar periode + KPI |
| `POST /payroll` | `PayrollController@store` | Buat periode (HR) |
| `GET /payroll/{id}` | `PayrollController@show` | Detail periode & slip |
| `POST /payroll/{id}/calculate` | `PayrollController@calculate` | Kalkulasi (HR) |
| `POST /payroll/{id}/submit` | `PayrollController@submit` | Kirim ke Finance (HR) |
| `POST /payroll/{id}/approve` | `PayrollController@approve` | Setujui (FIN atau HR/ADMIN yang diberi delegasi) |
| `POST /payroll/{id}/pay` | `PayrollController@pay` | Bayar / lunas (FIN atau HR/ADMIN yang diberi delegasi) |
| `POST /payroll/{id}/reopen` | `PayrollController@reopen` | Buka kembali (HR) |
| `POST /payroll/{id}/delete` | `PayrollController@destroy` | Hapus periode (HR) |
| `GET /payroll/{id}/export` | `PayrollController@export` | Ekspor CSV |
| `GET /payroll/items/{id}/pdf` | `PayrollController@slipPdf` | Slip PDF |
| `GET /verify/slip/{id}/{token}` | `PayrollController@verify` | Verifikasi publik |
| `GET /me/payslip` | `PayrollController@mine` | Slip karyawan |

Berkas pendukung: `app/Models/PayrollModel.php`, `app/Models/SalaryModel.php`,
`app/Views/payroll/*` (kop PDF: `payroll/slip_pdf.php`), tabel `payroll_periods`,
`payroll_items`, `employees.business_unit_id`, `business_units`, `companies`.

## 6. Integrasi & catatan

* Menu **Persetujuan Payroll** (FIN dan HR/ADMIN yang diberi delegasi) menampilkan
  filter `status=SENT_TO_FINANCE` dengan badge jumlah antrean.
* Slip dan bukti potong pajak memakai kop & penandatangan dari profil perusahaan;
  untuk slip, unit bisnis di kop mengikuti unit **karyawan** (lihat §3.2).
* Data slip yang sudah `PAID` bersifat final; koreksi dilakukan lewat periode baru.
