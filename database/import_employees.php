<?php
/**
 * Import a source employee roster XLSX into the application database.
 *
 * The workbook is parsed at runtime; employee records and document URLs are
 * deliberately not copied into this source file or generated SQL. Use --apply
 * to write. A normal run is a read-only dry run.
 */
declare(strict_types=1);

use App\Core\Database;

const EMPLOYEE_IMPORT_PASSWORD = 'asiaraya@2027';

if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit("CLI only.\n");
}

function employeeImportUsage(): string
{
    return <<<TXT
Import roster karyawan XLSX ke database HRIS.

Pemakaian:
  php database/import_employees.php [--file=PATH]                 # dry-run (default)
  php database/import_employees.php --apply [--file=PATH]        # tulis data
  php database/import_employees.php --apply --update-existing     # perbarui field impor
  php database/import_employees.php --apply --activate-future-joiners

Berkas bawaan: database/employees-20261228.xlsx
Opsi --update-existing tidak mengganti password yang sudah ada.
Opsi --activate-future-joiners mengaktifkan akun dengan tanggal bergabung mendatang.

TXT;
}

function bootEmployeeImportDatabase(): void
{
    $appPath = dirname(__DIR__) . '/app';
    $config = require $appPath . '/config/config.php';
    date_default_timezone_set((string) ($config['timezone'] ?? 'Asia/Jakarta'));

    spl_autoload_register(static function (string $class) use ($appPath): void {
        $prefix = 'App\\';
        if (!str_starts_with($class, $prefix)) {
            return;
        }
        $file = $appPath . '/' . str_replace('\\', '/', substr($class, strlen($prefix))) . '.php';
        if (is_file($file)) {
            require $file;
        }
    });

    Database::boot($config);
}

function parseEmployeeImportOptions(array $argv): array
{
    $options = [
        'file' => null,
        'apply' => false,
        'dry_run' => false,
        'update_existing' => false,
        'activate_future_joiners' => false,
        'help' => false,
    ];

    for ($i = 1, $count = count($argv); $i < $count; $i++) {
        $arg = (string) $argv[$i];
        if ($arg === '--help' || $arg === '-h') {
            $options['help'] = true;
            continue;
        }
        if ($arg === '--apply') {
            $options['apply'] = true;
            continue;
        }
        if ($arg === '--dry-run') {
            $options['dry_run'] = true;
            continue;
        }
        if ($arg === '--update-existing') {
            $options['update_existing'] = true;
            continue;
        }
        if ($arg === '--activate-future-joiners') {
            $options['activate_future_joiners'] = true;
            continue;
        }
        if ($arg === '--file' && isset($argv[$i + 1])) {
            $options['file'] = (string) $argv[++$i];
            continue;
        }
        if (str_starts_with($arg, '--file=')) {
            $options['file'] = substr($arg, 7);
            continue;
        }
        throw new InvalidArgumentException('Opsi tidak dikenal: ' . $arg . '. Gunakan --help.');
    }

    if ($options['apply'] && $options['dry_run']) {
        throw new InvalidArgumentException('Pilih salah satu: --dry-run atau --apply.');
    }
    if (!$options['apply'] && ($options['update_existing'] || $options['activate_future_joiners'])) {
        throw new InvalidArgumentException('Opsi update/aktivasi hanya dapat dipakai bersama --apply.');
    }

    return $options;
}

final class EmployeeWorkbookImporter
{
    private const NS_MAIN = 'http://schemas.openxmlformats.org/spreadsheetml/2006/main';
    private const NS_OFFICE_REL = 'http://schemas.openxmlformats.org/officeDocument/2006/relationships';
    private const NS_PACKAGE_REL = 'http://schemas.openxmlformats.org/package/2006/relationships';

    private string $filePath;

    public function __construct(string $filePath)
    {
        $this->filePath = $filePath;
    }

    /** @return array<string, mixed> */
    public function load(): array
    {
        if (!is_file($this->filePath) || !is_readable($this->filePath)) {
            throw new RuntimeException('Berkas XLSX tidak ditemukan atau tidak dapat dibaca: ' . $this->filePath);
        }
        if (!class_exists(ZipArchive::class) || !function_exists('simplexml_load_string')) {
            throw new RuntimeException('Pembacaan XLSX memerlukan ekstensi PHP zip dan SimpleXML.');
        }

        $sheetRows = $this->readWorkbookRows();
        [$headerRowNumber, $header] = $this->findHeaderRow($sheetRows);
        $previousHeaderRow = $sheetRows[$headerRowNumber - 1] ?? [];
        $unitColumn = $this->findGroupedColumn($previousHeaderRow, 'Company Unit');
        $companyName = $this->normalizeCompanyName(trim((string) ($header[$unitColumn] ?? '')));
        if ($companyName === '') {
            throw new RuntimeException('Nama perusahaan tidak ditemukan pada header grup Company Unit.');
        }

        $columns = [
            'full_name' => $this->requiredColumn($header, 'Full Name'),
            'employee_code' => $this->requiredColumn($header, 'Employee ID'),
            'email' => $this->requiredColumn($header, 'Company Email'),
            'manager_name' => $this->optionalColumn($header, 'Direct Manager'),
            'manager_code' => $this->optionalColumn($header, 'Direct Manager ID'),
            'business_unit' => $unitColumn,
            'department' => $this->requiredColumn($header, 'Department'),
            'position' => $this->requiredColumn($header, 'Position'),
            'employment_status' => $this->requiredColumn($header, 'Employment Status'),
            'start_date' => $this->requiredColumn($header, 'Start Date'),
            'end_date' => $this->optionalColumn($header, 'End Date'),
            'basic_salary' => $this->requiredColumn($header, 'Basic Salary'),
            'phone' => $this->optionalColumn($header, 'Mobile Phone (WhatsApp)'),
            'address' => $this->optionalColumn($header, 'Residential Address'),
            'birth_date' => $this->optionalColumn($header, 'Birth Date'),
            'gender' => $this->optionalColumn($header, 'Gender'),
            'marital_status' => $this->optionalColumn($header, 'Marital Status'),
            'religion' => $this->optionalColumn($header, 'Religion'),
            'tax_status' => $this->optionalColumn($header, 'PTKP Status'),
            'bank_name' => $this->optionalColumn($header, 'Bank Name'),
            'bank_account_number' => $this->optionalColumn($header, 'Bank Account Number'),
            'bank_account_name' => $this->optionalColumn($header, 'Bank Account Holder'),
            'npwp' => $this->optionalColumn($header, 'NPWP'),
            'bpjs_kes_number' => $this->optionalColumn($header, 'No. BPJS Kesehatan'),
            'bpjs_kes_status' => $this->optionalColumn($header, 'BPJS Kesehatan'),
            'bpjs_tk_number' => $this->optionalColumn($header, 'BPJS Ketenagakerjaan Number'),
            'bpjs_tk_status' => $this->optionalColumn($header, 'BPJS Ketenagakerjaan'),
        ];
        $componentColumns = $this->componentColumns($header);

        $rows = [];
        $seenCodes = [];
        $seenEmails = [];
        $unitNames = [];
        $departmentNames = [];
        $positionGroups = [];
        $skippedBpjsDeductions = 0;
        $today = (new DateTimeImmutable('now', new DateTimeZone('Asia/Jakarta')))->format('Y-m-d');

        foreach ($sheetRows as $rowNumber => $cells) {
            if ($rowNumber <= $headerRowNumber) {
                continue;
            }
            $fullName = $this->cell($cells, $columns['full_name']);
            if ($fullName === '') {
                continue;
            }

            $employeeCode = $this->cell($cells, $columns['employee_code']);
            $email = strtolower($this->cell($cells, $columns['email']));
            $unitName = $this->cell($cells, $columns['business_unit']);
            $departmentName = $this->cell($cells, $columns['department']);
            $positionName = $this->cell($cells, $columns['position']);
            $employmentSource = strtolower($this->cell($cells, $columns['employment_status']));

            foreach ([
                'Full Name' => $fullName,
                'Employee ID' => $employeeCode,
                'Company Email' => $email,
                'Company Unit' => $unitName,
                'Department' => $departmentName,
                'Position' => $positionName,
                'Employment Status' => $employmentSource,
            ] as $label => $value) {
                if ($value === '') {
                    throw new RuntimeException('Baris ' . $rowNumber . ': kolom wajib ' . $label . ' kosong.');
                }
            }
            if (strlen($employeeCode) > 30) {
                throw new RuntimeException('Baris ' . $rowNumber . ': Employee ID melebihi batas 30 karakter.');
            }
            if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                throw new RuntimeException('Baris ' . $rowNumber . ': Company Email tidak valid.');
            }
            if (isset($seenCodes[strtolower($employeeCode)])) {
                throw new RuntimeException('Employee ID duplikat pada baris ' . $rowNumber . ' dan ' . $seenCodes[strtolower($employeeCode)] . '.');
            }
            if (isset($seenEmails[$email])) {
                throw new RuntimeException('Company Email duplikat pada baris ' . $rowNumber . ' dan ' . $seenEmails[$email] . '.');
            }
            $seenCodes[strtolower($employeeCode)] = $rowNumber;
            $seenEmails[$email] = $rowNumber;

            $employmentStatus = match ($employmentSource) {
                'contract', 'kontrak', 'pkwt' => 'PKWT',
                'permanent', 'tetap', 'pkwtt' => 'PKWTT',
                default => throw new RuntimeException('Baris ' . $rowNumber . ': Employment Status tidak dikenali.'),
            };
            $joinDate = $this->parseDate($this->cell($cells, $columns['start_date']), $rowNumber, 'Start Date');
            $contractEnd = $this->parseDate($this->cell($cells, $columns['end_date']), $rowNumber, 'End Date');
            if ($joinDate === null) {
                throw new RuntimeException('Baris ' . $rowNumber . ': Start Date wajib diisi.');
            }
            if ($employmentStatus === 'PKWT' && $contractEnd === null) {
                throw new RuntimeException('Baris ' . $rowNumber . ': kontrak PKWT tidak memiliki End Date.');
            }
            $joinDateText = $joinDate->format('Y-m-d');
            $contractEndText = $contractEnd?->format('Y-m-d');
            if ($contractEndText !== null && $contractEndText < $joinDateText) {
                throw new RuntimeException('Baris ' . $rowNumber . ': End Date lebih awal daripada Start Date.');
            }

            $basicSalary = $this->parseAmount($this->cell($cells, $columns['basic_salary']), $rowNumber, 'Basic Salary');
            if ($basicSalary === null || $basicSalary < 0) {
                throw new RuntimeException('Baris ' . $rowNumber . ': Basic Salary kosong atau negatif.');
            }

            $sourceId = $employeeCode;
            $row = [
                'source_row' => $rowNumber,
                'source_id' => $sourceId,
                'employee_code' => $employeeCode,
                'username' => $employeeCode,
                'full_name' => $fullName,
                'email' => $email,
                'manager_name' => $this->cell($cells, $columns['manager_name']),
                'manager_source_id' => $this->cell($cells, $columns['manager_code']),
                'business_unit' => $unitName,
                'department' => $departmentName,
                'position' => $positionName,
                'employment_status' => $employmentStatus,
                'join_date' => $joinDateText,
                'contract_start' => $joinDateText,
                'contract_end' => $employmentStatus === 'PKWT' ? $contractEndText : null,
                'flag' => $employmentStatus === 'PKWT' && $contractEndText !== null && $contractEndText < $today ? 'EXPIRED' : 'ACTIVE',
                'basic_salary' => round($basicSalary, 2),
                'phone' => $this->nullableCell($cells, $columns['phone']),
                'address' => $this->nullableCell($cells, $columns['address']),
                'birth_date' => $this->formatOptionalDate($cells, $columns['birth_date'], $rowNumber, 'Birth Date'),
                'gender' => $this->mapGender($this->cell($cells, $columns['gender'])),
                'marital_status' => $this->mapMaritalStatus($this->cell($cells, $columns['marital_status'])),
                'religion' => $this->mapReligion($this->cell($cells, $columns['religion'])),
                'tax_status' => $this->mapTaxStatus($this->cell($cells, $columns['tax_status']), $rowNumber),
                'bank_name' => $this->mapBankName($this->cell($cells, $columns['bank_name'])),
                'bank_account_number' => $this->nullableCell($cells, $columns['bank_account_number']),
                'bank_account_name' => $this->nullableCell($cells, $columns['bank_account_name']),
                'npwp' => $this->nullableCell($cells, $columns['npwp']),
                'bpjs_kes_number' => $this->nullableCell($cells, $columns['bpjs_kes_number']),
                'bpjs_kes_status' => $this->cell($cells, $columns['bpjs_kes_status']),
                'bpjs_tk_number' => $this->nullableCell($cells, $columns['bpjs_tk_number']),
                'bpjs_tk_status' => $this->cell($cells, $columns['bpjs_tk_status']),
                'components' => [],
            ];
            $row['manager_target_source_id'] = null;
            $row['manager_resolution'] = 'none';

            foreach ($componentColumns as $definition) {
                $componentName = $this->cell($cells, $definition['name_column']);
                $amountRaw = $this->cell($cells, $definition['amount_column']);
                $amount = $this->parseAmount($amountRaw, $rowNumber, $definition['label']);
                if ($componentName === '' && $amount !== null && $amount > 0) {
                    throw new RuntimeException('Baris ' . $rowNumber . ': nominal ' . $definition['label'] . ' tidak memiliki nama komponen.');
                }
                if ($componentName === '' || $amount === null || $amount <= 0) {
                    continue;
                }

                $kind = $definition['kind'];
                if ($this->textLength($componentName) > 120) {
                    throw new RuntimeException('Baris ' . $rowNumber . ': nama komponen gaji melebihi batas 120 karakter.');
                }
                if ($kind === 'DEDUCTION' && str_contains(strtolower($componentName), 'bpjs')) {
                    // PayrollModel already calculates BPJS from global policy; adding
                    // this manual deduction could charge the same contribution twice.
                    $skippedBpjsDeductions++;
                    continue;
                }
                $componentKey = $kind . '|' . $this->normalizeKey($componentName);
                if (!isset($row['components'][$componentKey])) {
                    $row['components'][$componentKey] = [
                        'key' => $componentKey,
                        'name' => $componentName,
                        'type' => $kind,
                        'amount' => 0.0,
                    ];
                }
                $row['components'][$componentKey]['amount'] += $amount;
            }

            $lengthLimits = [
                'full_name' => 150,
                'email' => 150,
                'business_unit' => 150,
                'department' => 150,
                'position' => 150,
                'phone' => 30,
                'address' => 255,
                'bank_name' => 80,
                'bank_account_name' => 150,
                'bank_account_number' => 50,
                'npwp' => 40,
            ];
            foreach ($lengthLimits as $field => $maxLength) {
                if ($this->textLength((string) ($row[$field] ?? '')) > $maxLength) {
                    throw new RuntimeException('Baris ' . $rowNumber . ': kolom ' . $field . ' melebihi batas aplikasi.');
                }
            }

            $rows[] = $row;
            $unitKey = $this->normalizeKey($unitName);
            $departmentKey = $unitKey . '|' . $this->normalizeKey($departmentName);
            $positionKey = $departmentKey . '|' . $this->normalizeKey($positionName);
            $unitNames[$unitKey] ??= $unitName;
            $departmentNames[$departmentKey] ??= ['unit' => $unitName, 'name' => $departmentName];
            $positionGroups[$positionKey] ??= [
                'unit' => $unitName,
                'department' => $departmentName,
                'name' => $positionName,
                'salaries' => [],
            ];
            $positionGroups[$positionKey]['salaries'][] = round($basicSalary, 2);
        }

        if ($rows === []) {
            throw new RuntimeException('Tidak ada baris data karyawan setelah header ditemukan.');
        }

        $this->resolveManagers($rows);
        $unitCount = count($unitNames);
        $departmentCount = count($departmentNames);
        $positionCount = count($positionGroups);
        $benefitAssignments = 0;
        $deductionAssignments = 0;
        $componentNames = [];
        $employmentCounts = [];
        $resolvedManagers = 0;
        $unresolvedManagers = 0;
        $managerNameMismatches = 0;

        foreach ($rows as $row) {
            foreach ($row['components'] as $component) {
                $componentNames[$component['key']] = $component;
                if ($component['type'] === 'BENEFIT') {
                    $benefitAssignments++;
                } else {
                    $deductionAssignments++;
                }
            }
            $employmentCounts[$row['employment_status']] = ($employmentCounts[$row['employment_status']] ?? 0) + 1;
            if ($row['manager_source_id'] !== '' || $row['manager_name'] !== '') {
                if ($row['manager_target_source_id'] !== null) {
                    $resolvedManagers++;
                } else {
                    $unresolvedManagers++;
                }
            }
            if ($row['manager_resolution'] === 'name-mismatch') {
                $managerNameMismatches++;
            }
        }
        $futureJoiners = 0;
        $bpjsActiveMemberships = 0;
        foreach ($rows as $row) {
            if ($row['join_date'] > $today) {
                $futureJoiners++;
            }
            foreach (['bpjs_kes_status', 'bpjs_tk_status'] as $statusField) {
                if (in_array(strtolower(trim((string) $row[$statusField])), ['active', 'aktif'], true)) {
                    $bpjsActiveMemberships++;
                }
            }
        }

        return [
            'company_name' => $companyName,
            'employees' => $rows,
            'unit_names' => $unitNames,
            'department_names' => $departmentNames,
            'position_groups' => $positionGroups,
            'components' => $componentNames,
            'summary' => [
                'employees' => count($rows),
                'business_units' => $unitCount,
                'departments' => $departmentCount,
                'positions' => $positionCount,
                'benefit_assignments' => $benefitAssignments,
                'other_deduction_assignments' => $deductionAssignments,
                'bpjs_deduction_rows_skipped' => $skippedBpjsDeductions,
                'bpjs_active_memberships_not_imported' => $bpjsActiveMemberships,
                'manager_links_resolved' => $resolvedManagers,
                'manager_links_unresolved' => $unresolvedManagers,
                'manager_name_mismatches' => $managerNameMismatches,
                'future_joiners' => $futureJoiners,
                'employment_statuses' => $employmentCounts,
                'salary_component_names' => count($componentNames),
            ],
        ];
    }

    /** @param array<string, mixed> $dataset */
    public function printSummary(array $dataset): void
    {
        $summary = $dataset['summary'];
        echo "Workbook valid; tidak menampilkan data pribadi.\n";
        echo 'Perusahaan: 1; unit usaha: ' . $summary['business_units']
            . '; departemen per unit: ' . $summary['departments']
            . '; posisi per departemen: ' . $summary['positions'] . ".\n";
        echo 'Karyawan: ' . $summary['employees'];
        if ($summary['employment_statuses']) {
            $statuses = [];
            foreach ($summary['employment_statuses'] as $status => $count) {
                $statuses[] = $status . ' ' . $count;
            }
            echo ' (' . implode(', ', $statuses) . ')';
        }
        echo "; atasan terhubung: " . $summary['manager_links_resolved']
            . ', belum cocok: ' . $summary['manager_links_unresolved'] . ".\n";
        echo 'Komponen gaji: ' . $summary['salary_component_names']
            . '; assignment tunjangan: ' . $summary['benefit_assignments']
            . '; potongan non-BPJS: ' . $summary['other_deduction_assignments'] . ".\n";
        echo 'Keanggotaan BPJS aktif di sumber: ' . $summary['bpjs_active_memberships_not_imported']
            . '; nomor BPJS tidak diimpor karena aplikasi mengatur iuran secara global.\n';
        if ($summary['bpjs_deduction_rows_skipped'] > 0) {
            echo 'Baris potongan BPJS dilewati: ' . $summary['bpjs_deduction_rows_skipped']
                . ' (mencegah potongan ganda dengan kalkulasi aplikasi).\n';
        }
        if ($summary['manager_name_mismatches'] > 0) {
            echo 'Peringatan: nama atasan berbeda dari Employee ID pada '
                . $summary['manager_name_mismatches'] . ' baris; relasi tetap mengikuti Employee ID.\n';
        }
        if ($summary['future_joiners'] > 0) {
            echo 'Tanggal bergabung di masa depan: ' . $summary['future_joiners']
                . ' akun. Aplikasi belum memiliki status prakerja; import --apply ditolak tanpa '
                . '--activate-future-joiners.\n';
        }
        echo "Role awal semua akun: KARYAWAN; password awal akan di-hash saat insert.\n";
    }

    /** @param array<string, mixed> $dataset @return array<string, int> */
    public function import(array $dataset, bool $updateExisting, bool $activateFutureJoiners): array
    {
        $requiredTables = [
            'companies', 'business_units', 'departments', 'positions', 'employees',
            'salary_components', 'employee_components',
        ];
        foreach ($requiredTables as $table) {
            if (!Database::tableExists($table)) {
                throw new RuntimeException('Tabel ' . $table . ' belum tersedia. Jalankan installer aplikasi terlebih dahulu.');
            }
        }

        if ($dataset['summary']['future_joiners'] > 0 && !$activateFutureJoiners) {
            throw new RuntimeException(
                'Ada ' . $dataset['summary']['future_joiners'] . ' tanggal bergabung di masa depan. '
                . 'Tinjau roster; jalankan ulang dengan --activate-future-joiners hanya jika akun tersebut memang harus aktif sekarang.'
            );
        }

        $now = date('Y-m-d H:i:s');
        return Database::transaction(function () use ($dataset, $updateExisting, $now): array {
            $stats = [
                'companies_created' => 0,
                'business_units_created' => 0,
                'departments_created' => 0,
                'positions_created' => 0,
                'employees_created' => 0,
                'employees_updated' => 0,
                'employees_skipped' => 0,
                'components_created' => 0,
                'assignments_created' => 0,
                'assignments_updated' => 0,
                'assignments_skipped' => 0,
            ];

            $companyId = $this->ensureCompany((string) $dataset['company_name'], $now, $stats);
            $unitIds = [];
            foreach ($dataset['unit_names'] as $unitKey => $unitName) {
                $unitIds[$unitKey] = $this->ensureBusinessUnit($companyId, $unitName, $now, $stats);
            }

            $departmentIds = [];
            foreach ($dataset['department_names'] as $departmentKey => $department) {
                $unitKey = $this->normalizeKey($department['unit']);
                $departmentIds[$departmentKey] = $this->ensureDepartment(
                    $unitIds[$unitKey],
                    $department['name'],
                    $now,
                    $stats
                );
            }

            $positionIds = [];
            foreach ($dataset['position_groups'] as $positionKey => $position) {
                $departmentKey = $this->normalizeKey($position['unit']) . '|' . $this->normalizeKey($position['department']);
                $positionIds[$positionKey] = $this->ensurePosition(
                    $departmentIds[$departmentKey],
                    $position,
                    $now,
                    $stats
                );
            }

            $componentIds = [];
            foreach ($dataset['components'] as $key => $component) {
                $componentIds[$key] = $this->ensureSalaryComponent($component, $now, $stats);
            }

            $employeeIds = [];
            $shouldSync = [];
            foreach ($dataset['employees'] as $employee) {
                $unitKey = $this->normalizeKey($employee['business_unit']);
                $departmentKey = $unitKey . '|' . $this->normalizeKey($employee['department']);
                $positionKey = $departmentKey . '|' . $this->normalizeKey($employee['position']);
                $payload = $this->employeePayload(
                    $employee,
                    $unitIds[$unitKey],
                    $departmentIds[$departmentKey],
                    $positionIds[$positionKey],
                    $now
                );

                $existing = $this->findEmployeeByCode($employee['employee_code']);
                $this->assertEmailAvailable($employee['email'], $existing['id'] ?? null);
                if ($existing !== null) {
                    $employeeId = (int) $existing['id'];
                    if ($updateExisting) {
                        // Roles, activity flag, and password are operational
                        // account controls, not fields the workbook can decide.
                        unset($payload['role'], $payload['flag']);
                        Database::update('employees', $payload, 'id = ?', [$employeeId]);
                        $stats['employees_updated']++;
                        $shouldSync[$employee['source_id']] = true;
                    } else {
                        $stats['employees_skipped']++;
                        $shouldSync[$employee['source_id']] = false;
                    }
                } else {
                    $payload['password_hash'] = password_hash(EMPLOYEE_IMPORT_PASSWORD, PASSWORD_DEFAULT);
                    $payload['created_at'] = $now;
                    $employeeId = Database::insert('employees', $payload);
                    $stats['employees_created']++;
                    $shouldSync[$employee['source_id']] = true;
                }
                $employeeIds[$employee['source_id']] = $employeeId;
            }

            foreach ($dataset['employees'] as $employee) {
                if (empty($shouldSync[$employee['source_id']])) {
                    continue;
                }
                $managerSourceId = $employee['manager_target_source_id'];
                if ($managerSourceId === null) {
                    // Keep an existing manual relation if the workbook's manager
                    // is blank or cannot be resolved; new rows remain unassigned.
                    if (!empty($employeeIds[$employee['source_id']])) {
                        $currentManager = Database::value(
                            'SELECT direct_manager_id FROM employees WHERE id = ?',
                            [$employeeIds[$employee['source_id']]]
                        );
                        if ($currentManager !== null) {
                            continue;
                        }
                    }
                }
                $managerId = $managerSourceId !== null ? ($employeeIds[$managerSourceId] ?? null) : null;
                if ($managerId !== null && $managerId === $employeeIds[$employee['source_id']]) {
                    throw new RuntimeException('Relasi atasan menunjuk ke karyawan yang sama; transaksi dibatalkan.');
                }
                Database::update('employees', [
                    'direct_manager_id' => $managerId,
                    'updated_at' => $now,
                ], 'id = ?', [$employeeIds[$employee['source_id']]]);
            }

            foreach ($dataset['employees'] as $employee) {
                if (empty($shouldSync[$employee['source_id']])) {
                    continue;
                }
                foreach ($employee['components'] as $componentKey => $component) {
                    $componentId = $componentIds[$componentKey] ?? null;
                    if (!$componentId) {
                        continue;
                    }
                    $employeeId = $employeeIds[$employee['source_id']];
                    $existingAssignment = Database::one(
                        'SELECT id FROM employee_components WHERE employee_id = ? AND component_id = ? ORDER BY is_active DESC, id DESC LIMIT 1',
                        [$employeeId, $componentId]
                    );
                    $assignment = [
                        'amount_override' => round((float) $component['amount'], 2),
                        'effective_date' => $employee['join_date'],
                        'end_date' => $employee['contract_end'],
                        'is_active' => 1,
                    ];
                    if ($existingAssignment !== null) {
                        if ($updateExisting) {
                            Database::update('employee_components', $assignment, 'id = ?', [(int) $existingAssignment['id']]);
                            $stats['assignments_updated']++;
                        } else {
                            $stats['assignments_skipped']++;
                        }
                        continue;
                    }
                    Database::insert('employee_components', $assignment + [
                        'employee_id' => $employeeId,
                        'component_id' => $componentId,
                        'created_at' => $now,
                    ]);
                    $stats['assignments_created']++;
                }
            }

            return $stats;
        });
    }

    /** @param array<int, array<int, string>> $sheetRows @return array{0:int,1:array<int,string>} */
    private function findHeaderRow(array $sheetRows): array
    {
        foreach ($sheetRows as $rowNumber => $cells) {
            $values = array_map(static fn ($value): string => trim((string) $value), $cells);
            if (in_array('Full Name', $values, true)
                && in_array('Employee ID', $values, true)
                && in_array('Company Email', $values, true)) {
                return [$rowNumber, $cells];
            }
        }
        throw new RuntimeException('Header XLSX tidak ditemukan (Full Name, Employee ID, Company Email).');
    }

    /** @param array<int, string> $groupRow */
    private function findGroupedColumn(array $groupRow, string $label): int
    {
        $matches = [];
        foreach ($groupRow as $column => $value) {
            if (strcasecmp(trim((string) $value), $label) === 0) {
                $matches[] = (int) $column;
            }
        }
        if (count($matches) !== 1) {
            throw new RuntimeException('Kolom grup ' . $label . ' tidak ditemukan atau tidak unik.');
        }
        return $matches[0];
    }

    /** @param array<int, string> $header */
    private function requiredColumn(array $header, string $label): int
    {
        $column = $this->optionalColumn($header, $label);
        if ($column === null) {
            throw new RuntimeException('Kolom wajib XLSX tidak ditemukan: ' . $label . '.');
        }
        return $column;
    }

    /** @param array<int, string> $header */
    private function optionalColumn(array $header, string $label): ?int
    {
        $matches = [];
        foreach ($header as $column => $value) {
            if (strcasecmp(trim((string) $value), $label) === 0) {
                $matches[] = (int) $column;
            }
        }
        if (count($matches) > 1) {
            throw new RuntimeException('Kolom XLSX tidak unik: ' . $label . '.');
        }
        return $matches[0] ?? null;
    }

    /** @param array<int, string> $header @return array<int, array<string, mixed>> */
    private function componentColumns(array $header): array
    {
        $definitions = [];
        foreach ($header as $column => $label) {
            $label = trim((string) $label);
            if (preg_match('/^Additional Benefit\s+\d+$/i', $label)) {
                $kind = 'BENEFIT';
            } elseif (preg_match('/^Additional Deduction\s+\d+$/i', $label)) {
                $kind = 'DEDUCTION';
            } else {
                continue;
            }

            $amountColumn = $this->columnNameToIndex($this->columnIndexToName((int) $column + 1));
            $amountLabel = trim((string) ($header[$amountColumn] ?? ''));
            if (!preg_match('/^Amount\s+\d+$/i', $amountLabel)) {
                throw new RuntimeException('Kolom nominal untuk ' . $label . ' tidak ditemukan.');
            }
            $definitions[] = [
                'name_column' => (int) $column,
                'amount_column' => $amountColumn,
                'kind' => $kind,
                'label' => $label,
            ];
        }
        return $definitions;
    }

    /** @param array<int, array<int, string>> $sheetRows @return array<int, array<int, string>> */
    private function readWorkbookRows(): array
    {
        $zip = new ZipArchive();
        if ($zip->open($this->filePath) !== true) {
            throw new RuntimeException('Berkas tidak dapat dibuka sebagai XLSX.');
        }

        try {
            $workbook = $this->readXml($zip, 'xl/workbook.xml');
            $workbook->registerXPathNamespace('x', self::NS_MAIN);
            $sheets = $workbook->xpath('/x:workbook/x:sheets/x:sheet') ?: [];
            if ($sheets === []) {
                throw new RuntimeException('Workbook XLSX tidak memiliki worksheet.');
            }
            $sheetRelAttributes = $sheets[0]->attributes(self::NS_OFFICE_REL);
            $relationshipId = (string) ($sheetRelAttributes['id'] ?? '');
            if ($relationshipId === '') {
                throw new RuntimeException('Worksheet XLSX tidak memiliki relasi yang valid.');
            }

            $relationships = $this->readXml($zip, 'xl/_rels/workbook.xml.rels');
            $relationships->registerXPathNamespace('p', self::NS_PACKAGE_REL);
            $relationshipNodes = $relationships->xpath('/p:Relationships/p:Relationship') ?: [];
            $target = '';
            foreach ($relationshipNodes as $relationship) {
                $attributes = $relationship->attributes();
                if ((string) ($attributes['Id'] ?? '') === $relationshipId) {
                    if (strcasecmp((string) ($attributes['TargetMode'] ?? ''), 'External') === 0) {
                        throw new RuntimeException('Worksheet eksternal tidak didukung.');
                    }
                    $target = (string) ($attributes['Target'] ?? '');
                    break;
                }
            }
            if ($target === '') {
                throw new RuntimeException('Target worksheet XLSX tidak ditemukan.');
            }
            $sheetPath = $this->normalizeZipTarget($target);

            $sharedStrings = [];
            if ($zip->locateName('xl/sharedStrings.xml') !== false) {
                $sharedXml = $this->readXml($zip, 'xl/sharedStrings.xml');
                $sharedXml->registerXPathNamespace('x', self::NS_MAIN);
                foreach ($sharedXml->xpath('/x:sst/x:si') ?: [] as $item) {
                    $item->registerXPathNamespace('x', self::NS_MAIN);
                    $textParts = $item->xpath('.//x:t') ?: [];
                    $text = '';
                    foreach ($textParts as $part) {
                        $text .= (string) $part;
                    }
                    $sharedStrings[] = $text;
                }
            }

            $sheet = $this->readXml($zip, $sheetPath);
            $sheet->registerXPathNamespace('x', self::NS_MAIN);
            $rowNodes = $sheet->xpath('/x:worksheet/x:sheetData/x:row') ?: [];
            $rows = [];
            $nextRow = 1;
            foreach ($rowNodes as $rowNode) {
                $rowNode->registerXPathNamespace('x', self::NS_MAIN);
                $rowAttributes = $rowNode->attributes();
                $rowNumber = isset($rowAttributes['r']) ? (int) $rowAttributes['r'] : $nextRow;
                $nextRow = $rowNumber + 1;
                $cells = [];
                foreach ($rowNode->xpath('./x:c') ?: [] as $cellNode) {
                    $cellNode->registerXPathNamespace('x', self::NS_MAIN);
                    $cellAttributes = $cellNode->attributes();
                    $reference = (string) ($cellAttributes['r'] ?? '');
                    if (!preg_match('/^([A-Z]+)\d+$/i', $reference, $match)) {
                        continue;
                    }
                    $column = $this->columnNameToIndex(strtoupper($match[1]));
                    $type = (string) ($cellAttributes['t'] ?? '');
                    if ($type === 'inlineStr') {
                        $textParts = $cellNode->xpath('./x:is//x:t') ?: [];
                        $value = '';
                        foreach ($textParts as $part) {
                            $value .= (string) $part;
                        }
                    } else {
                        $valueNodes = $cellNode->xpath('./x:v') ?: [];
                        $value = isset($valueNodes[0]) ? (string) $valueNodes[0] : '';
                        if ($type === 's' && $value !== '') {
                            $sharedIndex = (int) $value;
                            if (!array_key_exists($sharedIndex, $sharedStrings)) {
                                throw new RuntimeException('Indeks shared string tidak valid pada worksheet.');
                            }
                            $value = $sharedStrings[$sharedIndex];
                        }
                    }
                    $cells[$column] = trim($value);
                }
                $rows[$rowNumber] = $cells;
            }
            ksort($rows);
            return $rows;
        } finally {
            $zip->close();
        }
    }

    private function readXml(ZipArchive $zip, string $entry): SimpleXMLElement
    {
        $contents = $zip->getFromName($entry);
        if ($contents === false) {
            throw new RuntimeException('Berkas XLSX tidak memiliki bagian ' . $entry . '.');
        }
        $previousErrorMode = libxml_use_internal_errors(true);
        $xml = @simplexml_load_string($contents, SimpleXMLElement::class, LIBXML_NONET | LIBXML_NOCDATA);
        libxml_clear_errors();
        libxml_use_internal_errors($previousErrorMode);
        if (!$xml instanceof SimpleXMLElement) {
            throw new RuntimeException('XML XLSX tidak valid pada bagian ' . $entry . '.');
        }
        return $xml;
    }

    private function normalizeZipTarget(string $target): string
    {
        $target = str_replace('\\', '/', trim($target));
        $parts = explode('/', str_starts_with($target, '/') ? ltrim($target, '/') : 'xl/' . $target);
        $stack = [];
        foreach ($parts as $part) {
            if ($part === '' || $part === '.') {
                continue;
            }
            if ($part === '..') {
                if ($stack === []) {
                    throw new RuntimeException('Path worksheet XLSX tidak valid.');
                }
                array_pop($stack);
                continue;
            }
            $stack[] = $part;
        }
        $path = implode('/', $stack);
        if (!str_starts_with($path, 'xl/')) {
            throw new RuntimeException('Path worksheet XLSX berada di luar direktori workbook.');
        }
        return $path;
    }

    private function columnNameToIndex(string $column): int
    {
        $number = 0;
        foreach (str_split(strtoupper($column)) as $letter) {
            $number = ($number * 26) + ord($letter) - 64;
        }
        return $number;
    }

    private function columnIndexToName(int $number): string
    {
        $name = '';
        while ($number > 0) {
            $remainder = ($number - 1) % 26;
            $name = chr(65 + $remainder) . $name;
            $number = intdiv($number - 1, 26);
        }
        return $name;
    }

    /** @param array<int, string> $cells */
    private function cell(array $cells, ?int $column): string
    {
        return $column === null ? '' : trim((string) ($cells[$column] ?? ''));
    }

    /** @param array<int, string> $cells */
    private function nullableCell(array $cells, ?int $column): ?string
    {
        $value = $this->cell($cells, $column);
        return $value === '' ? null : $value;
    }

    private function parseDate(string $value, int $rowNumber, string $label): ?DateTimeImmutable
    {
        $value = trim($value);
        if ($value === '') {
            return null;
        }
        if (is_numeric($value)) {
            $serial = (float) $value;
            if ($serial < 1 || $serial > 300000) {
                throw new RuntimeException('Baris ' . $rowNumber . ': ' . $label . ' tidak valid.');
            }
            $wholeDays = (int) floor($serial);
            return (new DateTimeImmutable('1899-12-30'))->modify('+' . $wholeDays . ' days');
        }
        foreach (['!Y-m-d', '!d/m/Y', '!m/d/Y', '!d-m-Y'] as $format) {
            $date = DateTimeImmutable::createFromFormat($format, $value);
            $errors = DateTimeImmutable::getLastErrors();
            if ($date !== false && ($errors === false || ($errors['warning_count'] === 0 && $errors['error_count'] === 0))) {
                return $date;
            }
        }
        throw new RuntimeException('Baris ' . $rowNumber . ': ' . $label . ' tidak dapat dibaca sebagai tanggal.');
    }

    /** @param array<int, string> $cells */
    private function formatOptionalDate(array $cells, ?int $column, int $rowNumber, string $label): ?string
    {
        $date = $this->parseDate($this->cell($cells, $column), $rowNumber, $label);
        return $date?->format('Y-m-d');
    }

    private function parseAmount(string $value, int $rowNumber, string $label): ?float
    {
        $value = trim($value);
        if ($value === '') {
            return null;
        }
        if (is_numeric($value)) {
            return (float) $value;
        }

        $value = str_ireplace(['rp', 'idr', ' '], '', $value);
        $value = preg_replace('/[^0-9,.\-]/', '', $value) ?? '';
        if ($value === '' || !preg_match('/^-?[0-9.,]+$/', $value)) {
            throw new RuntimeException('Baris ' . $rowNumber . ': ' . $label . ' bukan angka yang valid.');
        }
        $comma = strrpos($value, ',');
        $dot = strrpos($value, '.');
        if ($comma !== false && $dot !== false) {
            if ($comma > $dot) {
                $value = str_replace('.', '', $value);
                $value = str_replace(',', '.', $value);
            } else {
                $value = str_replace(',', '', $value);
            }
        } elseif ($comma !== false) {
            $digitsAfter = strlen($value) - $comma - 1;
            $value = $digitsAfter > 0 && $digitsAfter <= 2
                ? str_replace(',', '.', $value)
                : str_replace(',', '', $value);
        } elseif ($dot !== false && substr_count($value, '.') > 1) {
            $value = str_replace('.', '', $value);
        }
        if (!is_numeric($value)) {
            throw new RuntimeException('Baris ' . $rowNumber . ': ' . $label . ' bukan angka yang valid.');
        }
        return (float) $value;
    }

    private function normalizeCompanyName(string $name): string
    {
        if (preg_match('/^pt\s+asia\s+raya\s+group$/i', $name)) {
            return 'PT Asia Raya Group';
        }
        return $name;
    }

    private function textLength(string $value): int
    {
        return function_exists('mb_strlen') ? mb_strlen($value, 'UTF-8') : strlen($value);
    }

    private function normalizeKey(string $value): string
    {
        $value = preg_replace('/\s+/u', ' ', trim($value)) ?? trim($value);
        return function_exists('mb_strtolower') ? mb_strtolower($value, 'UTF-8') : strtolower($value);
    }

    private function mapGender(string $value): ?string
    {
        return match (strtolower(trim($value))) {
            'male', 'laki-laki', 'laki laki', 'pria' => 'Laki-laki',
            'female', 'perempuan', 'wanita' => 'Perempuan',
            default => null,
        };
    }

    private function mapMaritalStatus(string $value): ?string
    {
        return match (strtolower(trim($value))) {
            'single', 'belum menikah', 'unmarried' => 'Belum Menikah',
            'married', 'menikah' => 'Menikah',
            'divorced', 'cerai' => 'Cerai',
            default => null,
        };
    }

    private function mapReligion(string $value): ?string
    {
        return match (strtolower(trim($value))) {
            'islam' => 'Islam',
            'christian', 'christianity', 'kristen' => 'Kristen',
            'catholic', 'katolik' => 'Katolik',
            'hindu' => 'Hindu',
            'buddhist', 'buddha' => 'Buddha',
            'confucian', 'konghucu' => 'Konghucu',
            default => null,
        };
    }

    private function mapTaxStatus(string $value, int $rowNumber): string
    {
        $value = strtoupper(str_replace(' ', '', trim($value)));
        if ($value === '') {
            return 'TK/0';
        }
        if (!in_array($value, ['TK/0', 'TK/1', 'TK/2', 'TK/3', 'K/0', 'K/1', 'K/2', 'K/3'], true)) {
            throw new RuntimeException('Baris ' . $rowNumber . ': PTKP Status tidak dikenal.');
        }
        return $value;
    }

    private function mapBankName(string $value): ?string
    {
        $value = trim($value);
        if ($value === '') {
            return null;
        }
        return match (strtolower($value)) {
            'bank_bni', 'bni' => 'BNI',
            'bank_mandiri', 'mandiri' => 'Bank Mandiri',
            'bank_seabank', 'seabank' => 'SeaBank',
            'bca' => 'BCA',
            'bri' => 'BRI',
            default => str_replace('_', ' ', $value),
        };
    }

    /** @param array<int, array<string, mixed>> $rows */
    private function resolveManagers(array &$rows): void
    {
        $exactIds = [];
        $normalizedIds = [];
        $nameIndexes = [];
        foreach ($rows as $index => $row) {
            $exactIds[$row['source_id']] = $index;
            $normalized = $this->normalizeSourceId($row['source_id']);
            $normalizedIds[$normalized] ??= [];
            $normalizedIds[$normalized][] = $index;
            $nameKey = $this->normalizeKey($row['full_name']);
            $nameIndexes[$nameKey] ??= [];
            $nameIndexes[$nameKey][] = $index;
        }

        foreach ($rows as &$row) {
            $managerCode = trim((string) $row['manager_source_id']);
            if ($managerCode === '' && trim((string) $row['manager_name']) === '') {
                continue;
            }

            $managerIndex = null;
            if ($managerCode !== '' && isset($exactIds[$managerCode])) {
                $managerIndex = $exactIds[$managerCode];
            } elseif ($managerCode !== '') {
                $normalized = $this->normalizeSourceId($managerCode);
                if (isset($normalizedIds[$normalized]) && count($normalizedIds[$normalized]) === 1) {
                    $managerIndex = $normalizedIds[$normalized][0];
                }
            }
            if ($managerIndex === null && trim((string) $row['manager_name']) !== '') {
                $nameKey = $this->normalizeKey((string) $row['manager_name']);
                if (isset($nameIndexes[$nameKey]) && count($nameIndexes[$nameKey]) === 1) {
                    $managerIndex = $nameIndexes[$nameKey][0];
                    $row['manager_resolution'] = 'name-fallback';
                }
            }
            if ($managerIndex === null) {
                $row['manager_resolution'] = 'unresolved';
                continue;
            }
            if ($managerIndex === $exactIds[$row['source_id']]) {
                $row['manager_resolution'] = 'self-reference';
                $row['manager_target_source_id'] = null;
                continue;
            }

            $row['manager_target_source_id'] = $rows[$managerIndex]['source_id'];
            $row['manager_resolution'] = $row['manager_resolution'] === 'name-fallback' ? 'name-fallback' : 'id';
            if ($managerCode !== '' && trim((string) $row['manager_name']) !== ''
                && $this->normalizeKey((string) $row['manager_name']) !== $this->normalizeKey($rows[$managerIndex]['full_name'])) {
                $row['manager_resolution'] = 'name-mismatch';
            }
        }
        unset($row);
    }

    private function normalizeSourceId(string $value): string
    {
        $value = trim($value);
        if ($value !== '' && ctype_digit($value)) {
            $normalized = ltrim($value, '0');
            return $normalized === '' ? '0' : $normalized;
        }
        return $this->normalizeKey($value);
    }

    private function ensureCompany(string $companyName, string $now, array &$stats): int
    {
        $key = $this->normalizeKey($companyName);
        $rows = Database::all(
            'SELECT id FROM companies WHERE LOWER(TRIM(name)) = ? OR LOWER(TRIM(COALESCE(legal_name, \'\'))) = ?',
            [$key, $key]
        );
        $ids = array_values(array_unique(array_map(static fn ($row): int => (int) $row['id'], $rows)));
        if (count($ids) > 1) {
            throw new RuntimeException('Ada lebih dari satu perusahaan yang cocok dengan workbook; rapikan data organisasi terlebih dahulu.');
        }
        if ($ids !== []) {
            return $ids[0];
        }
        $id = Database::insert('companies', [
            'name' => $companyName,
            'legal_name' => $companyName,
            'timezone' => 'Asia/Jakarta',
            'created_at' => $now,
            'updated_at' => $now,
        ]);
        $stats['companies_created']++;
        return $id;
    }

    private function ensureBusinessUnit(int $companyId, string $name, string $now, array &$stats): int
    {
        $matches = Database::all(
            'SELECT id FROM business_units WHERE company_id = ? AND LOWER(TRIM(name)) = ?',
            [$companyId, $this->normalizeKey($name)]
        );
        if (count($matches) > 1) {
            throw new RuntimeException('Nama business unit cocok ke lebih dari satu baris; rapikan data organisasi terlebih dahulu.');
        }
        if ($matches !== []) {
            return (int) $matches[0]['id'];
        }

        $code = $this->uniqueCode('business_units', $this->codeBase($name, 10, 'UNIT'), 10, '');
        $id = Database::insert('business_units', [
            'company_id' => $companyId,
            'code' => $code,
            'name' => $name,
            'type' => null,
            'address' => null,
            'city' => null,
            'geofence_radius' => 50,
            'payroll_cutoff_day' => 25,
            'payroll_pay_day' => 28,
            'timezone' => 'Asia/Jakarta',
            'is_active' => 1,
            'created_at' => $now,
            'updated_at' => $now,
        ]);
        $stats['business_units_created']++;
        return $id;
    }

    private function ensureDepartment(int $unitId, string $name, string $now, array &$stats): int
    {
        $matches = Database::all(
            'SELECT id FROM departments WHERE business_unit_id = ? AND LOWER(TRIM(name)) = ?',
            [$unitId, $this->normalizeKey($name)]
        );
        if (count($matches) > 1) {
            throw new RuntimeException('Nama departemen cocok ke lebih dari satu baris; rapikan data organisasi terlebih dahulu.');
        }
        if ($matches !== []) {
            return (int) $matches[0]['id'];
        }

        $base = $this->codeBase($name, 10, 'DEPT');
        $code = $this->uniqueDepartmentCode($unitId, $base);
        $id = Database::insert('departments', [
            'business_unit_id' => $unitId,
            'code' => $code,
            'name' => $name,
            'is_active' => 1,
            'created_at' => $now,
            'updated_at' => $now,
        ]);
        $stats['departments_created']++;
        return $id;
    }

    /** @param array<string, mixed> $position */
    private function ensurePosition(int $departmentId, array $position, string $now, array &$stats): int
    {
        $matches = Database::all(
            'SELECT id FROM positions WHERE department_id = ? AND LOWER(TRIM(name)) = ?',
            [$departmentId, $this->normalizeKey((string) $position['name'])]
        );
        if (count($matches) > 1) {
            throw new RuntimeException('Nama posisi cocok ke lebih dari satu baris; rapikan data organisasi terlebih dahulu.');
        }
        if ($matches !== []) {
            return (int) $matches[0]['id'];
        }

        $salary = $this->median(array_map('floatval', $position['salaries']));
        $seed = implode('|', [
            $this->normalizeKey((string) $position['unit']),
            $this->normalizeKey((string) $position['department']),
            $this->normalizeKey((string) $position['name']),
        ]);
        $code = 'IMP-' . strtoupper(substr(hash('sha256', $seed), 0, 10));
        $code = $this->uniqueCode('positions', $code, 15, $seed);
        $id = Database::insert('positions', [
            'department_id' => $departmentId,
            'code' => $code,
            'name' => $position['name'],
            'level' => null,
            'basic_salary' => $salary,
            'is_active' => 1,
            'created_at' => $now,
            'updated_at' => $now,
        ]);
        $stats['positions_created']++;
        return $id;
    }

    /** @param array<string, mixed> $component */
    private function ensureSalaryComponent(array $component, string $now, array &$stats): int
    {
        $componentName = trim((string) $component['name']);
        $type = (string) $component['type'];
        $normalized = $this->normalizeKey($componentName);
        $existingByName = Database::all(
            'SELECT id, type FROM salary_components WHERE LOWER(TRIM(name)) = ? AND UPPER(type) = ?',
            [$normalized, $type]
        );
        if (count($existingByName) > 1) {
            throw new RuntimeException('Komponen gaji bernama sama muncul lebih dari sekali; rapikan master komponen terlebih dahulu.');
        }
        if ($existingByName !== []) {
            return (int) $existingByName[0]['id'];
        }

        $prefix = $type === 'BENEFIT' ? 'IMP_BEN_' : 'IMP_DED_';
        $base = $prefix . strtoupper(substr(hash('sha256', $type . '|' . $normalized), 0, 18));
        $code = $this->uniqueCode('salary_components', $base, 30, $type . '|' . $normalized);
        $sortOrder = (int) Database::value('SELECT COALESCE(MAX(sort_order), 0) FROM salary_components', [], 0) + 1;
        $id = Database::insert('salary_components', [
            'code' => $code,
            'name' => $componentName,
            'type' => $type,
            'calc_type' => 'FIXED',
            'amount' => 0,
            'percent_base' => 'BASIC',
            'taxable' => 1,
            'bpjs_base' => 0,
            'apply_default' => 0,
            'sort_order' => $sortOrder,
            'is_active' => 1,
            'created_at' => $now,
            'updated_at' => $now,
        ]);
        $stats['components_created']++;
        return $id;
    }

    /** @param array<string, mixed> $employee */
    private function employeePayload(array $employee, int $unitId, int $departmentId, int $positionId, string $now): array
    {
        $payload = [
            'employee_code' => $employee['employee_code'],
            'username' => $employee['username'],
            'full_name' => $employee['full_name'],
            'nickname' => null,
            'email' => $employee['email'],
            'phone' => $employee['phone'],
            'address' => $employee['address'],
            'birth_date' => $employee['birth_date'],
            'gender' => $employee['gender'],
            'marital_status' => $employee['marital_status'],
            'religion' => $employee['religion'],
            'role' => 'KARYAWAN',
            'business_unit_id' => $unitId,
            'department_id' => $departmentId,
            'position_id' => $positionId,
            'basic_salary' => $employee['basic_salary'],
            'employment_status' => $employee['employment_status'],
            'contract_start' => $employee['contract_start'],
            'contract_end' => $employee['contract_end'],
            'join_date' => $employee['join_date'],
            'flag' => $employee['flag'],
            'bank_name' => $employee['bank_name'],
            'bank_account_name' => $employee['bank_account_name'],
            'bank_account_number' => $employee['bank_account_number'],
            'npwp' => $employee['npwp'],
            'tax_status' => $employee['tax_status'],
            'updated_at' => $now,
        ];

        // The app has no employee-level BPJS membership flag; PayrollModel
        // computes statutory contributions from global settings. Do not promote
        // a source membership number to active coverage during roster import.
        return $payload;
    }

    private function findEmployeeByCode(string $employeeCode): ?array
    {
        $matches = Database::all(
            'SELECT id, employee_code FROM employees WHERE LOWER(employee_code) = ?',
            [strtolower($employeeCode)]
        );
        if (count($matches) > 1) {
            throw new RuntimeException('Employee ID cocok ke lebih dari satu akun; rapikan master karyawan terlebih dahulu.');
        }
        return $matches[0] ?? null;
    }

    private function assertEmailAvailable(string $email, ?int $employeeId): void
    {
        $matches = Database::all(
            'SELECT id FROM employees WHERE LOWER(email) = ?',
            [strtolower($email)]
        );
        foreach ($matches as $match) {
            if ($employeeId === null || (int) $match['id'] !== $employeeId) {
                throw new RuntimeException('Company Email pada workbook sudah digunakan oleh Employee ID lain di database.');
            }
        }
    }

    private function codeBase(string $name, int $maxLength, string $fallback): string
    {
        $ascii = function_exists('iconv') ? @iconv('UTF-8', 'ASCII//TRANSLIT//IGNORE', $name) : $name;
        $ascii = $ascii === false ? $name : $ascii;
        $code = strtoupper(preg_replace('/[^A-Z0-9]/i', '', $ascii) ?? '');
        if ($code === '') {
            $code = $fallback;
        }
        return substr($code, 0, $maxLength);
    }

    private function uniqueCode(string $table, string $base, int $maxLength, string $seed): string
    {
        $code = substr($base, 0, $maxLength);
        $suffix = 2;
        while (Database::value('SELECT id FROM ' . $table . ' WHERE UPPER(code) = UPPER(?)', [$code]) !== null) {
            $tail = (string) $suffix++;
            $code = substr($base, 0, max(1, $maxLength - strlen($tail))) . $tail;
            if ($suffix > 9999) {
                $code = substr($base, 0, max(1, $maxLength - 6)) . strtoupper(substr(hash('sha256', $seed . $suffix), 0, 6));
                if (Database::value('SELECT id FROM ' . $table . ' WHERE UPPER(code) = UPPER(?)', [$code]) === null) {
                    break;
                }
            }
        }
        return $code;
    }

    private function uniqueDepartmentCode(int $unitId, string $base): string
    {
        $code = substr($base, 0, 10);
        $suffix = 2;
        while (Database::value(
            'SELECT id FROM departments WHERE business_unit_id = ? AND UPPER(code) = UPPER(?)',
            [$unitId, $code]
        ) !== null) {
            $tail = (string) $suffix++;
            $code = substr($base, 0, max(1, 10 - strlen($tail))) . $tail;
        }
        return $code;
    }

    /** @param array<int, float> $values */
    private function median(array $values): float
    {
        if ($values === []) {
            return 0.0;
        }
        sort($values, SORT_NUMERIC);
        $middle = intdiv(count($values), 2);
        if (count($values) % 2 === 1) {
            return round((float) $values[$middle], 2);
        }
        return round(((float) $values[$middle - 1] + (float) $values[$middle]) / 2, 2);
    }
}

try {
    $options = parseEmployeeImportOptions($argv);
    if ($options['help']) {
        echo employeeImportUsage();
        exit(0);
    }

    $filePath = $options['file'] ?? (__DIR__ . '/employees-20261228.xlsx');
    $importer = new EmployeeWorkbookImporter($filePath);
    $dataset = $importer->load();
    $importer->printSummary($dataset);

    if (!$options['apply']) {
        echo "DRY-RUN: tidak ada perubahan database. Gunakan --apply setelah meninjau ringkasan.\n";
        exit(0);
    }

    bootEmployeeImportDatabase();
    $result = $importer->import(
        $dataset,
        (bool) $options['update_existing'],
        (bool) $options['activate_future_joiners']
    );
    echo "Import selesai dalam satu transaksi.\n";
    foreach ($result as $label => $count) {
        echo str_replace('_', ' ', $label) . ': ' . $count . "\n";
    }
} catch (Throwable $exception) {
    fwrite(STDERR, 'Import gagal; perubahan database dibatalkan bila transaksi sudah dimulai. ' . $exception->getMessage() . "\n");
    exit(1);
}
