<?php
/**
 * Konfigurasi tampilan menu samping (sidebar).
 *
 * Dipakai oleh `App\Core\Nav` untuk menyembunyikan item/grup menu tanpa
 * mengubah kode. Isi berkas ini adalah **nilai bawaan** untuk semua role;
 * HR Administrator juga dapat mengubah visibilitas tiap grup/item per role dari
 * **Pengaturan → Menu Navigasi** (`/settings?tab=menu`). Matriks aplikasi yang
 * sudah disimpan menimpa nilai bawaan; tombol reset menghapus penimpaan itu.
 *
 * Penting: menyembunyikan menu hanya mengubah navigasi. Hak akses data tetap
 * dikendalikan RBAC (role HR / ADMIN / FIN / KARYAWAN) dan pemeriksaan di controller,
 * sehingga URL yang disembunyikan tetap tidak bisa dibuka oleh peran yang
 * tidak berhak — tetapi peran yang berhak masih bisa membukanya lewat URL.
 *
 * Kunci item = nama route (mis. `payroll.index`). Beberapa item memakai kunci
 * khusus karena berbagi route yang sama untuk peran berbeda:
 *   - `leave.manage`    → "Manajemen Cuti" (HR)
 *   - `leave.approvals` → "Persetujuan Cuti Tim" (Karyawan)
 *
 * Kunci grup: main, org, hr, ops, payroll, tax, recruit, performance,
 * offboarding, comms, portal, system.
 *
 * Item pada `locked` (ditambah Dashboard dan Pengaturan HR) tidak dapat
 * dimatikan untuk role yang memang menerima item tersebut secara default; lock
 * tidak memberikan tautan atau izin baru kepada role lain.
 */
return [
    /* Contoh: sembunyikan seluruh grup rekrutmen & menu pelatihan.
     * 'hidden_groups' => ['recruit'],
     * 'hidden'        => ['performance.indicators', 'trainings.catalog'],
     */
    'hidden'        => [],
    'hidden_groups' => [],

    // Kunci yang tidak dapat dimatikan oleh role yang menerima item tersebut.
    'locked'        => ['dashboard', 'settings.index'],
];
