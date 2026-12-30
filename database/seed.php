<?php
/**
 * Demo dataset for PT Asia Raya Group.
 * Idempotent: skips when employees already exist (unless --fresh is used).
 */
declare(strict_types=1);

use App\Core\Database;
use App\Core\Settings;

return static function (): array {
    $log = [];
    $now = date('Y-m-d H:i:s');
    $today = date('Y-m-d');
    $password = password_hash('Password123!', PASSWORD_DEFAULT);
    mt_srand(20261029);

    /* ---------------- Company & org ---------------- */
    $companyId = Database::insert('companies', [
        'name'       => 'PT Asia Raya Group',
        'legal_name' => 'PT Asia Raya Group',
        'address'    => 'Menara Asia Raya, Jl. Jend. Sudirman Kav. 52-53',
        'city'       => 'Jakarta Selatan',
        'province'   => 'DKI Jakarta',
        'postal_code'=> '12190',
        'phone'      => '+62 21 5150 8000',
        'email'      => 'hr@asiaraya.co.id',
        'website'    => 'https://asiaraya.co.id',
        'npwp'       => '01.234.567.8-091.000',
        'timezone'   => 'Asia/Jakarta',
        'created_at' => $now,
        'updated_at' => $now,
    ]);

    $units = [
        ['JKT', 'Jakarta HQ (Pusat)', 'Head Office', 'Menara Asia Raya, Jakarta Selatan', 'Jakarta', -6.2241000, 106.8089000, 50, 25, 28],
        ['SBY', 'Surabaya Plant', 'Manufacturing', 'Kawasan Industri Rungkut, Surabaya', 'Surabaya', -7.3365000, 112.7509000, 80, 25, 28],
        ['MDN', 'Medan Branch', 'Branch Office', 'Jl. Gatot Subroto, Medan', 'Medan', 3.5952000, 98.6722000, 60, 25, 28],
        ['BDG', 'Bandung Branch', 'Branch Office', 'Jl. Asia Afrika, Bandung', 'Bandung', -6.9175000, 107.6191000, 60, 25, 28],
    ];
    $buIds = [];
    foreach ($units as [$code, $name, $type, $address, $city, $lat, $lng, $radius, $cutoff, $payDay]) {
        $buIds[$code] = Database::insert('business_units', [
            'company_id' => $companyId,
            'code' => $code,
            'name' => $name,
            'type' => $type,
            'address' => $address,
            'city' => $city,
            'latitude' => $lat,
            'longitude' => $lng,
            'geofence_radius' => $radius,
            'payroll_cutoff_day' => $cutoff,
            'payroll_pay_day' => $payDay,
            'is_active' => 1,
            'created_at' => $now,
            'updated_at' => $now,
        ]);
    }

    $departmentMap = [
        'JKT' => [
            ['HRGA', 'HR & General Affairs'],
            ['FIN', 'Finance & Accounting'],
            ['IT', 'Teknologi Informasi'],
            ['OPS', 'Operasional'],
            ['MKT', 'Marketing & Komunikasi'],
        ],
        'SBY' => [
            ['SCM', 'Supply Chain & Gudang'],
            ['PRD', 'Produksi'],
            ['QA', 'Quality Assurance'],
        ],
        'MDN' => [
            ['OPS', 'Operasional & Kualitas'],
            ['LOG', 'Logistik'],
        ],
        'BDG' => [
            ['COM', 'Komersial & Pemasaran'],
            ['SLS', 'Sales'],
        ],
    ];
    $deptIds = [];
    foreach ($departmentMap as $buCode => $depts) {
        foreach ($depts as [$code, $name]) {
            $deptIds[$buCode . '-' . $code] = Database::insert('departments', [
                'business_unit_id' => $buIds[$buCode],
                'code' => $code,
                'name' => $name,
                'is_active' => 1,
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }
    }

    $positionMap = [
        ['HR Super Admin', 'Manager', 18000000],
        ['Finance Analyst', 'Analyst', 9500000],
        ['Finance Manager', 'Manager', 17500000],
        ['Software Engineer', 'Engineer', 14000000],
        ['IT Dept Head', 'Head', 24000000],
        ['Supervisor Logistik', 'Supervisor', 11000000],
        ['Sales Representative', 'Staff', 7500000],
        ['Koordinator QA', 'Supervisor', 12500000],
        ['Branch Manager', 'Manager', 19000000],
        ['Staff Operasional', 'Staff', 6500000],
        ['Operator Produksi', 'Operator', 5500000],
        ['Supply Chain Officer', 'Staff', 8500000],
        ['Marketing Executive', 'Staff', 8000000],
    ];
    $positionIds = [];
    foreach ($positionMap as $i => [$name, $level, $salary]) {
        $positionIds[$name] = Database::insert('positions', [
            'department_id' => null,
            'code' => 'POS-' . str_pad((string) ($i + 1), 3, '0', STR_PAD_LEFT),
            'name' => $name,
            'level' => $level,
            'basic_salary' => $salary,
            'is_active' => 1,
            'created_at' => $now,
            'updated_at' => $now,
        ]);
    }

    /* ---------------- Shift templates ---------------- */
    $shiftIds = [];
    $shifts = [
        ['SHIFT-PAGI', 'Shift Pagi', 'NORMAL', '08:00', '17:00', 60, 15, '1,2,3,4,5', '#0d9488'],
        ['SHIFT-SIANG', 'Shift Siang', 'NORMAL', '13:00', '22:00', 60, 15, '1,2,3,4,5', '#0ea5e9'],
        ['SHIFT-MALAM', 'Shift Malam', 'NORMAL', '22:00', '07:00', 60, 15, '1,2,3,4,5,6', '#6366f1'],
        ['SHIFT-WFH', 'WFH Fleksibel', 'WFH', '08:30', '17:30', 60, 30, '1,2,3,4,5', '#a855f7'],
        ['SHIFT-PABRIK', 'Shift Pabrik A', 'NORMAL', '07:00', '15:00', 45, 10, '1,2,3,4,5,6', '#f59e0b'],
    ];
    foreach ($shifts as [$code, $name, $type, $in, $out, $break, $tolerance, $days, $color]) {
        $shiftIds[$code] = Database::insert('work_shifts', [
            'business_unit_id' => null,
            'name' => $name,
            'code' => $code,
            'operational_type' => $type,
            'check_in_time' => $in,
            'check_out_time' => $out,
            'break_minutes' => $break,
            'late_tolerance_minutes' => $tolerance,
            'work_days' => $days,
            'color' => $color,
            'is_active' => 1,
            'created_at' => $now,
            'updated_at' => $now,
        ]);
    }

    /* ---------------- Employees ---------------- */
    $people = [
        // code, name, email, role, BU, dept, position, manager(index), salary, status, contract_end, flag, gender
        ['ARG-JKT-0001', 'Siti Rahmawati', 'hr@asiaraya.co.id', 'HR', 'JKT', 'HRGA', 'HR Super Admin', null, 18000000, 'PKWTT', null, 'ACTIVE', 'P'],
        ['ARG-JKT-0002', 'Anisa Wijaya', 'finance@asiaraya.co.id', 'FIN', 'JKT', 'FIN', 'Finance Manager', null, 17500000, 'PKWTT', null, 'ACTIVE', 'P'],
        ['ARG-JKT-0100', 'Budi Santoso', 'budi.santoso@asiaraya.co.id', 'KARYAWAN', 'JKT', 'IT', 'IT Dept Head', null, 24000000, 'PKWTT', null, 'ACTIVE', 'L'],
        ['ARG-JKT-0421', 'Dimas Aditya', 'dimas.aditya@asiaraya.co.id', 'KARYAWAN', 'JKT', 'IT', 'Software Engineer', 2, 14000000, 'PKWTT', null, 'ACTIVE', 'L'],
        ['ARG-JKT-1102', 'Fajar Maulana', 'fajar.maulana@asiaraya.co.id', 'KARYAWAN', 'JKT', 'FIN', 'Finance Analyst', 1, 9500000, 'PKWT', date('Y-m-d', strtotime('+30 days')), 'ACTIVE', 'L'],
        ['ARG-SBY-0121', 'Hendra Pratama', 'hendra.pratama@asiaraya.co.id', 'KARYAWAN', 'SBY', 'SCM', 'Supervisor Logistik', null, 11000000, 'PKWTT', null, 'ACTIVE', 'L'],
        ['ARG-BDG-0319', 'Nadia Wulandari', 'nadia.wulandari@asiaraya.co.id', 'KARYAWAN', 'BDG', 'COM', 'Sales Representative', null, 7500000, 'PKWT', date('Y-m-d', strtotime('+90 days')), 'ACTIVE', 'P'],
        ['ARG-MDN-0104', 'Tri Saputra', 'tri.saputra@asiaraya.co.id', 'KARYAWAN', 'MDN', 'OPS', 'Koordinator QA', null, 12500000, 'PKWT', null, 'ACTIVE', 'L'],
        ['ARG-SBY-0202', 'Rina Kusuma', 'rina.kusuma@asiaraya.co.id', 'KARYAWAN', 'SBY', 'PRD', 'Operator Produksi', 5, 5500000, 'PKWT', date('Y-m-d', strtotime('+45 days')), 'ACTIVE', 'P'],
        ['ARG-SBY-0203', 'Agus Setiawan', 'agus.setiawan@asiaraya.co.id', 'KARYAWAN', 'SBY', 'PRD', 'Operator Produksi', 5, 5600000, 'PKWT', null, 'ACTIVE', 'L'],
        ['ARG-SBY-0204', 'Maya Sari', 'maya.sari@asiaraya.co.id', 'KARYAWAN', 'SBY', 'QA', 'Koordinator QA', 5, 9000000, 'PKWTT', null, 'ACTIVE', 'P'],
        ['ARG-SBY-0205', 'Rizky Pratama', 'rizky.pratama@asiaraya.co.id', 'KARYAWAN', 'SBY', 'QA', 'Staff Operasional', 5, 6500000, 'PKWT', date('Y-m-d', strtotime('+30 days')), 'ACTIVE', 'L'],
        ['ARG-JKT-0425', 'Sinta Dewi', 'sinta.dewi@asiaraya.co.id', 'KARYAWAN', 'JKT', 'IT', 'Software Engineer', 2, 13500000, 'PKWTT', null, 'ACTIVE', 'P'],
        ['ARG-JKT-0426', 'Yoga Pratama', 'yoga.pratama@asiaraya.co.id', 'KARYAWAN', 'JKT', 'IT', 'Software Engineer', 2, 13000000, 'PKWT', date('Y-m-d', strtotime('+180 days')), 'ACTIVE', 'L'],
        ['ARG-JKT-0430', 'Intan Permata', 'intan.permata@asiaraya.co.id', 'KARYAWAN', 'JKT', 'HRGA', 'Staff Operasional', 0, 7000000, 'PKWTT', null, 'ACTIVE', 'P'],
        ['ARG-JKT-0431', 'Dedi Kurniawan', 'dedi.kurniawan@asiaraya.co.id', 'KARYAWAN', 'JKT', 'HRGA', 'Staff Operasional', 0, 6800000, 'PKWT', null, 'ACTIVE', 'L'],
        ['ARG-JKT-1103', 'Lestari Ningsih', 'lestari.ningsih@asiaraya.co.id', 'KARYAWAN', 'JKT', 'FIN', 'Finance Analyst', 1, 9200000, 'PKWTT', null, 'ACTIVE', 'P'],
        ['ARG-JKT-1104', 'Bayu Nugroho', 'bayu.nugroho@asiaraya.co.id', 'KARYAWAN', 'JKT', 'FIN', 'Staff Operasional', 1, 7200000, 'PKWT', null, 'ACTIVE', 'L'],
        ['ARG-JKT-0501', 'Ayu Lestari', 'ayu.lestari@asiaraya.co.id', 'KARYAWAN', 'JKT', 'MKT', 'Marketing Executive', 0, 8200000, 'PKWTT', null, 'ACTIVE', 'P'],
        ['ARG-JKT-0502', 'Rangga Saputra', 'rangga.saputra@asiaraya.co.id', 'KARYAWAN', 'JKT', 'MKT', 'Marketing Executive', 0, 8000000, 'PKWT', null, 'ACTIVE', 'L'],
        ['ARG-MDN-0105', 'Sri Handayani', 'sri.handayani@asiaraya.co.id', 'KARYAWAN', 'MDN', 'LOG', 'Supply Chain Officer', 7, 8600000, 'PKWT', null, 'ACTIVE', 'P'],
        ['ARG-MDN-0106', 'Joko Susilo', 'joko.susilo@asiaraya.co.id', 'KARYAWAN', 'MDN', 'LOG', 'Staff Operasional', 7, 6300000, 'PKWT', date('Y-m-d', strtotime('+20 days')), 'ACTIVE', 'L'],
        ['ARG-MDN-0107', 'Fitri Ramadhani', 'fitri.ramadhani@asiaraya.co.id', 'KARYAWAN', 'MDN', 'OPS', 'Staff Operasional', 7, 6400000, 'PKWTT', null, 'ACTIVE', 'P'],
        ['ARG-BDG-0320', 'Iwan Setiadi', 'iwan.setiadi@asiaraya.co.id', 'KARYAWAN', 'BDG', 'SLS', 'Sales Representative', 6, 7400000, 'PKWT', null, 'ACTIVE', 'L'],
        ['ARG-BDG-0321', 'Dewi Anggraini', 'dewi.anggraini@asiaraya.co.id', 'KARYAWAN', 'BDG', 'COM', 'Marketing Executive', 6, 7900000, 'PKWTT', null, 'ACTIVE', 'P'],
        ['ARG-BDG-0322', 'Taufik Hidayat', 'taufik.hidayat@asiaraya.co.id', 'KARYAWAN', 'BDG', 'SLS', 'Sales Representative', 6, 7300000, 'PKWT', date('Y-m-d', strtotime('+60 days')), 'ACTIVE', 'L'],
        ['ARG-SBY-0206', 'Wahyu Santoso', 'wahyu.santoso@asiaraya.co.id', 'KARYAWAN', 'SBY', 'PRD', 'Operator Produksi', 5, 5700000, 'PKWT', null, 'ACTIVE', 'L'],
        ['ARG-SBY-0207', 'Nur Aisyah', 'nur.aisyah@asiaraya.co.id', 'KARYAWAN', 'SBY', 'SCM', 'Supply Chain Officer', 5, 8400000, 'PKWTT', null, 'ACTIVE', 'P'],
        // Resigned / expired examples
        ['ARG-JKT-0432', 'Gilang Ramadhan', 'gilang.ramadhan@asiaraya.co.id', 'KARYAWAN', 'JKT', 'OPS', 'Staff Operasional', 0, 6900000, 'PKWT', date('Y-m-d', strtotime('-10 days')), 'EXPIRED', 'L'],
        ['ARG-SBY-0208', 'Putri Ayuningtyas', 'putri.ayuningtyas@asiaraya.co.id', 'KARYAWAN', 'SBY', 'QA', 'Staff Operasional', 5, 6200000, 'PKWT', date('Y-m-d', strtotime('-90 days')), 'RESIGN', 'P'],
    ];

    $employeeIds = [];
    $seq = [];
    foreach ($people as $index => $p) {
        [$code, $name, $email, $role, $bu, $dept, $position, $managerIndex, $salary, $status, $contractEnd, $flag, $gender] = $p;
        $seq[$bu] = ($seq[$bu] ?? 0) + 1;
        $username = strtolower(preg_replace('/[^a-z]+/i', '.', $name));
        $contractStart = date('Y-m-d', strtotime('-' . (12 + ($index * 3)) . ' months'));
        $id = Database::insert('employees', [
            'employee_code' => $code,
            'username'      => $username,
            'full_name'     => $name,
            'nickname'      => explode(' ', $name)[0],
            'email'         => $email,
            'phone'         => '08' . mt_rand(1000000000, 9999999999),
            'address'       => 'Jl. ' . ['Melati', 'Kenanga', 'Sudirman', 'Diponegoro', 'Cendana', 'Anggrek'][mt_rand(0, 5)] . ' No. ' . mt_rand(1, 120) . ', Indonesia',
            'birth_date'    => date('Y-m-d', strtotime('-' . mt_rand(24, 45) . ' years')),
            'gender'        => $gender === 'L' ? 'Laki-laki' : 'Perempuan',
            'marital_status'=> ['Lajang', 'Menikah'][mt_rand(0, 1)],
            'religion'      => 'Islam',
            'password_hash' => $password,
            'role'          => $role,
            'direct_manager_id' => $managerIndex === null ? null : ($employeeIds[$managerIndex] ?? null),
            'business_unit_id' => $buIds[$bu],
            'department_id' => $deptIds[$bu . '-' . $dept],
            'position_id'   => $positionIds[$position],
            'basic_salary'  => $salary,
            'employment_status' => $status,
            'contract_start'=> $contractStart,
            'contract_end'  => $contractEnd,
            'join_date'     => date('Y-m-d', strtotime('-' . (14 + $index * 2) . ' months')),
            'resign_date'   => $flag === 'RESIGN' ? date('Y-m-d', strtotime('-60 days')) : null,
            'flag'          => $flag,
            'bank_name'     => ['BCA', 'Mandiri', 'BNI', 'BRI'][mt_rand(0, 3)],
            'bank_account_name' => $name,
            'bank_account_number' => (string) mt_rand(1000000000, 9999999999),
            'npwp'          => mt_rand(10, 99) . '.' . mt_rand(100, 999) . '.' . mt_rand(100, 999) . '.' . mt_rand(1, 9) . '-' . mt_rand(100, 999) . '.000',
            'bpjs_kesehatan_no' => '0001' . mt_rand(100000000, 999999999),
            'bpjs_tk_no'    => '1102' . mt_rand(10000000, 99999999),
            'tax_status'    => ['TK/0', 'K/0', 'K/1', 'K/2'][mt_rand(0, 3)],
            'created_at'    => $now,
            'updated_at'    => $now,
        ]);
        $employeeIds[$index] = $id;
        // map by code for later lookups
        $employeeIds[$code] = $id;
    }

    // Department heads
    Database::update('departments', ['head_employee_id' => $employeeIds[2]], 'id = ?', [$deptIds['JKT-IT']]);
    Database::update('departments', ['head_employee_id' => $employeeIds[1]], 'id = ?', [$deptIds['JKT-FIN']]);
    Database::update('departments', ['head_employee_id' => $employeeIds[5]], 'id = ?', [$deptIds['SBY-SCM']]);
    Database::update('departments', ['head_employee_id' => $employeeIds[0]], 'id = ?', [$deptIds['JKT-HRGA']]);

    /* ---------------- Bulk workforce (makes dashboards realistic) ---------------- */
    $firstNames = ['Agus', 'Bambang', 'Citra', 'Dewi', 'Eko', 'Fajar', 'Gita', 'Hadi', 'Indah', 'Joko',
        'Kartika', 'Lukman', 'Mega', 'Nanda', 'Oki', 'Putra', 'Ratna', 'Slamet', 'Teguh', 'Umi',
        'Vina', 'Wawan', 'Yani', 'Zainal', 'Arif', 'Bella', 'Chandra', 'Dian', 'Erwin', 'Farah',
        'Gunawan', 'Hesti', 'Iwan', 'Jihan', 'Krisna', 'Lina', 'Mira', 'Naufal', 'Oscar', 'Prita',
        'Rudi', 'Sari', 'Tio', 'Ulfa', 'Vera', 'Wulan', 'Yudi', 'Zulaikha'];
    $lastNames = ['Pratama', 'Saputra', 'Wijaya', 'Lestari', 'Nugroho', 'Handayani', 'Kusuma', 'Setiawan',
        'Anggraini', 'Hidayat', 'Ramadhani', 'Susanto', 'Permata', 'Santoso', 'Wulandari', 'Firmansyah',
        'Aisyah', 'Gunadi', 'Maulana', 'Rahmawati'];

    $deptKeys = array_keys($deptIds);
    $positionList = array_keys($positionIds);
    $bulkStart = count($people);
    $bulkCount = 88;

    for ($i = 0; $i < $bulkCount; $i++) {
        $buCode = ['JKT', 'SBY', 'MDN', 'BDG'][$i % 4];
        $deptKey = $deptKeys[($i * 3) % count($deptKeys)];
        if (!str_starts_with($deptKey, $buCode . '-')) {
            $ownDepts = array_values(array_filter($deptKeys, static fn ($k) => str_starts_with($k, $buCode . '-')));
            $deptKey = $ownDepts[$i % count($ownDepts)];
        }
        $position = $positionList[($i * 5) % count($positionList)];
        if (in_array($position, ['HR Super Admin', 'IT Dept Head', 'Finance Manager', 'Branch Manager'], true)) {
            $position = 'Staff Operasional';
        }
        $firstName = $firstNames[($i * 7) % count($firstNames)];
        $lastName = $lastNames[($i * 11) % count($lastNames)];
        $name = $firstName . ' ' . $lastName;
        $seq[$buCode] = ($seq[$buCode] ?? 0) + 1;
        $code = sprintf('ARG-%s-%04d', $buCode, 500 + $seq[$buCode]);
        $employment = $i % 5 === 0 ? 'PKWT' : 'PKWTT';
        $flag = 'ACTIVE';
        $contractEnd = null;
        if ($employment === 'PKWT') {
            $contractEnd = date('Y-m-d', strtotime('+' . (10 + ($i * 3) % 150) . ' days'));
        }
        if ($i % 29 === 0) {
            $flag = 'RESIGN';
            $contractEnd = date('Y-m-d', strtotime('-' . (30 + $i) . ' days'));
        }
        $salary = (int) round(((int) $positionMap[array_search($position, $positionList, true)][2]) * (0.9 + (($i % 7) * 0.04)));
        $email = strtolower(preg_replace('/[^a-z]+/i', '.', $name)) . ($i + 1) . '@asiaraya.co.id';

        $employeeIds[$bulkStart + $i] = Database::insert('employees', [
            'employee_code' => $code,
            'username'      => strtolower(preg_replace('/[^a-z]+/i', '.', $name)) . ($i + 1),
            'full_name'     => $name,
            'nickname'      => $firstName,
            'email'         => $email,
            'phone'         => '08' . mt_rand(1000000000, 9999999999),
            'address'       => 'Jl. ' . $lastNames[($i * 3) % count($lastNames)] . ' No. ' . mt_rand(1, 200) . ', Indonesia',
            'birth_date'    => date('Y-m-d', strtotime('-' . mt_rand(22, 48) . ' years')),
            'gender'        => $i % 2 === 0 ? 'Laki-laki' : 'Perempuan',
            'marital_status'=> $i % 3 === 0 ? 'Menikah' : 'Lajang',
            'password_hash' => $password,
            'role'          => 'KARYAWAN',
            'direct_manager_id' => $i % 4 === 0 ? $employeeIds['ARG-JKT-0001'] : $employeeIds[5],
            'business_unit_id' => $buIds[$buCode],
            'department_id' => $deptIds[$deptKey],
            'position_id'   => $positionIds[$position],
            'basic_salary'  => max(4800000, $salary),
            'employment_status' => $employment,
            'contract_start'=> date('Y-m-d', strtotime('-' . (6 + ($i % 24)) . ' months')),
            'contract_end'  => $contractEnd,
            'join_date'     => $i < 6 ? date('Y-m-0' . ($i + 1)) : date('Y-m-d', strtotime('-' . (2 + ($i % 40)) . ' months')),
            'resign_date'   => $flag === 'RESIGN' ? date('Y-m-d', strtotime('-15 days')) : null,
            'flag'          => $flag,
            'bank_name'     => ['BCA', 'Mandiri', 'BNI', 'BRI'][$i % 4],
            'bank_account_name' => $name,
            'bank_account_number' => (string) mt_rand(1000000000, 9999999999),
            'npwp'          => mt_rand(10, 99) . '.' . mt_rand(100, 999) . '.' . mt_rand(100, 999) . '.' . mt_rand(1, 9) . '-' . mt_rand(100, 999) . '.000',
            'bpjs_kesehatan_no' => '0001' . mt_rand(100000000, 999999999),
            'bpjs_tk_no'    => '1102' . mt_rand(10000000, 99999999),
            'tax_status'    => ['TK/0', 'K/0', 'K/1', 'K/2'][$i % 4],
            'created_at'    => $now,
            'updated_at'    => $now,
        ]);
    }

    /* ---------------- Schedules (30 days window) ---------------- */
    $activeEmployees = Database::all("SELECT id, business_unit_id FROM employees WHERE flag = 'ACTIVE'");
    $startSchedule = date('Y-m-d', strtotime('-14 days'));
    $endSchedule = date('Y-m-d', strtotime('+30 days'));
    foreach ($activeEmployees as $i => $emp) {
        $shiftCode = $i % 11 === 0 ? 'SHIFT-WFH' : ($i % 7 === 0 ? 'SHIFT-SIANG' : 'SHIFT-PAGI');
        Database::insert('schedules', [
            'employee_id' => (int) $emp['id'],
            'shift_id'    => $shiftIds[$shiftCode],
            'start_date'  => $startSchedule,
            'end_date'    => $endSchedule,
            'source'      => 'ASSIGNED',
            'note'        => 'Jadwal bulanan hasil generate otomatis',
            'created_by'  => $employeeIds['ARG-JKT-0001'],
            'created_at'  => $now,
            'updated_at'  => $now,
        ]);
    }

    /* ---------------- Attendance (last 25 working days + today) ---------------- */
    $shiftById = [];
    foreach (Database::all('SELECT * FROM work_shifts') as $s) {
        $shiftById[(int) $s['id']] = $s;
    }
    $scheduleByEmployee = [];
    foreach (Database::all('SELECT * FROM schedules') as $s) {
        $scheduleByEmployee[(int) $s['employee_id']] = $s;
    }

    $holidays = ['2026-08-17', '2026-12-25'];
    $days = [];
    for ($d = 1; $d <= 40 && count($days) < 26; $d++) {
        $date = date('Y-m-d', strtotime('-' . $d . ' days'));
        $dow = (int) date('N', strtotime($date));
        if ($dow >= 6 || in_array($date, $holidays, true)) {
            continue;
        }
        $days[] = $date;
    }
    $days = array_merge([$today], $days);

    foreach ($activeEmployees as $idx => $emp) {
        $empId = (int) $emp['id'];
        $schedule = $scheduleByEmployee[$empId] ?? null;
        if (!$schedule) {
            continue;
        }
        $shift = $shiftById[(int) $schedule['shift_id']] ?? null;
        if (!$shift) {
            continue;
        }
        foreach ($days as $dayIdx => $date) {
            // A few absences / leaves to make reports interesting
            $roll = mt_rand(1, 100);
            $status = 'PRESENT';
            $lateMinutes = 0;
            $checkIn = null;
            $checkOut = null;
            $operational = $shift['operational_type'];

            if ($roll <= 3) {
                $status = 'ABSENT';
            } elseif ($roll <= 6) {
                $status = 'LEAVE';
            } else {
                // Sebagian keterlambatan sengaja panjang agar tier denda
                // progresif (0–1, 1–2, 2–3, >3 jam) terlihat pada rekap.
                $arrival = mt_rand(-14, 28);
                $lateRoll = mt_rand(1, 100);
                if ($lateRoll <= 5) {
                    $arrival = mt_rand(181, 260);
                } elseif ($lateRoll <= 14) {
                    $arrival = mt_rand(121, 180);
                } elseif ($lateRoll <= 28) {
                    $arrival = mt_rand(61, 120);
                } elseif ($lateRoll <= 45) {
                    $arrival = mt_rand(29, 60);
                }
                $startTs = strtotime($date . ' ' . $shift['check_in_time']);
                $checkInTs = $startTs + ($arrival * 60);
                if ($arrival > (int) $shift['late_tolerance_minutes']) {
                    $status = 'LATE';
                    $lateMinutes = $arrival;
                }
                $checkIn = date('Y-m-d H:i:s', $checkInTs);
                if ($date === $today && $empId !== $employeeIds['ARG-JKT-0421']) {
                    // today's shift is still running for most people
                    $checkOut = null;
                } else {
                    $outTs = strtotime($date . ' ' . $shift['check_out_time']);
                    $checkOut = date('Y-m-d H:i:s', $outTs + mt_rand(-10, 55) * 60);
                }
            }

            $distance = mt_rand(8, 48);
            Database::insert('attendance', [
                'employee_id'     => $empId,
                'work_date'       => $date,
                'shift_id'        => (int) $shift['id'],
                'operational_type'=> $operational,
                'check_in_at'     => $checkIn,
                'check_in_lat'    => $schedule ? (-6.2241 + (mt_rand(-40, 40) / 100000)) : null,
                'check_in_lng'    => $schedule ? (106.8089 + (mt_rand(-40, 40) / 100000)) : null,
                'check_in_distance' => $checkIn ? $distance : null,
                'check_in_accuracy' => $checkIn ? mt_rand(5, 25) : null,
                'check_in_status' => $checkIn ? ($lateMinutes > 0 ? 'LATE' : 'ON_TIME') : null,
                'check_out_at'    => $checkOut,
                'check_out_distance' => $checkOut ? $distance + 4 : null,
                'late_minutes'    => $lateMinutes,
                'work_minutes'    => $checkIn && $checkOut ? (int) round((strtotime($checkOut) - strtotime($checkIn)) / 60) - (int) $shift['break_minutes'] : 0,
                'status'          => $status,
                'source'          => $operational === 'WFH' ? 'PWA' : 'PWA',
                'ip_address'      => '10.20.' . mt_rand(1, 30) . '.' . mt_rand(2, 240),
                'device_info'     => 'Chrome / Android',
                'created_at'      => ($checkIn ?? $date . ' 08:00:00'),
                'updated_at'      => $now,
            ]);
        }
    }
    $log[] = 'Presensi demo 26 hari kerja dibuat.';

    /* ---------------- Overtime requests ---------------- */
    $overtimeSeed = [
        [3, date('Y-m-d'), '17:30', '20:30', 3, 'Migrasi Core Banking - cut over window', 'PENDING', 2],
        [4, date('Y-m-d', strtotime('-1 day')), '18:00', '20:00', 2, 'Closing laporan keuangan bulanan', 'MANAGER_APPROVED', 1],
        [5, date('Y-m-d', strtotime('-2 days')), '16:00', '19:00', 3, 'Stock opname gudang', 'APPROVED', null],
        [8, date('Y-m-d'), '21:00', '23:00', 2, 'Perawatan mesin lini 2', 'PENDING', 5],
        [12, date('Y-m-d', strtotime('-3 days')), '17:00', '19:00', 2, 'Rilis aplikasi internal', 'APPROVED', 2],
        [22, date('Y-m-d'), '18:00', '20:00', 2, 'Audit stok cabang', 'PENDING', 7],
    ];
    foreach ($overtimeSeed as [$empIdx, $date, $start, $end, $hours, $reason, $status, $mgrIdx]) {
        Database::insert('overtime_requests', [
            'employee_id' => $employeeIds[$empIdx],
            'work_date'   => $date,
            'planned_start' => $start,
            'planned_end' => $end,
            'planned_hours' => $hours,
            'type'        => 'REQUEST',
            'reason'      => $reason,
            'status'      => $status,
            'compensation_amount' => in_array($status, ['MANAGER_APPROVED', 'HR_APPROVED', 'APPROVED'], true)
                ? round(((float) $people[$empIdx][8] / 173) * (1.5 + ($hours - 1) * 2), 2)
                : 0,
            'manager_id'  => $mgrIdx === null ? null : $employeeIds[$mgrIdx],
            'manager_approved_at' => in_array($status, ['MANAGER_APPROVED', 'HR_APPROVED', 'APPROVED'], true) ? $now : null,
            'hr_id'       => in_array($status, ['HR_APPROVED', 'APPROVED'], true) ? $employeeIds['ARG-JKT-0001'] : null,
            'hr_approved_at' => in_array($status, ['HR_APPROVED', 'APPROVED'], true) ? $now : null,
            'created_by'  => $employeeIds[$empIdx],
            'created_at'  => $now,
            'updated_at'  => $now,
        ]);
    }

    /* ---------------- Leave types & balances ---------------- */
    $leaveTypeSeed = [
        ['CT', 'Cuti Tahunan', 12, 1, 12, 3, 0, 1, 0, '#0d9488'],
        ['CS', 'Cuti Sakit', 12, 1, 12, 0, 1, 0, 0, '#0ea5e9'],
        ['CI', 'Cuti Izin Penting', 3, 1, 3, 1, 0, 0, 0, '#f59e0b'],
        ['CM', 'Cuti Melahirkan', 90, 1, 90, 30, 1, 0, 0, '#a855f7'],
        ['CTU', 'Cuti Tanpa Upah', 0, 0, 30, 3, 0, 0, 1, '#e11d48'],
    ];
    $leaveTypeIds = [];
    foreach ($leaveTypeSeed as [$code, $name, $quota, $paid, $max, $notice, $attach, $carry, $deduct, $color]) {
        $leaveTypeIds[$code] = Database::insert('leave_types', [
            'code' => $code, 'name' => $name, 'quota_days' => $quota, 'is_paid' => $paid,
            'max_per_request' => $max, 'min_notice_days' => $notice, 'requires_attachment' => $attach,
            'carry_over' => $carry, 'deduct_salary' => $deduct, 'color' => $color, 'is_active' => 1,
            'created_at' => $now, 'updated_at' => $now,
        ]);
    }

    $year = (int) date('Y');
    foreach ($activeEmployees as $emp) {
        foreach ($leaveTypeIds as $code => $typeId) {
            $quota = match ($code) {
                'CT' => 12, 'CS' => 12, 'CI' => 3, 'CM' => 90, default => 0,
            };
            Database::insert('leave_balances', [
                'employee_id' => (int) $emp['id'],
                'leave_type_id' => $typeId,
                'period_year' => $year,
                'quota' => $quota,
                'used' => mt_rand(0, 4),
                'carry' => 0,
                'updated_at' => $now,
            ]);
        }
    }

    $leaveSeed = [
        [3, 'CT', date('Y-m-d', strtotime('+5 days')), date('Y-m-d', strtotime('+7 days')), 3, 'Liburan keluarga', 'PENDING', 2],
        [4, 'CS', date('Y-m-d', strtotime('+2 days')), date('Y-m-d', strtotime('+3 days')), 2, 'Demam, surat dokter terlampir', 'MANAGER_APPROVED', 1],
        [8, 'CT', date('Y-m-d', strtotime('-10 days')), date('Y-m-d', strtotime('-9 days')), 2, 'Acara keluarga', 'APPROVED', 5],
        [21, 'CTU', date('Y-m-d', strtotime('+14 days')), date('Y-m-d', strtotime('+16 days')), 3, 'Keperluan pribadi', 'PENDING', 7],
        [6, 'CT', date('Y-m-d', strtotime('+20 days')), date('Y-m-d', strtotime('+22 days')), 3, 'Pulang kampung', 'PENDING', null],
    ];
    foreach ($leaveSeed as [$empIdx, $code, $start, $end, $days, $reason, $status, $mgrIdx]) {
        Database::insert('leave_requests', [
            'employee_id' => $employeeIds[$empIdx],
            'leave_type_id' => $leaveTypeIds[$code],
            'start_date' => $start,
            'end_date' => $end,
            'days' => $days,
            'reason' => $reason,
            'status' => $status,
            'manager_id' => $mgrIdx === null ? null : $employeeIds[$mgrIdx],
            'manager_approved_at' => in_array($status, ['MANAGER_APPROVED', 'APPROVED'], true) ? $now : null,
            'hr_id' => $status === 'APPROVED' ? $employeeIds['ARG-JKT-0001'] : null,
            'hr_approved_at' => $status === 'APPROVED' ? $now : null,
            'created_at' => $now, 'updated_at' => $now,
        ]);
    }

    /* ---------------- Shift change request ---------------- */
    Database::insert('shift_change_requests', [
        'employee_id' => $employeeIds[5],
        'current_shift_id' => $shiftIds['SHIFT-PAGI'],
        'requested_shift_id' => $shiftIds['SHIFT-MALAM'],
        'start_date' => date('Y-m-d', strtotime('+1 day')),
        'end_date' => date('Y-m-d', strtotime('+4 days')),
        'reason' => 'Tukar shift dengan rekan tim gudang (urgensi pengiriman)',
        'status' => 'MANAGER_APPROVED',
        'manager_id' => $employeeIds[0],
        'manager_approved_at' => $now,
        'created_at' => $now, 'updated_at' => $now,
    ]);

    /* ---------------- Salary components ---------------- */
    $componentSeed = [
        ['TUNJ_JABATAN', 'Tunjangan Jabatan', 'BENEFIT', 'FIXED', 1500000, 'BASIC', 1, 1, 0, 1],
        ['TUNJ_TRANSPORT', 'Tunjangan Transportasi', 'BENEFIT', 'FIXED', 750000, 'BASIC', 1, 0, 0, 2],
        ['TUNJ_MAKAN', 'Tunjangan Makan', 'BENEFIT', 'FIXED', 600000, 'BASIC', 1, 0, 0, 3],
        ['TUNJ_KINERJA', 'Tunjangan Kinerja', 'BENEFIT', 'PERCENT', 10, 'BASIC', 1, 1, 0, 4],
        ['POT_ABSEN', 'Potongan Absensi', 'DEDUCTION', 'FIXED', 0, 'BASIC', 0, 0, 0, 5],
        ['POT_KOPERASI', 'Potongan Koperasi', 'DEDUCTION', 'FIXED', 150000, 'BASIC', 0, 0, 0, 6],
    ];
    $componentIds = [];
    foreach ($componentSeed as [$code, $name, $type, $calc, $amount, $base, $taxable, $bpjs, $applyDefault, $order]) {
        $componentIds[$code] = Database::insert('salary_components', [
            'code' => $code, 'name' => $name, 'type' => $type, 'calc_type' => $calc,
            'amount' => $amount, 'percent_base' => $base, 'taxable' => $taxable,
            'bpjs_base' => $bpjs, 'apply_default' => $applyDefault, 'sort_order' => $order,
            'is_active' => 1, 'created_at' => $now, 'updated_at' => $now,
        ]);
    }
    foreach (Database::all("SELECT id FROM employees WHERE flag = 'ACTIVE'") as $emp) {
        foreach (['TUNJ_JABATAN', 'TUNJ_TRANSPORT', 'TUNJ_MAKAN', 'TUNJ_KINERJA'] as $code) {
            Database::insert('employee_components', [
                'employee_id' => (int) $emp['id'],
                'component_id' => $componentIds[$code],
                'amount_override' => null,
                'effective_date' => date('Y-m-01'),
                'is_active' => 1,
                'created_at' => $now,
            ]);
        }
    }

    /* ---------------- Settings ---------------- */
    $settings = [
        // company group
        ['company_name', 'PT Asia Raya Group', 'company'],
        ['company_legal_name', 'PT Asia Raya Group', 'company'],
        ['company_address', 'Menara Asia Raya, Jl. Jend. Sudirman Kav. 52-53, Jakarta Selatan 12190', 'company'],
        ['company_phone', '+62 21 5150 8000', 'company'],
        ['company_email', 'hr@asiaraya.co.id', 'company'],
        ['company_website', 'https://asiaraya.co.id', 'company'],
        ['company_npwp', '01.234.567.8-091.000', 'company'],
        ['company_logo', '', 'company'],
        ['timezone', 'Asia/Jakarta', 'company'],
        ['currency', 'IDR', 'company'],
        // employee id format
        ['employee_id_format', 'ARG-{BU}-{SEQ:4}', 'company'],
        ['employee_id_company_prefix', 'ARG', 'company'],
        ['employee_id_scope', 'BU', 'company'],
        // attendance
        ['attendance_work_start', '08:00', 'attendance'],
        ['attendance_work_end', '17:00', 'attendance'],
        ['attendance_late_tolerance', '15', 'attendance'],
        ['attendance_selfie_required', '1', 'attendance'],
        ['attendance_geofence_required', '1', 'attendance'],
        ['attendance_wfh_bypass_geofence', '1', 'attendance'],
        ['attendance_late_deduction_enabled', '1', 'attendance'],
        ['attendance_late_deduction_type', 'PROGRESSIVE', 'attendance'],
        ['attendance_late_deduction_value', '2500', 'attendance'],
        ['attendance_late_tier_mode', 'DAILY', 'attendance'],
        ['attendance_late_tier_1_max', '60', 'attendance'],
        ['attendance_late_tier_2_max', '120', 'attendance'],
        ['attendance_late_tier_3_max', '180', 'attendance'],
        ['attendance_late_tier_1_amount', '25000', 'attendance'],
        ['attendance_late_tier_2_amount', '50000', 'attendance'],
        ['attendance_late_tier_3_amount', '75000', 'attendance'],
        ['attendance_late_tier_4_amount', '125000', 'attendance'],
        ['attendance_absent_deduction_enabled', '1', 'attendance'],
        ['attendance_absent_deduct_salary', '0', 'attendance'],
        ['attendance_absent_leave_type_id', (string) ($leaveTypeIds['CT'] ?? ''), 'attendance'],
        ['attendance_absent_leave_days', '1', 'attendance'],
        ['attendance_photo_max_width', '720', 'attendance'],
        ['attendance_photo_quality', '70', 'attendance'],
        // overtime
        ['overtime_enabled', '1', 'overtime'],
        ['overtime_rate_mode', 'GOVERNMENT', 'overtime'],
        ['overtime_first_hour_multiplier', '1.5', 'overtime'],
        ['overtime_next_hour_multiplier', '2', 'overtime'],
        ['overtime_holiday_multiplier', '2', 'overtime'],
        ['overtime_max_hours', '4', 'overtime'],
        ['overtime_min_minutes', '30', 'overtime'],
        ['overtime_max_compensation', '3500000', 'overtime'],
        ['overtime_divisor', '173', 'overtime'],
        // payroll
        ['payroll_cutoff_day', '25', 'payroll'],
        ['payroll_pay_day', '28', 'payroll'],
        ['payroll_auto_cutoff', '1', 'payroll'],
        ['payroll_finance_finalizer_roles', '[]', 'payroll'],
        ['payroll_pph_enabled', '1', 'payroll'],
        ['payroll_pph_method', 'TER', 'payroll'],
        ['payroll_pph_rate', '5', 'payroll'],
        // bpjs
        ['bpjs_kesehatan_enabled', '1', 'bpjs'],
        ['bpjs_kes_employee_pct', '1', 'bpjs'],
        ['bpjs_kes_company_pct', '4', 'bpjs'],
        ['bpjs_kes_max_wage', '12000000', 'bpjs'],
        ['bpjs_tk_enabled', '1', 'bpjs'],
        ['bpjs_jht_employee_pct', '2', 'bpjs'],
        ['bpjs_jht_company_pct', '3.7', 'bpjs'],
        ['bpjs_jp_employee_pct', '1', 'bpjs'],
        ['bpjs_jp_company_pct', '2', 'bpjs'],
        ['bpjs_jp_max_wage', '10000000', 'bpjs'],
        ['bpjs_jkk_pct', '0.24', 'bpjs'],
        ['bpjs_jkm_pct', '0.3', 'bpjs'],
        // offboarding
        ['resign_notice_days', '30', 'general'],
        // leave
        ['leave_default_quota', '12', 'leave'],
        ['leave_allow_negative', '0', 'leave'],
        // email / SMTP (Batch 18)
        ['mail_enabled', '1', 'email'],
        ['mail_driver', 'log', 'email'],
        ['mail_host', 'smtp.asiaraya.co.id', 'email'],
        ['mail_port', '587', 'email'],
        ['mail_encryption', 'tls', 'email'],
        ['mail_username', 'hris@asiaraya.co.id', 'email'],
        ['mail_password', '', 'email'],
        ['mail_from_email', 'hris@asiaraya.co.id', 'email'],
        ['mail_from_name', 'HRIS PT Asia Raya Group', 'email'],
        ['mail_reply_to', 'hr@asiaraya.co.id', 'email'],
        ['mail_timeout', '15', 'email'],
        // penjadwal / cron (Batch 18)
        ['cron_auto', '1', 'cron'],
        ['cron_job_email_queue', '1', 'cron'],
        ['cron_job_contract', '1', 'cron'],
        ['cron_job_leave', '1', 'cron'],
        ['cron_job_announcement', '1', 'cron'],
        ['cron_contract_lead_days', '30', 'cron'],
        ['cron_leave_lead_days', '70', 'cron'],
        ['cron_email_batch', '25', 'cron'],
        ['cron_announcement_email', '0', 'cron'],
        ['cron_prune_days', '90', 'cron'],
        ['cron_secret', '', 'cron'],
        // google
        ['google_login_enabled', '1', 'company'],
        ['google_client_id', '', 'company'],
        ['google_client_secret', '', 'company'],
    ];
    foreach ($settings as [$key, $value, $group]) {
        Settings::set($key, $value, $group);
    }


    /* ---------------- Kategori & klaim biaya (Batch 11) ---------------- */
    $claimCategories = [
        ['TRANSPORT', 'Transportasi Lokal', 'Perjalanan dinas dalam kota (taksi/ojek/BBM).', 500000, 1],
        ['KESEHATAN', 'Kesehatan & Medis', 'Kunjungan dokter, obat, atau rawat jalan.', 5000000, 1],
        ['PERJALANAN', 'Perjalanan Dinas', 'Tiket, penginapan, dan uang jalan luar kota.', 7500000, 1],
        ['KONSUMSI', 'Konsumsi & Jamuan', 'Jamuan klien dan konsumsi rapat.', 1500000, 1],
        ['KOMUNIKASI', 'Komunikasi & Internet', 'Paket data dan telepon untuk pekerjaan.', 750000, 0],
        ['LAINNYA', 'Lain-lain', 'Penggantian biaya lain dengan persetujuan HR.', null, 0],
    ];
    $categoryIds = [];
    foreach ($claimCategories as [$code, $name, $description, $maxAmount, $receipt]) {
        $categoryIds[$code] = Database::insert('expense_categories', [
            'code'             => $code,
            'name'             => $name,
            'description'      => $description,
            'max_amount'       => $maxAmount,
            'requires_receipt' => $receipt,
            'is_active'        => 1,
            'created_at'       => date('Y-m-d H:i:s'),
            'updated_at'       => date('Y-m-d H:i:s'),
        ]);
    }

    $claimEmployees = Database::all(
        "SELECT e.id, e.business_unit_id, e.direct_manager_id FROM employees e
         WHERE e.flag = 'ACTIVE' AND e.role = 'KARYAWAN' ORDER BY e.id LIMIT 8"
    );
    $hrId = (int) Database::value("SELECT id FROM employees WHERE role = 'HR' AND flag = 'ACTIVE' LIMIT 1");
    $finId = (int) Database::value("SELECT id FROM employees WHERE role = 'FIN' AND flag = 'ACTIVE' LIMIT 1");
    $unitCode = (string) (Database::value('SELECT code FROM business_units ORDER BY id LIMIT 1') ?? 'HQ');
    $claimSequence = 0;
    $claims = [
        ['TRANSPORT', 6, 185000, 'Taksi ke kantor klien Sudirman', 'PENDING'],
        ['KONSUMSI', 4, 640000, 'Jamuan makan siang klien PT Sinar Jaya', 'PENDING'],
        ['TRANSPORT', 8, 275000, 'Ojek online ke lokasi survey gudang', 'MANAGER_APPROVED'],
        ['KOMUNIKASI', 5, 320000, 'Paket data bulanan untuk koordinasi lapangan', 'MANAGER_APPROVED'],
        ['KESEHATAN', 3, 850000, 'Pemeriksaan kesehatan tahunan', 'APPROVED'],
        ['PERJALANAN', 2, 2450000, 'Hotel 2 malam dinas Surabaya', 'APPROVED'],
        ['TRANSPORT', 9, 145000, 'BBM kunjungan cabang Bandung', 'PAID'],
        ['KESEHATAN', 7, 420000, 'Obat dan vitamin pasca rawat jalan', 'PAID'],
        ['KONSUMSI', 10, 300000, 'Konsumsi rapat internal divisi', 'REJECTED'],
    ];
    foreach ($claims as $index => [$code, $day, $amount, $description, $status]) {
        $employee = $claimEmployees[$index % max(1, count($claimEmployees))] ?? null;
        if (!$employee) {
            break;
        }
        $claimSequence++;
        $managerId = (int) ($employee['direct_manager_id'] ?? 0);
        $claimDate = date('Y-m-', strtotime('-1 month')) . str_pad((string) min(28, $day + 10), 2, '0', STR_PAD_LEFT);
        Database::insert('expense_claims', [
            'claim_number'        => 'KLM/' . strtoupper($unitCode) . '/' . date('Ym', strtotime($claimDate)) . '/' . str_pad((string) $claimSequence, 4, '0', STR_PAD_LEFT),
            'employee_id'         => (int) $employee['id'],
            'category_id'         => $categoryIds[$code],
            'claim_date'          => $claimDate,
            'amount'              => $amount,
            'description'         => $description,
            'receipt'             => null,
            'status'              => $status,
            'manager_id'          => in_array($status, ['MANAGER_APPROVED', 'APPROVED', 'PAID', 'REJECTED'], true) ? ($managerId ?: $hrId) : null,
            'manager_approved_at' => in_array($status, ['MANAGER_APPROVED', 'APPROVED', 'PAID', 'REJECTED'], true) ? date('Y-m-d H:i:s', strtotime($claimDate . ' +2 days')) : null,
            'approver_id'         => in_array($status, ['APPROVED', 'PAID'], true) ? ($finId ?: $hrId) : null,
            'approved_at'         => in_array($status, ['APPROVED', 'PAID'], true) ? date('Y-m-d H:i:s', strtotime($claimDate . ' +3 days')) : null,
            'paid_at'             => $status === 'PAID' ? date('Y-m-d H:i:s', strtotime($claimDate . ' +5 days')) : null,
            'paid_by'             => $status === 'PAID' ? ($finId ?: $hrId) : null,
            'created_at'          => $claimDate . ' 09:12:00',
            'updated_at'          => date('Y-m-d H:i:s'),
        ]);
    }

    $log[] = 'Data kategori & ' . $claimSequence . ' klaim biaya contoh dibuat.';

    /* ---------------- Pengumuman & notifikasi (Batch 12) ---------------- */
    $hrAuthor = (int) Database::value("SELECT id FROM employees WHERE role = 'HR' AND flag = 'ACTIVE' ORDER BY id LIMIT 1");
    $surabayaId = (int) Database::value("SELECT id FROM business_units WHERE name LIKE '%Surabaya%' ORDER BY id LIMIT 1");
    $produksiId = (int) Database::value("SELECT id FROM departments WHERE name LIKE '%Produksi%' ORDER BY id LIMIT 1");
    $k3PicId = (int) Database::value(
        "SELECT id FROM employees WHERE flag = 'ACTIVE' AND department_id = ? ORDER BY id LIMIT 1",
        [$produksiId ?: 0]
    );
    $now = time();

    $announcementSeed = [
        [
            'title'    => 'Pembaruan Jam Kerja Selama Ramadan 1447 H',
            'category' => 'KEBIJAKAN',
            'audience' => 'ALL',
            'value'    => null,
            'pinned'   => 1,
            'status'   => 'PUBLISHED',
            'days'     => -6,
            'body'     => "Sehubungan dengan bulan suci Ramadan, jam kerja kantor pusat dan cabang disesuaikan mulai pekan depan.\n\n"
                . "- Senin–Kamis: 08.00 – 16.00 WIB\n"
                . "- Jumat: 08.00 – 15.30 WIB\n"
                . "- Istirahat siang diperpanjang menjadi 60 menit\n\n"
                . "**Presensi tetap wajib** dilakukan melalui aplikasi pada saat masuk dan pulang. "
                . "Karyawan yang bekerja pada shift malam mengikuti jadwal dari atasan langsung.\n\n"
                . "Perubahan ini berlaku sampai akhir Ramadan dan akan dievaluasi oleh HR.",
        ],
        [
            'title'    => 'Jadwal Payroll & Cut-off Klaim Bulan Ini',
            'category' => 'PAYROLL',
            'audience' => 'ALL',
            'value'    => null,
            'pinned'   => 0,
            'status'   => 'PUBLISHED',
            'days'     => -3,
            'body'     => "Berikut jadwal penggajian bulan berjalan agar slip gaji dapat diterima tepat waktu.\n\n"
                . "- Cut-off presensi dan lembur: tanggal 25 pukul 23.59\n"
                . "- Cut-off pengajuan klaim reimbursement: tanggal 24 pukul 17.00\n"
                . "- Slip gaji tersedia di portal karyawan bersamaan dengan transfer\n\n"
                . "Klaim yang diajukan setelah cut-off akan masuk ke periode payroll berikutnya. "
                . "Pastikan lampiran bukti transaksi sudah diunggah lengkap.",
        ],
        [
            'title'    => 'Pelatihan K3 Wajib untuk Seluruh Karyawan Unit Produksi',
            'category' => 'EVENT',
            'audience' => 'UNIT',
            'value'    => $surabayaId ?: null,
            'targets'  => array_values(array_filter([
                ['type' => 'UNIT', 'value' => (string) $surabayaId],
                ['type' => 'DEPARTMENT', 'value' => (string) $produksiId],
                ['type' => 'EMPLOYEE', 'value' => (string) $k3PicId],
            ], static fn (array $t): bool => $t['value'] !== '' && $t['value'] !== '0')),
            'pinned'   => 0,
            'status'   => 'PUBLISHED',
            'days'     => -2,
            'body'     => "Dalam rangka memenuhi standar keselamatan kerja, seluruh karyawan unit produksi wajib mengikuti pelatihan K3.\n\n"
                . "- Hari: Sabtu, pekan depan\n"
                . "- Waktu: 08.00 – 12.00 WIB\n"
                . "- Lokasi: Aula Plant Surabaya\n\n"
                . "Kehadiran dicatat melalui presensi khusus yang dibuka panitia. Bagi yang berhalangan hadir wajib mengajukan izin ke atasan langsung.",
        ],
        [
            'title'    => 'Kebijakan Baru Reimbursement Kesehatan',
            'category' => 'KEBIJAKAN',
            'audience' => 'ROLE',
            'value'    => 'KARYAWAN',
            'pinned'   => 1,
            'status'   => 'PUBLISHED',
            'days'     => -1,
            'body'     => "Mulai bulan ini pengajuan reimbursement kesehatan menggunakan alur baru di menu **Klaim Saya**.\n\n"
                . "- Unggah foto/PDF nota asli sebagai bukti\n"
                . "- Plafon per klaim mengikuti master kategori HR\n"
                . "- Persetujuan: atasan langsung, lalu HR/Finance\n"
                . "- Pencairan otomatis melalui payroll atau transfer Finance\n\n"
                . "Klaim tanpa lampiran bukti akan ditolak oleh sistem.",
        ],
        [
            'title'    => 'Maintenance Sistem Presensi Akhir Pekan',
            'category' => 'DARURAT',
            'audience' => 'ALL',
            'value'    => null,
            'pinned'   => 0,
            'status'   => 'DRAFT',
            'days'     => -1,
            'body'     => "Aplikasi presensi akan menjalani pemeliharaan pada akhir pekan ini pukul 22.00 – 02.00 WIB.\n\n"
                . "Selama pemeliharaan, presensi manual dapat dicatat oleh atasan dan disinkronkan oleh HR pada hari kerja berikutnya.\n\n"
                . "Draf ini belum diterbitkan agar jadwal final dapat dikonfirmasi tim IT.",
        ],
    ];

    $audienceEmployees = Database::all(
        "SELECT id, role, business_unit_id, department_id, position_id
           FROM employees WHERE flag = 'ACTIVE' ORDER BY id"
    );
    $hasTargetTable = Database::tableExists('announcement_targets');
    $announcementIds = [];
    foreach ($announcementSeed as $index => $row) {
        $publishedAt = date('Y-m-d H:i:s', strtotime(($row['days'] >= 0 ? '+' : '') . $row['days'] . ' days', $now));
        $id = Database::insert('announcements', [
            'title'          => $row['title'],
            'category'       => $row['category'],
            'body'           => $row['body'],
            'audience'       => $row['audience'],
            'audience_value' => $row['value'] !== null ? (string) $row['value'] : null,
            'is_pinned'      => $row['pinned'],
            'status'         => $row['status'],
            'notify'         => 1,
            'publish_at'     => $row['status'] === 'PUBLISHED' ? $publishedAt : null,
            'expires_at'     => null,
            'attachment'     => null,
            'created_by'     => $hrAuthor,
            'updated_by'     => $hrAuthor,
            'created_at'     => $publishedAt,
            'updated_at'     => $publishedAt,
        ]);
        $announcementIds[$index] = $id;

        // Target berlapis (batch 17.1): satu pengumuman bisa menyasar beberapa
        // unit/departemen/karyawan sekaligus.
        $rowTargets = $row['targets'] ?? [[
            'type'  => $row['audience'],
            'value' => $row['value'] !== null ? (string) $row['value'] : '',
        ]];

        if ($hasTargetTable) {
            foreach ($rowTargets as $target) {
                try {
                    Database::insert('announcement_targets', [
                        'announcement_id' => $id,
                        'target_type'     => (string) $target['type'],
                        'target_value'    => $target['type'] === 'ALL' ? '' : (string) $target['value'],
                        'created_at'      => $publishedAt,
                    ]);
                } catch (\Throwable) {
                    // duplikat diabaikan
                }
            }
        }

        if ($row['status'] !== 'PUBLISHED') {
            continue;
        }

        // Hanya karyawan dalam audiens yang tercatat membaca.
        $targets = $audienceEmployees;
        if (!in_array('ALL', array_column($rowTargets, 'type'), true)) {
            $targets = array_values(array_filter(
                $audienceEmployees,
                static function (array $employee) use ($rowTargets): bool {
                    foreach ($rowTargets as $target) {
                        $value = (string) $target['value'];
                        $match = match ($target['type']) {
                            'UNIT'       => (string) $employee['business_unit_id'] === $value,
                            'DEPARTMENT' => (string) $employee['department_id'] === $value,
                            'POSITION'   => (string) $employee['position_id'] === $value,
                            'ROLE'       => (string) $employee['role'] === $value,
                            'EMPLOYEE'   => (string) $employee['id'] === $value,
                            default      => false,
                        };
                        if ($match) {
                            return true;
                        }
                    }
                    return false;
                }
            ));
        }

        // Rasio keterbacaan berbeda-beda agar statistik terasa nyata.
        $ratio = [1 => 0.82, 2 => 0.55, 3 => 0.4, 4 => 0.7][$index + 1] ?? 0.5;
        $limit = (int) floor(count($targets) * $ratio);
        foreach (array_values($targets) as $offset => $employee) {
            if ($offset >= $limit) {
                continue;
            }
            Database::insert('announcement_reads', [
                'announcement_id' => $id,
                'employee_id'     => (int) $employee['id'],
                'read_at'         => date('Y-m-d H:i:s', strtotime($publishedAt . ' +' . (2 + ($offset % 20)) . ' hours')),
            ]);
        }
    }

    // Notifikasi lonceng contoh untuk beberapa karyawan.
    $notifSeed = [
        ['success', 'Pengajuan cuti disetujui', 'Cuti tahunan Anda telah disetujui atasan langsung.', '/me/leave'],
        ['warning', 'Presensi terlambat tercatat', 'Anda tercatat masuk pukul 08.42 — batas toleransi 08.30.', '/me/attendance'],
        ['announcement', 'Pengumuman: Pembaruan Jam Kerja Selama Ramadan 1447 H', 'Jam kerja kantor pusat dan cabang disesuaikan mulai pekan depan.', '/announcements/' . ($announcementIds[0] ?? 1)],
        ['payroll', 'Slip gaji tersedia', 'Slip gaji bulan ini sudah dapat diunduh di portal karyawan.', '/me/payslip'],
        ['approval', 'Pengajuan lembur menunggu persetujuan Anda', 'Terdapat pengajuan lembur tim yang menunggu keputusan.', '/overtime'],
    ];
    foreach ($audienceEmployees as $offset => $employee) {
        if ($offset % 3 !== 0) {
            continue;
        }
        foreach ($notifSeed as $i => $n) {
            Database::insert('notifications', [
                'employee_id' => (int) $employee['id'],
                'title'       => $n[1],
                'message'     => $n[2],
                'link'        => $n[3],
                'type'        => $n[0],
                'read_at'     => $i < 2 ? date('Y-m-d H:i:s', strtotime('-' . (1 + $i) . ' days')) : null,
                'created_at'  => date('Y-m-d H:i:s', strtotime('-' . (1 + $i) . ' days')),
            ]);
        }
    }

    $log[] = 'Pengumuman contoh (' . count($announcementIds) . '), pelacakan baca, dan notifikasi lonceng dibuat.';

    /* ---------------- Penilaian kinerja (Batch 13) ---------------- */
    $indicatorSeed = [
        ['HASIL-01', 'Kualitas Hasil Kerja', 'Ketepatan mutu keluaran dibanding standar kerja.', 'HASIL', 20, 10],
        ['HASIL-02', 'Penyelesaian Target', 'Capaian target dan tenggat yang disepakati.', 'HASIL', 15, 20],
        ['KOMP-01', 'Pengetahuan Teknis', 'Penguasaan keahlian inti pada posisi saat ini.', 'KOMPETENSI', 15, 30],
        ['KOMP-02', 'Pemecahan Masalah', 'Kemampuan menganalisis dan menyelesaikan kendala kerja.', 'KOMPETENSI', 10, 40],
        ['PERILAKU-01', 'Kerja Sama Tim', 'Kontribusi dan komunikasi di dalam tim maupun lintas unit.', 'PERILAKU', 15, 50],
        ['PERILAKU-02', 'Inisiatif & Perbaikan', 'Prakarsa memperbaiki proses dan cara kerja.', 'PERILAKU', 10, 60],
        ['PERILAKU-03', 'Kedisiplinan', 'Kepatuhan presensi, aturan, dan tenggat administrasi.', 'PERILAKU', 10, 70],
        ['PERILAKU-04', 'Komunikasi', 'Kejelasan penyampaian informasi tertulis dan lisan.', 'PERILAKU', 5, 80],
    ];
    $indicatorRows = [];
    foreach ($indicatorSeed as [$code, $name, $description, $category, $weight, $sort]) {
        $indicatorRows[] = [
            'id'          => Database::insert('review_indicators', [
                'code'        => $code,
                'name'        => $name,
                'description' => $description,
                'category'    => $category,
                'weight'      => $weight,
                'is_active'   => 1,
                'sort_order'  => $sort,
                'created_at'  => date('Y-m-d H:i:s'),
                'updated_at'  => date('Y-m-d H:i:s'),
            ]),
            'weight' => $weight,
        ];
    }

    mt_srand(1313);
    $hrReviewer = (int) Database::value("SELECT id FROM employees WHERE role = 'HR' AND flag = 'ACTIVE' ORDER BY id LIMIT 1");
    $reviewEmployees = Database::all(
        "SELECT id, full_name, direct_manager_id, business_unit_id, department_id, position_id
           FROM employees WHERE flag = 'ACTIVE' ORDER BY id"
    );

    $makePeriod = static function (array $meta) use ($hrReviewer): int {
        return Database::insert('review_periods', $meta + [
            'created_by' => $hrReviewer,
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s'),
        ]);
    };

    $closedPeriod = $makePeriod([
        'name'             => 'Penilaian Kinerja Tahunan ' . (date('Y') - 1),
        'type'             => 'TAHUNAN',
        'start_date'       => (date('Y') - 1) . '-01-01',
        'end_date'         => (date('Y') - 1) . '-12-31',
        'self_due'         => (date('Y') - 1) . '-11-30',
        'manager_due'      => (date('Y') - 1) . '-12-15',
        'business_unit_id' => null,
        'self_weight'      => 30,
        'status'           => 'CLOSED',
        'note'             => 'Penilaian tahun buku ' . (date('Y') - 1) . ' (arsip).',
    ]);

    $activePeriod = $makePeriod([
        'name'             => 'Penilaian Kinerja Semester II ' . date('Y'),
        'type'             => 'SEMESTERAN',
        'start_date'       => date('Y') . '-07-01',
        'end_date'         => date('Y') . '-12-31',
        'self_due'         => date('Y-m-d', strtotime('+10 days')),
        'manager_due'      => date('Y-m-d', strtotime('+20 days')),
        'business_unit_id' => null,
        'self_weight'      => 30,
        'status'           => 'MANAGER',
        'note'             => 'Siklus penilaian semester kedua, sedang berjalan.',
    ]);

    $ratingFor = static function (float $score): string {
        return $score >= 4.5 ? 'A' : ($score >= 3.5 ? 'B' : ($score >= 2.5 ? 'C' : ($score >= 1.5 ? 'D' : 'E')));
    };

    $buildReview = static function (int $periodId, array $employee, string $stage, array $indicatorRows, callable $ratingFor) use ($hrReviewer): array {
        $hasManager = !empty($employee['direct_manager_id']);
        $now = date('Y-m-d H:i:s');

        $status = match ($stage) {
            'FINAL'        => 'FINAL',
            'MANAGER_DONE' => 'MANAGER_DONE',
            'SELF_DONE'    => 'SELF_DONE',
            default        => 'PENDING',
        };

        $reviewId = Database::insert('performance_reviews', [
            'period_id'        => $periodId,
            'employee_id'      => (int) $employee['id'],
            'manager_id'       => $hasManager ? (int) $employee['direct_manager_id'] : null,
            'business_unit_id' => $employee['business_unit_id'] !== null ? (int) $employee['business_unit_id'] : null,
            'department_id'    => $employee['department_id'] !== null ? (int) $employee['department_id'] : null,
            'position_id'      => $employee['position_id'] !== null ? (int) $employee['position_id'] : null,
            'status'           => $status,
            'self_note'        => $stage === 'PENDING' ? null : 'Pencapaian periode ini berjalan sesuai target; fokus pada percepatan koordinasi lintas unit.',
            'manager_note'     => in_array($stage, ['MANAGER_DONE', 'FINAL'], true) ? 'Kinerja solid. Pertahankan kualitas dan tingkatkan inisiatif perbaikan proses.' : null,
            'self_submitted_at'    => $stage === 'PENDING' ? null : date('Y-m-d H:i:s', strtotime('-' . mt_rand(6, 20) . ' days')),
            'manager_submitted_at' => in_array($stage, ['MANAGER_DONE', 'FINAL'], true) ? date('Y-m-d H:i:s', strtotime('-' . mt_rand(1, 5) . ' days')) : null,
            'created_at'       => $now,
            'updated_at'       => $now,
        ]);

        $selfWeighted = 0.0;
        $managerWeighted = 0.0;
        $weightSum = 0.0;

        // Nilai per karyawan berpusat pada satu kecenderungan, lalu bervariasi
        // per indikator — supaya sebaran mutu terlihat wajar.
        $selfBase = mt_rand(3, 5);
        $managerShift = [-1, 0, 0, 0, 1][mt_rand(0, 4)];
        $managerBase = max(1, min(5, $selfBase + $managerShift));

        foreach ($indicatorRows as $indicator) {
            $selfValue = max(1, min(5, $selfBase + mt_rand(-1, 1)));
            $managerValue = max(1, min(5, $managerBase + mt_rand(-1, 1)));
            $self = $stage === 'PENDING' ? null : $selfValue;
            $manager = in_array($stage, ['MANAGER_DONE', 'FINAL'], true) ? $managerValue : null;
            Database::insert('performance_scores', [
                'review_id'     => $reviewId,
                'indicator_id'  => $indicator['id'],
                'weight'        => $indicator['weight'],
                'self_score'    => $self,
                'manager_score' => $manager,
            ]);
            $weightSum += (float) $indicator['weight'];
            if ($self !== null) {
                $selfWeighted += $self * (float) $indicator['weight'];
            }
            if ($manager !== null) {
                $managerWeighted += $manager * (float) $indicator['weight'];
            }
        }

        $selfScore = $stage === 'PENDING' ? null : round($selfWeighted / max(0.01, $weightSum), 2);
        $managerScore = in_array($stage, ['MANAGER_DONE', 'FINAL'], true) ? round($managerWeighted / max(0.01, $weightSum), 2) : null;

        $final = null;
        if ($status === 'FINAL' && $selfScore !== null && $managerScore !== null) {
            $final = round(($selfScore * 30 + $managerScore * 70) / 100, 2);
        }

        Database::update('performance_reviews', [
            'self_score'    => $selfScore,
            'manager_score' => $managerScore,
            'final_score'   => $final,
            'rating'        => $final !== null ? $ratingFor($final) : null,
            'calibration_note' => $status === 'FINAL' ? 'Hasil disepakati pada rapat kalibrasi HR.' : null,
            'calibrated_by' => $status === 'FINAL' ? $hrReviewer : null,
            'calibrated_at' => $status === 'FINAL' ? date('Y-m-d H:i:s', strtotime('-3 days')) : null,
            'acknowledged_at' => $status === 'FINAL' && mt_rand(1, 100) <= 70 ? date('Y-m-d H:i:s', strtotime('-2 days')) : null,
            'updated_at'    => $now,
        ], 'id = ?', [$reviewId]);

        return ['id' => $reviewId, 'self' => $selfScore, 'manager' => $managerScore, 'final' => $final];
    };

    $closedCount = 0;
    foreach (array_slice($reviewEmployees, 0, 36) as $employee) {
        $buildReview($closedPeriod, $employee, 'FINAL', $indicatorRows, $ratingFor);
        $closedCount++;
    }

    $activeCount = 0;
    $stagePlan = ['FINAL', 'FINAL', 'MANAGER_DONE', 'SELF_DONE', 'PENDING'];
    foreach ($reviewEmployees as $index => $employee) {
        $stage = $stagePlan[$index % count($stagePlan)];
        $buildReview($activePeriod, $employee, $stage, $indicatorRows, $ratingFor);
        $activeCount++;
    }

    $log[] = 'Penilaian kinerja: ' . count($indicatorRows) . ' indikator, periode arsip (' . $closedCount . ' karyawan), dan periode berjalan (' . $activeCount . ' karyawan) dibuat.';

    /* ---------------- Pelatihan & pengembangan ---------------- */
    $programSeed = [
        ['TRN-LEAD-01', 'Leadership Fundamentals', 'KEPEMIMPINAN', 'INTERNAL', 'HRGA & People Development',
            'Dasar kepemimpinan situasional, coaching bawahan, dan pengambilan keputusan.', 16, 0, 0],
        ['TRN-K3-01', 'Keselamatan & Kesehatan Kerja', 'KEPATUHAN', 'EKSTERNAL', 'Badan Sertifikasi K3',
            'Identifikasi bahaya, penggunaan APD, dan prosedur tanggap darurat area produksi.', 8, 1500000, 1],
        ['TRN-EXCEL-01', 'Excel Lanjutan untuk Analis', 'TEKNIS', 'ONLINE', 'Asia Raya Academy',
            'Pivot table, Power Query, dan penyusunan dashboard operasional.', 12, 350000, 0],
        ['TRN-COMM-01', 'Komunikasi Efektif & Asertif', 'SOFT_SKILL', 'INTERNAL', 'HRGA',
            'Menyampaikan umpan balik, mendengar aktif, dan menangani konflik antar tim.', 6, 0, 0],
        ['TRN-ONB-01', 'Onboarding Budaya Perusahaan', 'ONBOARDING', 'INTERNAL', 'HRGA',
            'Nilai perusahaan, kode etik, tata tertib, dan pengenalan unit bisnis.', 4, 0, 1],
        ['TRN-INTG-01', 'Integritas & Anti Penyuapan', 'KEPATUHAN', 'ONLINE', 'Compliance Team',
            'Gratifikasi, benturan kepentingan, dan saluran pelaporan pelanggaran.', 3, 0, 1],
    ];
    $programIds = [];
    foreach ($programSeed as [$code, $name, $category, $type, $provider, $description, $hours, $cost, $mandatory]) {
        $programIds[$code] = Database::insert('trainings', [
            'code'                 => $code,
            'name'                 => $name,
            'category'             => $category,
            'type'                 => $type,
            'provider'             => $provider,
            'description'          => $description,
            'duration_hours'       => $hours,
            'cost_per_participant' => $cost,
            'is_mandatory'         => $mandatory,
            'is_active'            => 1,
            'created_by'           => $hrReviewer,
            'created_at'           => date('Y-m-d H:i:s'),
            'updated_at'           => date('Y-m-d H:i:s'),
        ]);
    }

    $sessionSeed = [
        'k3' => [
            'training_id' => $programIds['TRN-K3-01'], 'mode' => 'OFFLINE',
            'location' => 'Surabaya Plant — Aula Produksi', 'start' => '-24 days', 'end' => '-24 days',
            'deadline' => '-31 days', 'quota' => 30, 'status' => 'COMPLETED',
            'note' => 'Batch wajib tahunan untuk seluruh operator dan supervisor produksi.',
        ],
        'comm' => [
            'training_id' => $programIds['TRN-COMM-01'], 'mode' => 'OFFLINE',
            'location' => 'Medan Branch — Ruang Rapat 2', 'start' => '0 days', 'end' => '0 days',
            'deadline' => '-3 days', 'quota' => 18, 'status' => 'ONGOING',
            'note' => 'Kelas untuk tim layanan pelanggan cabang Medan.',
        ],
        'lead' => [
            'training_id' => $programIds['TRN-LEAD-01'], 'mode' => 'OFFLINE',
            'location' => 'Jakarta HQ — Training Room Lt. 3', 'start' => '+9 days', 'end' => '+10 days',
            'deadline' => '+4 days', 'quota' => 20, 'status' => 'OPEN',
            'note' => 'Untuk supervisor dan manajer yang baru diangkat.',
        ],
        'excel' => [
            'training_id' => $programIds['TRN-EXCEL-01'], 'mode' => 'ONLINE',
            'location' => 'https://meet.asia-raya.co.id/excel-lanjutan', 'start' => '+16 days', 'end' => '+17 days',
            'deadline' => '+12 days', 'quota' => 0, 'status' => 'OPEN',
            'note' => 'Kelas daring, rekaman tersedia 14 hari setelah sesi.',
        ],
        'onb' => [
            'training_id' => $programIds['TRN-ONB-01'], 'mode' => 'HYBRID',
            'location' => 'Jakarta HQ — Auditorium', 'start' => '+34 days', 'end' => '+34 days',
            'deadline' => '+28 days', 'quota' => 25, 'status' => 'DRAFT',
            'note' => 'Orientasi karyawan baru periode berikutnya.',
        ],
    ];

    $sessionIds = [];
    foreach ($sessionSeed as $key => $meta) {
        $sessionIds[$key] = Database::insert('training_sessions', [
            'training_id'     => $meta['training_id'],
            'mode'            => $meta['mode'],
            'location'        => $meta['location'],
            'start_date'      => date('Y-m-d', strtotime($meta['start'])),
            'end_date'        => date('Y-m-d', strtotime($meta['end'])),
            'enroll_deadline' => date('Y-m-d', strtotime($meta['deadline'])),
            'quota'           => $meta['quota'],
            'status'          => $meta['status'],
            'note'            => $meta['note'],
            'created_by'      => $hrReviewer,
            'created_at'      => date('Y-m-d H:i:s'),
            'updated_at'      => date('Y-m-d H:i:s'),
        ]);
    }

    $certificateDir = rtrim((string) config('upload_path'), '/') . '/trainings';
    if (!is_dir($certificateDir)) {
        @mkdir($certificateDir, 0775, true);
    }

    $certificateHtml = static function (string $name, string $program, float $hours, string $number, string $date): string {
        return '<div style="font-family:DejaVu Sans,sans-serif;padding:48px 56px;color:#0f172a">'
            . '<div style="letter-spacing:.32em;font-size:11px;color:#0f766e;text-transform:uppercase">PT Asia Raya Group</div>'
            . '<div style="font-size:26px;font-weight:700;margin:6px 0 2px">Sertifikat Pelatihan</div>'
            . '<div style="font-size:12px;color:#64748b">Nomor: ' . $number . '</div>'
            . '<hr style="border:none;border-top:1px solid #cbd5e1;margin:22px 0">'
            . '<p style="font-size:13px;color:#475569;margin:0 0 6px">Diberikan kepada</p>'
            . '<div style="font-size:22px;font-weight:700;margin-bottom:14px">' . $name . '</div>'
            . '<p style="font-size:13px;color:#475569;line-height:1.7;margin:0">'
            . 'atas keberhasilan menyelesaikan program pelatihan <b>' . $program . '</b> '
            . 'dengan total ' . number_format($hours, 0, ',', '.') . ' jam pelatihan '
            . 'yang diselenggarakan oleh PT Asia Raya Group.</p>'
            . '<div style="margin-top:42px;font-size:12px;color:#334155">'
            . 'Diterbitkan ' . $date . '<br><br><br>'
            . '<b>Siti Rahmawati</b><br><span style="color:#64748b">HR Administrator</span></div>'
            . '</div>';
    };

    $attendeePlan = [
        'k3'   => ['attended' => 15, 'absent' => 3, 'offset' => 0, 'certificates' => 5],
        'comm' => ['attended' => 0, 'absent' => 0, 'offset' => 20, 'approved' => 10],
        'lead' => ['attended' => 0, 'absent' => 0, 'offset' => 34, 'approved' => 7, 'nominated' => 4],
        'excel' => ['attended' => 0, 'absent' => 0, 'offset' => 48, 'nominated' => 5],
    ];

    $participantCount = 0;
    $certificateCount = 0;
    foreach ($attendeePlan as $key => $plan) {
        $employees = array_slice($reviewEmployees, (int) $plan['offset'], 20);
        $cursor = 0;

        $attendedTotal = (int) ($plan['attended'] ?? 0);
        $absentTotal = (int) ($plan['absent'] ?? 0);
        $approvedTotal = (int) ($plan['approved'] ?? 0);
        $nominatedTotal = (int) ($plan['nominated'] ?? 0);
        $certificateTotal = (int) ($plan['certificates'] ?? 0);

        for ($i = 0; $i < $attendedTotal; $i++) {
            $employee = $employees[$i] ?? null;
            if (!$employee) {
                break;
            }
            $score = mt_rand(780, 960) / 10;
            $certificate = null;
            $certificateNo = null;
            if ($certificateCount < $certificateTotal) {
                $certificateNo = 'CERT/' . strtoupper($key) . '/' . date('Y') . '/' . str_pad((string) ($certificateCount + 1), 4, '0', STR_PAD_LEFT);
                $fileName = 'trainings/' . date('Ymd') . '-' . bin2hex(random_bytes(5)) . '.pdf';
                try {
                    $bytes = \App\Core\Pdf::render($certificateHtml(
                        (string) $employee['full_name'],
                        'Keselamatan & Kesehatan Kerja',
                        8.0,
                        $certificateNo,
                        date('d F Y', strtotime('-24 days'))
                    ));
                    if (@file_put_contents((string) config('upload_path') . '/' . $fileName, $bytes) !== false) {
                        $certificate = $fileName;
                        $certificateCount++;
                    }
                } catch (\Throwable) {
                    $certificate = null;
                }
            }

            Database::insert('training_participants', [
                'session_id'      => $sessionIds[$key],
                'employee_id'     => (int) $employee['id'],
                'source'          => 'HR',
                'status'          => 'ATTENDED',
                'score'           => $score,
                'attended_hours'  => 8,
                'certificate'     => $certificate,
                'certificate_no'  => $certificate ? $certificateNo : null,
                'note'            => $score >= 90 ? 'Sangat aktif dalam simulasi evakuasi.' : null,
                'approved_by'     => $hrReviewer,
                'approved_at'     => date('Y-m-d H:i:s', strtotime('-30 days')),
                'completed_at'    => date('Y-m-d H:i:s', strtotime('-24 days')),
                'created_at'      => date('Y-m-d H:i:s'),
                'updated_at'      => date('Y-m-d H:i:s'),
            ]);
            $participantCount++;
            $cursor++;
        }

        for ($i = 0; $i < $absentTotal; $i++) {
            $employee = $employees[$cursor] ?? null;
            if (!$employee) {
                break;
            }
            Database::insert('training_participants', [
                'session_id'   => $sessionIds[$key],
                'employee_id'  => (int) $employee['id'],
                'source'       => 'HR',
                'status'       => 'ABSENT',
                'approved_by'  => $hrReviewer,
                'approved_at'  => date('Y-m-d H:i:s', strtotime('-30 days')),
                'completed_at' => date('Y-m-d H:i:s', strtotime('-24 days')),
                'note'         => 'Berhalangan hadir, dijadwalkan pada batch berikutnya.',
                'created_at'   => date('Y-m-d H:i:s'),
                'updated_at'   => date('Y-m-d H:i:s'),
            ]);
            $participantCount++;
            $cursor++;
        }

        for ($i = 0; $i < $approvedTotal; $i++) {
            $employee = $employees[$cursor] ?? null;
            if (!$employee) {
                break;
            }
            Database::insert('training_participants', [
                'session_id'  => $sessionIds[$key],
                'employee_id' => (int) $employee['id'],
                'source'      => 'HR',
                'status'      => 'APPROVED',
                'approved_by' => $hrReviewer,
                'approved_at' => date('Y-m-d H:i:s'),
                'created_at'  => date('Y-m-d H:i:s'),
                'updated_at'  => date('Y-m-d H:i:s'),
            ]);
            $participantCount++;
            $cursor++;
        }

        for ($i = 0; $i < $nominatedTotal; $i++) {
            $employee = $employees[$cursor] ?? null;
            if (!$employee) {
                break;
            }
            Database::insert('training_participants', [
                'session_id'  => $sessionIds[$key],
                'employee_id' => (int) $employee['id'],
                'source'      => 'SELF',
                'status'      => 'NOMINATED',
                'created_at'  => date('Y-m-d H:i:s'),
                'updated_at'  => date('Y-m-d H:i:s'),
            ]);
            Database::insert('notifications', [
                'employee_id' => (int) $employee['id'],
                'title'       => 'Pendaftaran pelatihan menunggu persetujuan',
                'message'     => 'HR akan meninjau pendaftaran Anda. Cek status di menu Pelatihan Saya.',
                'link'        => '/me/trainings',
                'type'        => 'info',
                'created_at'  => date('Y-m-d H:i:s'),
            ]);
            $participantCount++;
            $cursor++;
        }
    }

    $log[] = 'Pelatihan: ' . count($programIds) . ' program, ' . count($sessionIds) . ' sesi, '
        . $participantCount . ' peserta, dan ' . $certificateCount . ' sertifikat PDF dibuat.';

    /* ---------------- Rekrutmen & onboarding ---------------- */
    $jobSeed = [
        'acc' => [
            'code' => 'JOB-2026-001', 'title' => 'Staff Accounting', 'bu' => 'JKT', 'dept' => 'JKT-FIN',
            'position' => 'Finance Analyst', 'type' => 'PKWTT', 'mode' => 'ONSITE', 'location' => 'Jakarta HQ',
            'headcount' => 2, 'salary_min' => 6500000, 'salary_max' => 8500000,
            'open' => '-16 days', 'close' => '+10 days', 'status' => 'OPEN', 'manager' => $finId,
            'description' => 'Menyusun laporan keuangan bulanan, rekonsiliasi bank, dan mendukung audit internal.',
            'requirements' => 'S1 Akuntansi, menguasai Excel lanjutan, teliti, dan mampu bekerja dengan tenggat bulanan.',
            'note' => 'Prioritas kandidat dengan pengalaman audit eksternal.',
        ],
        'prod' => [
            'code' => 'JOB-2026-002', 'title' => 'Operator Produksi', 'bu' => 'SBY', 'dept' => 'SBY-PRD',
            'position' => 'Operator Produksi', 'type' => 'PKWT', 'mode' => 'ONSITE', 'location' => 'Surabaya Plant',
            'headcount' => 5, 'salary_min' => 4500000, 'salary_max' => 5500000,
            'open' => '-9 days', 'close' => '+21 days', 'status' => 'OPEN', 'manager' => $hrId,
            'description' => 'Menjalankan mesin produksi sesuai SOP, menjaga kualitas hasil, dan melaporkan hambatan lini.',
            'requirements' => 'SMA/SMK teknik, siap kerja shift, memahami dasar K3.',
            'note' => 'Rekrutmen massal untuk lini produksi baru.',
        ],
        'sales' => [
            'code' => 'JOB-2026-003', 'title' => 'Sales Executive', 'bu' => 'BDG', 'dept' => 'BDG-SLS',
            'position' => 'Sales Representative', 'type' => 'PKWTT', 'mode' => 'HYBRID', 'location' => 'Bandung Branch',
            'headcount' => 3, 'salary_min' => 7000000, 'salary_max' => 10000000,
            'open' => '-30 days', 'close' => '+25 days', 'status' => 'ON_HOLD', 'manager' => $hrId,
            'description' => 'Mengelola pipeline penjualan area Bandung, membina distributor, dan mencapai target kuartalan.',
            'requirements' => 'Minimal D3, pengalaman sales B2B 2 tahun, memiliki SIM A.',
            'note' => 'Ditahan sementara menunggu persetujuan anggaran kuartal berikutnya.',
        ],
        'intern' => [
            'code' => 'JOB-2026-004', 'title' => 'HR Intern', 'bu' => 'JKT', 'dept' => 'JKT-HRGA',
            'position' => 'Staff Operasional', 'type' => 'Magang', 'mode' => 'ONSITE', 'location' => 'Jakarta HQ',
            'headcount' => 2, 'salary_min' => 2500000, 'salary_max' => 3000000,
            'open' => '+3 days', 'close' => '+40 days', 'status' => 'DRAFT', 'manager' => $hrId,
            'description' => 'Mendukung administrasi rekrutmen, pendataan pelatihan, dan pengelolaan berkas karyawan.',
            'requirements' => 'Mahasiswa tingkat akhir semester 6–8, komunikatif, teliti.',
            'note' => 'Program magang batch Februari.',
        ],
    ];

    $jobIds = [];
    foreach ($jobSeed as $key => $meta) {
        $jobIds[$key] = Database::insert('job_vacancies', [
            'code'              => $meta['code'],
            'title'             => $meta['title'],
            'business_unit_id'  => $buIds[$meta['bu']] ?? null,
            'department_id'     => $deptIds[$meta['dept']] ?? null,
            'position_id'       => $positionIds[$meta['position']] ?? null,
            'employment_type'   => $meta['type'],
            'work_mode'         => $meta['mode'],
            'location'          => $meta['location'],
            'headcount'         => $meta['headcount'],
            'description'       => $meta['description'],
            'requirements'      => $meta['requirements'],
            'salary_min'        => $meta['salary_min'],
            'salary_max'        => $meta['salary_max'],
            'open_date'         => date('Y-m-d', strtotime($meta['open'])),
            'close_date'        => date('Y-m-d', strtotime($meta['close'])),
            'hiring_manager_id' => $meta['manager'] ?: null,
            'status'            => $meta['status'],
            'note'              => $meta['note'],
            'created_by'        => $hrReviewer,
            'created_at'        => date('Y-m-d H:i:s'),
            'updated_at'        => date('Y-m-d H:i:s'),
        ]);
    }

    $candidateSeed = [
        // job, nama, email, telepon, pendidikan, pengalaman, perusahaan, posisi, ekspektasi, sumber, rating, jalur tahapan
        ['acc', 'Rani Puspita', 'rani.puspita@mail.com', '081234500011', 'S1', 3, 'PT Sinar Akuntan', 'Junior Auditor', 7800000, 'LINKEDIN', 4,
            [['APPLIED', '-14 days', 'Melamar melalui LinkedIn.'], ['SCREENING', '-11 days', 'Berkas lengkap, pengalaman audit 3 tahun.'], ['INTERVIEW', '-5 days', 'Wawancara teknis dengan Finance Manager.']]],
        ['acc', 'Bagus Setiawan', 'bagus.setiawan@mail.com', '081234500012', 'S1', 2, 'KAP Wijaya', 'Asisten Audit', 7200000, 'JOB_PORTAL', 3,
            [['APPLIED', '-12 days', 'Melamar via portal lowongan.'], ['SCREENING', '-8 days', 'Lolos screening berkas.']]],
        ['acc', 'Nadia Rahmawati', 'nadia.rahmawati@mail.com', '081234500013', 'D3', 5, 'PT Karya Niaga', 'Staf Akuntansi', 8000000, 'REFERRAL', null,
            [['APPLIED', '-4 days', 'Direferensikan karyawan Finance & Accounting.']]],
        ['acc', 'Yusuf Maulana', 'yusuf.maulana@mail.com', '081234500014', 'S1', 4, 'PT Mitra Lestari', 'Akuntan', 8200000, 'WEBSITE', 5,
            [['APPLIED', '-15 days', 'Melamar melalui website karier.'], ['SCREENING', '-12 days', 'Portofolio rekonsiliasi sangat baik.'], ['INTERVIEW', '-7 days', 'Wawancara user & HR, komunikasi jelas.'], ['OFFER', '-4 days', 'Penawaran disetujui kandidat.'], ['HIRED', '-3 days', 'Bergabung pada periode payroll berikutnya.']]],
        ['acc', 'Kartika Sari', 'kartika.sari@mail.com', '081234500015', 'S1', 1, 'PT Anugerah Jaya', 'Staf Admin', 6500000, 'WALK_IN', 2,
            [['APPLIED', '-10 days', 'Datang langsung ke kantor.'], ['REJECTED', '-9 days', 'Pengalaman belum sesuai kebutuhan posisi.']]],
        ['prod', 'Andi Prasetyo', 'andi.prasetyo@mail.com', '081234500016', 'SMA/SMK', 2, 'PT Baja Nusantara', 'Operator', 5000000, 'WALK_IN', null,
            [['APPLIED', '-6 days', 'Melamar langsung di pos keamanan pabrik.']]],
        ['prod', 'Slamet Riyadi', 'slamet.riyadi@mail.com', '081234500017', 'SMA/SMK', 4, 'CV Sumber Makmur', 'Operator Mesin', 5200000, 'REFERRAL', 3,
            [['APPLIED', '-8 days', 'Direferensikan supervisor produksi.'], ['SCREENING', '-6 days', 'Sertifikat K3 masih berlaku.']]],
        ['prod', 'Dwi Lestari', 'dwi.lestari@mail.com', '081234500018', 'SMA/SMK', 1, 'PT Plastik Sejahtera', 'Operator Packing', 4700000, 'JOB_PORTAL', 4,
            [['APPLIED', '-7 days', 'Melamar via portal.'], ['SCREENING', '-5 days', 'Lolos screening, siap shift malam.'], ['INTERVIEW', '-2 days', 'Wawancara di Surabaya Plant.']]],
        ['prod', 'Hendra Gunawan', 'hendra.gunawan@mail.com', '081234500019', 'SMA/SMK', 6, 'PT Logam Perkasa', 'Teknisi', 6000000, 'JOB_PORTAL', 2,
            [['APPLIED', '-9 days', 'Melamar via portal.'], ['REJECTED', '-7 days', 'Ekspektasi gaji di atas plafon lowongan.']]],
        ['prod', 'Agus Salim', 'agus.salim@mail.com', '081234500020', 'SMA/SMK', 3, 'UD Karya Mandiri', 'Operator', 4900000, 'WEBSITE', null,
            [['APPLIED', '-3 days', 'Melamar melalui website karier.']]],
        ['sales', 'Fajar Nugroho', 'fajar.nugroho@mail.com', '081234500021', 'S1', 5, 'PT Distribusi Prima', 'Account Executive', 9500000, 'LINKEDIN', null,
            [['APPLIED', '-20 days', 'Melamar melalui LinkedIn.']]],
        ['sales', 'Mega Wulandari', 'mega.wulandari@mail.com', '081234500022', 'S1', 3, 'PT Retail Cemerlang', 'Sales Supervisor', 8800000, 'REFERRAL', 4,
            [['APPLIED', '-18 days', 'Direferensikan Branch Manager Bandung.'], ['SCREENING', '-14 days', 'Rekam jejak penjualan kuat.']]],
        ['sales', 'Rizal Fadillah', 'rizal.fadillah@mail.com', '081234500023', 'D3', 2, 'CV Mitra Bandung', 'Sales Counter', 7500000, 'JOB_PORTAL', 3,
            [['APPLIED', '-17 days', 'Melamar via portal.'], ['SCREENING', '-13 days', 'Lolos screening.'], ['INTERVIEW', '-6 days', 'Wawancara area manager.']]],
        ['sales', 'Sri Ayu Lestari', 'sri.ayu@mail.com', '081234500024', 'S1', 4, 'PT Global Niaga', 'Key Account', 9000000, 'WEBSITE', null,
            [['APPLIED', '-19 days', 'Melamar melalui website.'], ['WITHDRAWN', '-10 days', 'Menerima tawaran dari perusahaan lain.']]],
        ['intern', 'Tiara Anindya', 'tiara.anindya@mail.com', '081234500025', 'S1', 0, 'Universitas Padjadjaran', 'Mahasiswa', 2800000, 'WEBSITE', null,
            [['APPLIED', '-2 days', 'Melamar program magang HR.']]],
        ['intern', 'Bimo Saputra', 'bimo.saputra@mail.com', '081234500026', 'S1', 0.5, 'Universitas Indonesia', 'Mahasiswa', 3000000, 'REFERRAL', null,
            [['APPLIED', '-1 days', 'Direferensikan staf HRGA.']]],
    ];

    $candidateIds = [];
    foreach ($candidateSeed as [$jobKey, $name, $email, $phone, $education, $experience, $company, $currentPosition, $expected, $source, $rating, $path]) {
        if (!isset($jobIds[$jobKey])) {
            continue;
        }
        $createdAt = date('Y-m-d H:i:s', strtotime($path[0][1] ?? '-5 days'));
        $status = end($path)[0];
        $interviewAt = null;
        foreach ($path as [$stage, $when]) {
            if ($stage === 'INTERVIEW') {
                $interviewAt = date('Y-m-d H:i:s', strtotime($when . ' +2 days'));
            }
        }

        $candidateId = Database::insert('candidates', [
            'job_id'           => $jobIds[$jobKey],
            'full_name'        => $name,
            'email'            => $email,
            'phone'            => $phone,
            'birth_date'       => date('Y-m-d', strtotime('-' . mt_rand(23, 34) . ' years')),
            'gender'           => in_array($source, ['REFERRAL', 'WEBSITE'], true) && mt_rand(0, 1) === 1 ? 'P' : 'L',
            'education'        => $education,
            'experience_years' => $experience,
            'current_company'  => $company,
            'current_position' => $currentPosition,
            'expected_salary'  => $expected,
            'source'           => $source,
            'cv'               => null,
            'cover_note'       => 'Melamar untuk posisi ' . $jobSeed[$jobKey]['title'] . '.',
            'rating'           => $rating,
            'status'           => $status,
            'interview_at'     => $interviewAt,
            'interviewer_id'   => $interviewAt !== null ? $hrReviewer : null,
            'interview_mode'   => $interviewAt !== null ? 'ONSITE' : null,
            'note'             => $status === 'REJECTED' ? 'Kandidat dihubungi melalui email.' : null,
            'reject_reason'    => $status === 'REJECTED' ? end($path)[2] ?? null : null,
            'employee_id'      => null,
            'hired_at'         => $status === 'HIRED' ? date('Y-m-d H:i:s', strtotime('-3 days')) : null,
            'created_by'       => $hrReviewer,
            'created_at'       => $createdAt,
            'updated_at'       => date('Y-m-d H:i:s'),
        ]);
        $candidateIds[] = $candidateId;

        $previous = null;
        foreach ($path as [$stage, $when, $note]) {
            Database::insert('candidate_stages', [
                'candidate_id' => $candidateId,
                'from_status'  => $previous,
                'to_status'    => $stage,
                'note'         => $note,
                'actor_id'     => $hrReviewer,
                'created_at'   => date('Y-m-d H:i:s', strtotime($when)),
            ]);
            $previous = $stage;
        }
    }

    $interviewNotified = 0;
    foreach (Database::all("SELECT id, full_name, job_id FROM candidates WHERE status = 'INTERVIEW' LIMIT 2") as $row) {
        $job = Database::one('SELECT hiring_manager_id FROM job_vacancies WHERE id = ?', [(int) $row['job_id']]);
        $managerId = (int) ($job['hiring_manager_id'] ?? 0);
        if ($managerId <= 0) {
            continue;
        }
        Database::insert('notifications', [
            'employee_id' => $managerId,
            'title'       => 'Pelamar masuk tahap wawancara',
            'message'     => $row['full_name'] . ' menunggu jadwal wawancara.',
            'link'        => '/recruitment/candidates/' . (int) $row['id'],
            'type'        => 'info',
            'created_at'  => date('Y-m-d H:i:s'),
        ]);
        $interviewNotified++;
    }

    $log[] = 'Rekrutmen: ' . count($jobIds) . ' lowongan, ' . count($candidateIds)
        . ' pelamar pada pipeline, dan ' . $interviewNotified . ' notifikasi wawancara dibuat.';

    /* ---------------- Offboarding & exit (Batch 16) ---------------- */
    // >>> offboarding-seed
    if (\App\Core\Database::tableExists('offboarding_requests')
        && (int) Database::value('SELECT COUNT(*) FROM offboarding_requests', [], 0) === 0) {
        $hrId = (int) Database::value("SELECT id FROM employees WHERE email = 'hr@asiaraya.co.id'", [], 0);
        $financeId = (int) Database::value("SELECT id FROM employees WHERE email = 'finance@asiaraya.co.id'", [], 0);

        $findEmployee = static function (string $code): ?array {
            return Database::one('SELECT * FROM employees WHERE employee_code = ?', [$code]);
        };

        $clearanceTemplate = [
            ['Serah terima pekerjaan & dokumen proyek', 'HANDOVER', 'MANAGER'],
            ['Penonaktifan akun email & akses sistem', 'ACCESS', 'IT'],
            ['Penyelesaian kasbon, klaim & pinjaman', 'FINANCE', 'FINANCE'],
            ['Penyerahan surat pengalaman kerja & dokumen kepegawaian', 'DOCUMENT', 'HR'],
        ];

        // Register aset/inventaris (Batch 17) — ['kode', 'nama', 'kategori', 'qty', 'kondisi', 'catatan']
        $assetTemplate = [
            ['AST-JKT-0412', 'Laptop Lenovo ThinkPad E14', 'LAPTOP', 1, 'GOOD', 'Termasuk adaptor daya'],
            ['AST-JKT-0987', 'Telepon kerja Samsung A15', 'PHONE', 1, 'FAIR', 'Layar lecet halus'],
            ['IDC-0206', 'Kartu identitas karyawan', 'ID_CARD', 1, 'GOOD', null],
            ['ACS-0206', 'Kartu akses gedung & kunci loker', 'ACCESS', 1, 'GOOD', null],
            ['UNF-0206', 'Seragam kerja & perlengkapan APD', 'UNIFORM', 2, 'GOOD', '1 set seragam, 1 helm'],
        ];

        $cases = [
            [
                'code'      => 'ARG-SBY-0206',
                'type'      => 'RESIGN',
                'reason'    => 'CAREER',
                'submit'    => '-48 days',
                'last'      => '-18 days',
                'status'    => 'COMPLETED',
                'note'      => 'Karyawan melanjutkan studi dan pindah domisili ke Yogyakarta.',
                'done'      => 4,
                'assets_done' => 5,
                'interview' => '-24 days 14:00:00',
                'recommend' => 'YES',
                'feedback'  => 'Lingkungan kerja suportif, proses produksi sudah rapi. Saran: tambah program pengembangan teknis untuk operator.',
                'exit_note' => 'Karyawan kooperatif, seluruh aset telah dikembalikan. Bersedia direkomendasikan.',
                'settlement'=> 18500000,
            ],
            [
                'code'      => 'ARG-BDG-0320',
                'type'      => 'RESIGN',
                'reason'    => 'SALARY',
                'submit'    => '-21 days',
                'last'      => '+12 days',
                'status'    => 'IN_PROGRESS',
                'note'      => 'Mendapat tawaran dengan kompensasi lebih tinggi; bersedia menyelesaikan serah terima.',
                'done'      => 3,
                'assets_done' => 2,
                'interview' => '+3 days 10:00:00',
                'recommend' => 'MAYBE',
                'feedback'  => null,
                'exit_note' => null,
                'settlement'=> 0,
            ],
            [
                'code'      => 'ARG-JKT-0502',
                'type'      => 'RESIGN',
                'reason'    => 'RELOCATION',
                'submit'    => '-3 days',
                'last'      => '+27 days',
                'status'    => 'SUBMITTED',
                'note'      => 'Pindah domisili mengikuti keluarga ke Surabaya.',
                'done'      => 0,
                'interview' => null,
                'recommend' => null,
                'feedback'  => null,
                'exit_note' => null,
                'settlement'=> 0,
            ],
            [
                'code'      => 'ARG-MDN-0106',
                'type'      => 'CONTRACT_END',
                'reason'    => 'CONTRACT',
                'submit'    => '-10 days',
                'last'      => '+20 days',
                'status'    => 'MANAGER_APPROVED',
                'note'      => 'Kontrak PKWT berakhir; kebutuhan operasional dialihkan ke tim shift.',
                'done'      => 0,
                'interview' => null,
                'recommend' => null,
                'feedback'  => null,
                'exit_note' => null,
                'settlement'=> 0,
            ],
            [
                'code'      => 'ARG-JKT-0431',
                'type'      => 'TERMINATION',
                'reason'    => 'PERFORMANCE',
                'submit'    => '-40 days',
                'last'      => '-10 days',
                'status'    => 'REJECTED',
                'note'      => 'Pengajuan PHK dibatalkan karena karyawan menempuh pembinaan tertulis.',
                'done'      => 0,
                'interview' => null,
                'recommend' => null,
                'feedback'  => null,
                'exit_note' => null,
                'settlement'=> 0,
                'reject'    => 'Masih dalam program pembinaan; evaluasi ulang akhir kuartal.',
            ],
        ];

        $sequence = 0;
        $created = 0;
        foreach ($cases as $case) {
            $emp = $findEmployee($case['code']);
            if (!$emp) {
                continue;
            }
            $sequence++;
            $submitDate = date('Y-m-d', strtotime($case['submit']));
            $lastDate = date('Y-m-d', strtotime($case['last']));
            $status = $case['status'];
            $case = $case + ['assets_done' => 0, 'reject' => null];
            $managerId = (int) ($emp['direct_manager_id'] ?? 0) ?: null;

            $requestId = Database::insert('offboarding_requests', [
                'request_number'     => 'EXIT-' . date('Y') . '-' . str_pad((string) $sequence, 4, '0', STR_PAD_LEFT),
                'employee_id'        => (int) $emp['id'],
                'type'               => $case['type'],
                'reason_category'    => $case['reason'],
                'reason'             => $case['note'],
                'submit_date'        => $submitDate,
                'last_working_date'  => $lastDate,
                'notice_days'        => (int) round((strtotime($lastDate) - strtotime($submitDate)) / 86400),
                'handover_to'        => null,
                'status'             => $status,
                'manager_id'         => $managerId,
                'manager_approved_by'=> in_array($status, ['MANAGER_APPROVED', 'IN_PROGRESS', 'COMPLETED'], true) ? ($managerId ?: $hrId) : null,
                'manager_approved_at'=> in_array($status, ['MANAGER_APPROVED', 'IN_PROGRESS', 'COMPLETED'], true)
                    ? date('Y-m-d H:i:s', strtotime($submitDate . ' +2 days'))
                    : null,
                'hr_approved_by'     => in_array($status, ['IN_PROGRESS', 'COMPLETED'], true) ? $hrId : null,
                'hr_approved_at'     => in_array($status, ['IN_PROGRESS', 'COMPLETED'], true)
                    ? date('Y-m-d H:i:s', strtotime($submitDate . ' +4 days'))
                    : null,
                'reject_reason'      => $case['reject'] ?? null,
                'exit_interview_at'  => $case['interview'] ? date('Y-m-d H:i:s', strtotime($case['interview'])) : null,
                'exit_interviewer_id'=> $case['interview'] ? $hrId : null,
                'exit_feedback'      => $case['feedback'],
                'exit_would_recommend' => $case['recommend'],
                'exit_note'          => $case['exit_note'],
                'settlement_amount'  => $case['settlement'],
                'settlement_note'    => $case['settlement'] > 0
                    ? 'Gaji prorata, sisa cuti 4 hari, dan penggantian biaya perjalanan dinas.'
                    : null,
                'completed_by'       => $status === 'COMPLETED' ? $hrId : null,
                'completed_at'       => $status === 'COMPLETED' ? date('Y-m-d H:i:s', strtotime($lastDate . ' 17:00:00')) : null,
                'created_by'         => $case['type'] === 'RESIGN' ? (int) $emp['id'] : $hrId,
                'created_at'         => date('Y-m-d H:i:s', strtotime($submitDate . ' 09:15:00')),
                'updated_at'         => date('Y-m-d H:i:s'),
            ]);
            $created++;

            // riwayat tahapan
            $history = [['Pengajuan ' . strtolower(\App\Models\OffboardingModel::TYPES[$case['type']]) . ' diajukan.', $status === 'SUBMITTED' ? $status : 'SUBMITTED']];
            if (in_array($status, ['MANAGER_APPROVED', 'IN_PROGRESS', 'COMPLETED', 'REJECTED'], true)) {
                $history[] = ['Disetujui atasan langsung.', $status === 'MANAGER_APPROVED' ? $status : 'MANAGER_APPROVED'];
            }
            if (in_array($status, ['IN_PROGRESS', 'COMPLETED'], true)) {
                $history[] = ['Disetujui HR, checklist serah terima dibuka.', 'IN_PROGRESS'];
            }
            if ($status === 'COMPLETED') {
                $history[] = ['Seluruh serah terima selesai, karyawan dinonaktifkan.', 'COMPLETED'];
            }
            if ($status === 'REJECTED') {
                $history[] = [$case['reject'], 'REJECTED'];
            }

            $from = null;
            foreach ($history as $i => [$note, $to]) {
                Database::insert('offboarding_stages', [
                    'request_id'  => $requestId,
                    'from_status' => $from,
                    'to_status'   => $to,
                    'note'        => $note,
                    'actor_id'    => $i === 0 ? (int) $emp['id'] : ($i === 1 && $managerId ? $managerId : $hrId),
                    'created_at'  => date('Y-m-d H:i:s', strtotime($submitDate . ' +' . ($i * 2) . ' days')),
                ]);
                $from = $to;
            }

            // checklist serah terima
            $clearanceExists = in_array($status, ['IN_PROGRESS', 'COMPLETED'], true);
            if ($clearanceExists) {
                foreach ($clearanceTemplate as $i => [$item, $category, $owner]) {
                    $isDone = $i < $case['done'];
                    Database::insert('offboarding_clearance', [
                        'request_id' => $requestId,
                        'item'       => $item,
                        'category'   => $category,
                        'owner_role' => $owner,
                        'status'     => $isDone ? 'DONE' : 'PENDING',
                        'note'       => $isDone ? 'Terverifikasi.' : null,
                        'done_by'    => $isDone ? ($owner === 'FINANCE' ? ($financeId ?: $hrId) : $hrId) : null,
                        'done_at'    => $isDone ? date('Y-m-d H:i:s', strtotime($lastDate . ' -' . (3 + $i) . ' days')) : null,
                        'created_at' => date('Y-m-d H:i:s', strtotime($submitDate . ' +4 days')),
                    ]);
                }
            }

            // register aset / inventaris (Batch 17)
            if (\App\Core\Database::tableExists('offboarding_assets') && $clearanceExists) {
                $assetsDone = (int) $case['assets_done'];
                foreach ($assetTemplate as $i => [$code, $name, $category, $qty, $condition, $note]) {
                    $returned = $i < $assetsDone;
                    Database::insert('offboarding_assets', [
                        'request_id'      => $requestId,
                        'asset_code'      => $code,
                        'name'            => $name,
                        'category'        => $category,
                        'qty'             => $qty,
                        'condition_state' => $returned ? $condition : 'GOOD',
                        'status'          => $returned ? 'RETURNED' : 'PENDING',
                        'note'            => $note,
                        'returned_by'     => $returned ? $hrId : null,
                        'returned_at'     => $returned ? date('Y-m-d H:i:s', strtotime($lastDate . ' -' . (2 + $i) . ' days')) : null,
                        'created_at'      => date('Y-m-d H:i:s', strtotime($submitDate . ' +4 days')),
                    ]);
                }
            }

            // BAST untuk pengajuan yang sudah selesai (Batch 17)
            if ($status === 'COMPLETED' && \App\Core\Database::tableExists('offboarding_bast')) {
                $snapshot = [];
                foreach ($assetTemplate as [$code, $name, $category, $qty, $condition, $note]) {
                    $snapshot[] = [
                        'code'      => $code,
                        'name'      => $name,
                        'category'  => \App\Models\OffboardingModel::ASSET_CATEGORIES[$category] ?? $category,
                        'qty'       => (int) $qty,
                        'condition' => \App\Models\OffboardingModel::ASSET_CONDITIONS[$condition] ?? $condition,
                        'status'    => \App\Models\OffboardingModel::ASSET_STATUSES['RETURNED'],
                        'note'      => (string) ($note ?? ''),
                    ];
                }
                Database::insert('offboarding_bast', [
                    'request_id'        => $requestId,
                    'bast_number'       => 'BAST/' . date('Y', strtotime($lastDate)) . '/' . str_pad((string) $sequence, 4, '0', STR_PAD_LEFT),
                    'issued_at'         => date('Y-m-d H:i:s', strtotime($lastDate . ' 15:30:00')),
                    'issued_by'         => $hrId,
                    'receiver_name'     => 'Siti Rahmawati',
                    'receiver_position' => 'HR Super Admin',
                    'witness_name'      => (string) Database::value('SELECT full_name FROM employees WHERE id = ?', [$managerId ?: $hrId], 'HR Department'),
                    'note'              => 'Seluruh aset diterima dalam kondisi sesuai catatan.',
                    'items_snapshot'    => json_encode($snapshot, JSON_UNESCAPED_UNICODE),
                    'created_at'        => date('Y-m-d H:i:s', strtotime($lastDate . ' 15:30:00')),
                ]);
            }

            // karyawan keluar
            if ($status === 'COMPLETED') {
                Database::update('employees', [
                    'flag'        => 'RESIGN',
                    'resign_date' => $lastDate,
                    'updated_at'  => date('Y-m-d H:i:s'),
                ], 'id = ?', [(int) $emp['id']]);
            }

            // notifikasi antrean HR
            if (in_array($status, ['SUBMITTED', 'MANAGER_APPROVED'], true) && $hrId > 0) {
                Database::insert('notifications', [
                    'employee_id' => $hrId,
                    'title'       => $status === 'SUBMITTED' ? 'Pengajuan offboarding baru' : 'Offboarding menunggu persetujuan HR',
                    'message'     => $emp['full_name'] . ' — ' . \App\Models\OffboardingModel::TYPES[$case['type']]
                        . ' per ' . date('d M Y', strtotime($lastDate)) . '.',
                    'link'        => '/offboarding/' . $requestId,
                    'type'        => 'warning',
                    'created_at'  => date('Y-m-d H:i:s'),
                ]);
            }
        }

        $log[] = 'Offboarding: ' . $created . ' pengajuan exit (resign, akhir kontrak, PHK) beserta checklist serah terima dan exit interview dibuat.';
    }
    // <<< offboarding-seed

    /* ---------------- Batch 19: dokumen & riwayat jabatan ---------------- */
    $seedDocuments = require BASE_PATH . '/database/seed_documents.php';
    $log = array_merge($log, $seedDocuments());
    // >>> documents-seed

    /* ---------------- Batch 20: payroll, PPh 21 & BPJS ---------------- */
    $seedPayroll = require BASE_PATH . '/database/seed_payroll.php';
    $log = array_merge($log, $seedPayroll());
    // >>> payroll-seed

    /* ---------------- Holidays ---------------- */
    foreach ([
        [date('Y') . '-01-01', 'Tahun Baru Masehi'],
        [date('Y') . '-08-17', 'Hari Kemerdekaan RI'],
        [date('Y') . '-12-25', 'Hari Raya Natal'],
    ] as [$date, $name]) {
        Database::insert('holidays', ['holiday_date' => $date, 'name' => $name, 'is_national' => 1]);
    }

    /* ---------------- Batch 21: token demo REST API ---------------- */
    $seedApi = require BASE_PATH . '/database/seed_api.php';
    $log = array_merge($log, $seedApi());
    // >>> api-seed

    $totalEmployees = (int) Database::value('SELECT COUNT(*) FROM employees');
    $log[] = 'Data organisasi, ' . $totalEmployees . ' karyawan, presensi, lembur, cuti, dan komponen gaji dibuat.';
    $log[] = 'Login demo: hr@asiaraya.co.id / Password123! (HR), finance@asiaraya.co.id (FIN), dimas.aditya@asiaraya.co.id (Karyawan)';

    return $log;
};
