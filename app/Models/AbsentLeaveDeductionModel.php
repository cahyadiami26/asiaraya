<?php
declare(strict_types=1);

namespace App\Models;

use App\Core\Database;
use App\Core\Settings;

/**
 * Tracks the leave-balance debit attached to an ABSENT attendance row.
 * The ledger makes automatic deductions idempotent and allows a correction
 * from ABSENT to PRESENT/LEAVE to return the exact amount originally debited.
 */
final class AbsentLeaveDeductionModel
{
    /** Apply the current alpha policy once for an attendance row. */
    public function apply(int $attendanceId, int $employeeId, string $workDate): float
    {
        if ($attendanceId <= 0 || $employeeId <= 0
            || !Settings::bool('attendance_absent_deduction_enabled', false)) {
            return 0.0;
        }

        $leaveTypeId = Settings::int('attendance_absent_leave_type_id', 0);
        $configuredDays = round(Settings::float('attendance_absent_leave_days', 1.0), 1);
        if ($leaveTypeId <= 0 || $configuredDays <= 0) {
            return 0.0;
        }

        $type = Database::one(
            'SELECT id, quota_days, is_active FROM leave_types WHERE id = ?',
            [$leaveTypeId]
        );
        // Jenis tanpa jatah saldo (quota 0) tidak mempunyai saldo yang bisa dipotong.
        if (!$type || (int) $type['is_active'] !== 1 || (float) $type['quota_days'] <= 0) {
            return 0.0;
        }

        $existing = Database::one(
            'SELECT * FROM attendance_absent_leave_deductions WHERE attendance_id = ?',
            [$attendanceId]
        );
        if ($existing && (string) $existing['status'] === 'APPLIED') {
            return 0.0;
        }

        $timestamp = strtotime($workDate);
        if ($timestamp === false) {
            return 0.0;
        }
        $year = (int) date('Y', $timestamp);
        $leave = new LeaveModel();
        $balance = $leave->ensureBalance($employeeId, $leaveTypeId, $year, (float) $type['quota_days']);

        // Ikuti kebijakan cuti yang sudah ada: jangan membuat saldo minus kecuali diizinkan.
        $daysToDeduct = $configuredDays;
        if (!Settings::bool('leave_allow_negative', false)) {
            $available = max(0.0, (float) $balance['quota'] + (float) $balance['carry'] - (float) $balance['used']);
            $daysToDeduct = min($configuredDays, round($available, 1));
        }

        $now = date('Y-m-d H:i:s');
        Database::update('leave_balances', [
            'used'       => round((float) $balance['used'] + $daysToDeduct, 1),
            'updated_at' => $now,
        ], 'id = ?', [(int) $balance['id']]);

        $ledger = [
            'employee_id'   => $employeeId,
            'leave_type_id' => $leaveTypeId,
            'period_year'   => $year,
            'days'          => $daysToDeduct,
            'status'        => 'APPLIED',
            'updated_at'    => $now,
        ];
        if ($existing) {
            Database::update('attendance_absent_leave_deductions', $ledger, 'id = ?', [(int) $existing['id']]);
        } else {
            Database::insert('attendance_absent_leave_deductions', $ledger + [
                'attendance_id' => $attendanceId,
                'created_at'    => $now,
            ]);
        }

        return $daysToDeduct;
    }

    /** Return the exact alpha debit if an ABSENT row is corrected. */
    public function revert(int $attendanceId): float
    {
        if ($attendanceId <= 0) {
            return 0.0;
        }

        $deduction = Database::one(
            'SELECT * FROM attendance_absent_leave_deductions WHERE attendance_id = ?',
            [$attendanceId]
        );
        if (!$deduction || (string) $deduction['status'] !== 'APPLIED') {
            return 0.0;
        }

        $days = (float) $deduction['days'];
        $balance = Database::one(
            'SELECT * FROM leave_balances WHERE employee_id = ? AND leave_type_id = ? AND period_year = ?',
            [(int) $deduction['employee_id'], (int) $deduction['leave_type_id'], (int) $deduction['period_year']]
        );
        if ($balance) {
            Database::update('leave_balances', [
                'used'       => round(max(0.0, (float) $balance['used'] - $days), 1),
                'updated_at' => date('Y-m-d H:i:s'),
            ], 'id = ?', [(int) $balance['id']]);
        }

        Database::update('attendance_absent_leave_deductions', [
            'status'     => 'REVERTED',
            'updated_at' => date('Y-m-d H:i:s'),
        ], 'id = ?', [(int) $deduction['id']]);

        return $days;
    }
}
