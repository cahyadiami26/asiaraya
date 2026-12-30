<?php
/**
 * Employee self-service dashboard.
 * @var array $user, $attendance, $requests, $payroll, $schedule, $announcements
 */
use App\Models\AnnouncementModel;

$today = $attendance['today'];
$sched = $attendance['schedule'];
$summary = $attendance['summary'];
$week = $attendance['week'] ?? [];
$weekSummary = $attendance['week_summary'] ?? ['present' => 0, 'late' => 0, 'absent' => 0, 'leave' => 0, 'late_minutes' => 0, 'work_hours' => 0, 'recorded' => 0];
$weekStart = $attendance['week_start'] ?? date('Y-m-d', strtotime('monday this week'));
$weekEnd = $attendance['week_end'] ?? date('Y-m-d', strtotime($weekStart . ' +6 days'));
$lastItem = $payroll['last_item'];
$checkInTime = $today['check_in_at'] ?? null;
$checkOutTime = $today['check_out_at'] ?? null;
$operational = $sched['operational_type'] ?? 'NORMAL';
?>
<div class="page-head" style="margin-bottom:14px">
    <div>
        <h1><?= e($greeting) ?>, <?= e($user['nickname'] ?: $user['full_name']) ?></h1>
        <div class="sub">
            <span><?= tanggal_panjang(date('Y-m-d')) ?></span>
            <span class="dot" style="background:var(--line-strong)"></span>
            <span><?= e($user['position_name'] ?? '-') ?> · <?= e($user['department_name'] ?? '-') ?></span>
        </div>
    </div>
</div>

<div class="kpi-grid">
    <div class="kpi">
        <div class="kpi__label"><span>Status Hari Ini</span><span class="kpi__icon"><?= icon('clock') ?></span></div>
        <div class="kpi__value" style="font-size:20px">
            <?php if ($checkInTime): ?>
                <?= e(substr((string) $checkInTime, 11, 5)) ?>
                <span class="unit">– <?= $checkOutTime ? e(substr((string) $checkOutTime, 11, 5)) : 'belum out' ?></span>
            <?php else: ?>
                Belum Presensi
            <?php endif; ?>
        </div>
        <div class="kpi__trend" style="color:var(--muted);font-weight:500">
            <?= e($sched['shift_name'] ?? 'Belum ada jadwal') ?>
            <?= $sched ? '(' . e(substr((string) $sched['check_in_time'], 0, 5)) . '–' . e(substr((string) $sched['check_out_time'], 0, 5)) . ')' : '' ?>
        </div>
        <div class="kpi__foot">
            <span>Tipe: <b><?= e($operational) ?></b></span>
            <span><?= $today ? status_badge($today['status']) : '<span class="badge badge-slate">-</span>' ?></span>
        </div>
    </div>

    <div class="kpi">
        <div class="kpi__label"><span>Kehadiran Bulan Ini</span><span class="kpi__icon indigo"><?= icon('calendar-check') ?></span></div>
        <div class="kpi__value"><?= (int) $summary['present'] + (int) $summary['late'] ?> <span class="unit">hari</span></div>
        <div class="kpi__trend" style="color:var(--muted);font-weight:500">
            <?= (int) $summary['late'] ?> terlambat · <?= (int) $summary['absent'] ?> alpha
        </div>
        <div class="kpi__foot">
            <span>Cuti: <b><?= (int) $summary['leave'] ?> hari</b></span>
            <span>Menit telat: <b><?= (int) $summary['late_minutes'] ?></b></span>
        </div>
    </div>

    <div class="kpi">
        <div class="kpi__label"><span>Saldo Cuti Tahunan</span><span class="kpi__icon amber"><?= icon('file') ?></span></div>
        <?php
        $annual = null;
        foreach ($requests['balances'] as $b) {
            if (strtoupper($b['leave_type_name']) === 'CUTI TAHUNAN' || $b['leave_type_name'] === 'Cuti Tahunan') { $annual = $b; break; }
        }
        $remaining = $annual ? (float) $annual['quota'] + (float) $annual['carry'] - (float) $annual['used'] : 0;
        ?>
        <div class="kpi__value"><?= number_id($remaining, 0) ?> <span class="unit">hari</span></div>
        <div class="kpi__trend" style="color:var(--muted);font-weight:500">
            Kuota <?= $annual ? number_id($annual['quota'], 0) : 0 ?> · Terpakai <?= $annual ? number_id($annual['used'], 0) : 0 ?>
        </div>
        <div class="kpi__foot">
            <span>Periode <b><?= date('Y') ?></b></span>
            <a href="<?= url('me/leave') ?>" class="small" style="font-weight:650">Ajukan →</a>
        </div>
    </div>

    <div class="kpi">
        <div class="kpi__label"><span>Gaji Bersih Terakhir</span><span class="kpi__icon navy"><?= icon('wallet') ?></span></div>
        <div class="kpi__value" style="font-size:21px">
            <?= $lastItem ? rupiah($lastItem['net_salary']) : rupiah($user['basic_salary']) ?>
        </div>
        <div style="margin-top:6px">
            <?php if ($lastItem): ?>
                <?= status_badge($lastItem['period_status']) ?>
                <span class="small muted" style="margin-left:5px"><?= e(bulan_id((int) $lastItem['period_month'])) ?> <?= (int) $lastItem['period_year'] ?></span>
            <?php else: ?>
                <span class="badge badge-slate">Payroll belum terbit</span>
            <?php endif; ?>
        </div>
        <div class="kpi__foot">
            <span>Gaji pokok: <b><?= rupiah($user['basic_salary']) ?></b></span>
            <a href="<?= url('me/payslip') ?>" class="small" style="font-weight:650">Slip →</a>
        </div>
    </div>
</div>

<section class="dash-quick-actions" aria-label="Akses cepat">
    <div class="dash-quick-actions__head">
        <h2>Akses Cepat</h2>
        <span class="small muted">Pintasan ke layanan karyawan</span>
    </div>
    <div class="dash-quick-actions__grid">
        <a class="dash-quick-action dash-quick-action--teal" href="<?= url('me/attendance') ?>">
            <span class="dash-quick-action__icon"><?= icon('camera') ?></span>
            <span class="dash-quick-action__body"><b>Presensi Sekarang</b><small>Catat waktu masuk atau pulang</small></span>
            <span class="dash-quick-action__arrow"><?= icon('arrow-right') ?></span>
        </a>
        <a class="dash-quick-action dash-quick-action--indigo" href="<?= url('me/overtime') ?>">
            <span class="dash-quick-action__icon"><?= icon('clock') ?></span>
            <span class="dash-quick-action__body"><b>Ajukan Lembur</b><small>Kirim dan pantau pengajuan lembur</small></span>
            <span class="dash-quick-action__arrow"><?= icon('arrow-right') ?></span>
        </a>
        <a class="dash-quick-action dash-quick-action--amber" href="<?= url('me/leave') ?>">
            <span class="dash-quick-action__icon"><?= icon('file') ?></span>
            <span class="dash-quick-action__body"><b>Ajukan Cuti</b><small>Lihat saldo dan ajukan cuti</small></span>
            <span class="dash-quick-action__arrow"><?= icon('arrow-right') ?></span>
        </a>
        <a class="dash-quick-action dash-quick-action--slate" href="<?= url('me/schedule') ?>">
            <span class="dash-quick-action__icon"><?= icon('refresh') ?></span>
            <span class="dash-quick-action__body"><b>Ajukan Perubahan Jadwal</b><small>Ajukan penyesuaian jadwal atau shift</small></span>
            <span class="dash-quick-action__arrow"><?= icon('arrow-right') ?></span>
        </a>
    </div>
</section>

<div style="display:grid;grid-template-columns:minmax(0,1.35fr) minmax(0,1fr);gap:16px;margin-top:16px" class="dash-grid">
    <section class="card">
        <div class="card__head">
            <div>
                <h2>Riwayat Presensi Minggu Ini</h2>
                <div class="sub">
                    <?= tanggal($weekStart, 'j M') ?>–<?= tanggal($weekEnd, 'j M Y') ?>
                    · <b><?= (int) $weekSummary['present'] ?></b> hadir
                    · <?= (int) $weekSummary['late'] ?> terlambat
                    <?php if ((int) $weekSummary['leave'] > 0): ?>· <?= (int) $weekSummary['leave'] ?> cuti<?php endif; ?>
                    <?php if ((int) $weekSummary['absent'] > 0): ?>· <?= (int) $weekSummary['absent'] ?> alpha<?php endif; ?>
                    · <?= number_id($weekSummary['work_hours'], 1) ?> jam kerja
                </div>
            </div>
            <a href="<?= url('me/attendance') ?>" class="small" style="font-weight:650">Rekap bulan →</a>
        </div>
        <div class="table-wrap">
            <table class="data week-table">
                <thead><tr><th>Hari</th><th>Shift</th><th>Masuk</th><th>Keluar</th><th>Durasi</th><th>Status</th></tr></thead>
                <tbody>
                <?php foreach ($week as $day): ?>
                    <tr<?= $day['is_today'] ? ' class="is-today"' : '' ?>>
                        <td>
                            <b><?= e(hari($day['date'])) ?></b>
                            <div class="small muted">
                                <?= tanggal($day['date'], 'd M') ?>
                                <?php if ($day['is_today']): ?><span class="badge badge-teal" style="margin-left:4px">Hari ini</span><?php endif; ?>
                            </div>
                        </td>
                        <td class="small">
                            <?php if ($day['shift_name']): ?>
                                <?php if ($day['shift_color']): ?>
                                    <span class="week-dot" style="background:<?= e($day['shift_color']) ?>"></span>
                                <?php endif; ?>
                                <?= e($day['shift_name']) ?>
                                <?php if ($day['operational_type'] && $day['operational_type'] !== 'NORMAL'): ?>
                                    <span class="small muted">· <?= e($day['operational_type']) ?></span>
                                <?php endif; ?>
                            <?php else: ?>
                                <span class="muted">—</span>
                            <?php endif; ?>
                        </td>
                        <td class="mono"><?= $day['check_in_at'] ? e(substr((string) $day['check_in_at'], 11, 5)) : '—' ?></td>
                        <td class="mono"><?= $day['check_out_at'] ? e(substr((string) $day['check_out_at'], 11, 5)) : '—' ?></td>
                        <td class="mono small">
                            <?= $day['work_minutes'] > 0 ? number_id($day['work_hours'], 1) . ' j' : '—' ?>
                        </td>
                        <td>
                            <?php if ($day['status']): ?>
                                <?= status_badge($day['status']) ?>
                                <?php if ((int) $day['late_minutes'] > 0): ?>
                                    <span class="small" style="color:var(--rose-600);display:block">+<?= (int) $day['late_minutes'] ?> menit</span>
                                <?php endif; ?>
                            <?php elseif ($day['is_today']): ?>
                                <span class="badge badge-slate">Belum presensi</span>
                            <?php else: ?>
                                <span class="small muted">Belum tercatat</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
                <?php if (!$week): ?>
                    <tr><td colspan="6"><div class="table-empty"><?= icon('calendar') ?>Belum ada data presensi minggu ini.</div></td></tr>
                <?php endif; ?>
                </tbody>
            </table>
        </div>
        <div class="card__foot" style="padding:10px 16px;display:flex;justify-content:space-between;gap:8px;flex-wrap:wrap">
            <span class="small muted">Senin–Minggu · minggu berjalan (<?= e(date('W', strtotime($weekStart))) ?>)</span>
            <span class="small muted">
                <?= (int) $weekSummary['recorded'] ?> hari tercatat
                <?php if ((int) $weekSummary['late_minutes'] > 0): ?>· <?= (int) $weekSummary['late_minutes'] ?> menit terlambat<?php endif; ?>
            </span>
        </div>
    </section>

    <div class="flex-col gap-16">
        <section class="card">
            <div class="card__head" style="padding:14px 16px">
                <h2>Jadwal Kerja Terdekat</h2>
                <a href="<?= url('me/schedule') ?>" class="small" style="font-weight:650">Ubah</a>
            </div>
            <div class="card__body" style="padding:10px 16px 14px">
                <?php foreach ($schedule as $i => $sc): ?>
                    <div class="cal-item">
                        <div class="cal-date" style="background:<?= e($sc['color']) ?>15;border-color:<?= e($sc['color']) ?>33">
                            <b style="color:<?= e($sc['color']) ?>"><?= e(date('d', strtotime($sc['start_date']))) ?></b>
                            <span style="color:<?= e($sc['color']) ?>"><?= e(date('M', strtotime($sc['start_date']))) ?></span>
                        </div>
                        <div class="cal-body">
                            <b><?= e($sc['shift_name']) ?></b>
                            <span><?= e(substr((string) $sc['check_in_time'], 0, 5)) ?>–<?= e(substr((string) $sc['check_out_time'], 0, 5)) ?>
                                · <?= e($sc['operational_type']) ?> · <?= tanggal($sc['start_date']) ?>–<?= tanggal($sc['end_date']) ?></span>
                        </div>
                    </div>
                <?php endforeach; ?>
                <?php if (!$schedule): ?>
                    <div class="empty-state" style="padding:20px"><p>Belum ada jadwal aktif.</p></div>
                <?php endif; ?>
            </div>
            <div class="card__foot" style="padding:10px 16px">
                <a href="<?= url('me/schedule') ?>" class="btn btn-soft btn-sm btn-block"><?= icon('refresh') ?> Ajukan Perubahan Jadwal</a>
            </div>
        </section>

        <section class="card">
            <div class="card__head" style="padding:14px 16px">
                <h2>Status Pengajuan</h2>
            </div>
            <div class="card__body" style="padding:6px 16px 14px">
                <div class="list-rows">
                    <?php foreach (array_slice($requests['overtime'], 0, 2) as $ot): ?>
                        <div class="list-row" style="padding:9px 0">
                            <span class="badge badge-slate" style="height:auto;padding:4px 7px"><?= icon('clock', 'ico') ?></span>
                            <div class="list-row__body">
                                <b>Lembur <?= tanggal($ot['work_date'], 'j M') ?></b>
                                <span><?= e(substr((string) $ot['planned_start'], 0, 5)) ?>–<?= e(substr((string) $ot['planned_end'], 0, 5)) ?> · <?= e(str_limit($ot['reason'], 34)) ?></span>
                            </div>
                            <?= status_badge($ot['status']) ?>
                        </div>
                    <?php endforeach; ?>
                    <?php foreach (array_slice($requests['leave'], 0, 2) as $lr): ?>
                        <div class="list-row" style="padding:9px 0">
                            <span class="badge badge-slate" style="height:auto;padding:4px 7px"><?= icon('file', 'ico') ?></span>
                            <div class="list-row__body">
                                <b><?= e($lr['leave_type_name']) ?></b>
                                <span><?= tanggal($lr['start_date']) ?>–<?= tanggal($lr['end_date']) ?> (<?= number_id($lr['days'], 0) ?> hari)</span>
                            </div>
                            <?= status_badge($lr['status']) ?>
                        </div>
                    <?php endforeach; ?>
                    <?php foreach (array_slice($requests['shift'], 0, 1) as $sr): ?>
                        <div class="list-row" style="padding:9px 0">
                            <span class="badge badge-slate" style="height:auto;padding:4px 7px"><?= icon('calendar', 'ico') ?></span>
                            <div class="list-row__body">
                                <b>Tukar Shift</b>
                                <span><?= e($sr['current_shift'] ?? '-') ?> → <?= e($sr['requested_shift'] ?? '-') ?></span>
                            </div>
                            <?= status_badge($sr['status']) ?>
                        </div>
                    <?php endforeach; ?>
                    <?php if (!$requests['overtime'] && !$requests['leave'] && !$requests['shift']): ?>
                        <div class="empty-state" style="padding:18px 6px">
                            <div class="empty-icon"><?= icon('file') ?></div>
                            <p>Belum ada pengajuan.</p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </section>

        <section class="card">
            <div class="card__head" style="padding:14px 16px">
                <div>
                    <h2>Pengumuman Terbaru</h2>
                    <div class="sub">Informasi terbaru untuk Anda</div>
                </div>
                <a href="<?= url('announcements') ?>" class="small" style="font-weight:650">Semua →</a>
            </div>
            <div class="dash-announcement-list">
                <?php foreach ($announcements as $announcement): ?>
                    <?php
                    $category = (string) ($announcement['category'] ?? 'INFO');
                    $tone = AnnouncementModel::CATEGORY_TONES[$category] ?? 'slate';
                    $announcementIcon = AnnouncementModel::CATEGORY_ICONS[$category] ?? 'info';
                    $excerpt = preg_replace('/\\s+/', ' ', (string) ($announcement['body'] ?? '')) ?? '';
                    $isUnread = empty($announcement['my_read_at']);
                    ?>
                    <a class="dash-announcement<?= $isUnread ? ' is-unread' : '' ?>" href="<?= url('announcements/' . (int) $announcement['id']) ?>">
                        <span class="dash-announcement__icon badge-<?= e($tone) ?>"><?= icon($announcementIcon) ?></span>
                        <span class="dash-announcement__body">
                            <span class="dash-announcement__meta">
                                <span class="chip chip-<?= e($tone) ?>"><?= e(AnnouncementModel::CATEGORIES[$category] ?? $category) ?></span>
                                <?php if ((int) ($announcement['is_pinned'] ?? 0) === 1): ?><span class="chip chip-rose">Penting</span><?php endif; ?>
                                <?php if ($isUnread): ?><span class="chip chip-dot">Baru</span><?php endif; ?>
                            </span>
                            <strong><?= e($announcement['title']) ?></strong>
                            <?php if (trim($excerpt) !== ''): ?><span class="dash-announcement__excerpt"><?= e(str_limit($excerpt, 100)) ?></span><?php endif; ?>
                            <span class="dash-announcement__date"><?= tanggal($announcement['publish_at'] ?? $announcement['created_at'], 'd M Y') ?></span>
                        </span>
                        <span class="dash-announcement__arrow"><?= icon('arrow-right') ?></span>
                    </a>
                <?php endforeach; ?>
                <?php if (!$announcements): ?>
                    <div class="empty-state" style="padding:20px 16px">
                        <div class="empty-icon"><?= icon('megaphone') ?></div>
                        <p>Belum ada pengumuman terbaru.</p>
                    </div>
                <?php endif; ?>
            </div>
        </section>
    </div>
</div>

<style>
.week-table tr.is-today td{background:var(--teal-50,#e7fbf7)}
.week-table tr.is-today td:first-child{box-shadow:inset 3px 0 0 var(--teal-600,#0d9488)}
.week-table tr.is-today td:first-child b{font-weight:700}
.week-dot{display:inline-block;width:7px;height:7px;border-radius:50%;margin-right:5px;vertical-align:middle}
.dash-quick-actions{margin-top:16px}
.dash-quick-actions__head{display:flex;align-items:baseline;gap:9px;margin-bottom:9px}
.dash-quick-actions__head h2{margin:0;font-size:15px}
.dash-quick-actions__grid{display:grid;grid-template-columns:repeat(4,minmax(0,1fr));gap:10px}
.dash-quick-action{display:flex;align-items:center;gap:10px;min-width:0;min-height:64px;padding:10px 11px;border:1px solid var(--line);border-radius:11px;background:#fff;color:var(--ink);text-decoration:none;transition:border-color .15s,box-shadow .15s,transform .15s}
.dash-quick-action:hover{border-color:var(--teal-300,#7dd3c7);box-shadow:0 5px 14px rgba(15,23,42,.07);transform:translateY(-1px);text-decoration:none}
.dash-quick-action__icon{display:grid;place-items:center;flex:none;width:36px;height:36px;border-radius:10px;background:var(--teal-50,#e7fbf7);color:var(--teal-700,#0f766e)}
.dash-quick-action__icon .ico{width:18px;height:18px}
.dash-quick-action__body{display:block;flex:1;min-width:0}
.dash-quick-action__body b{display:block;font-size:11.8px;line-height:1.35}
.dash-quick-action__body small{display:block;margin-top:3px;color:var(--muted);font-size:10px;line-height:1.35}
.dash-quick-action__arrow{flex:none;color:var(--muted-2)}
.dash-quick-action__arrow .ico{width:14px;height:14px}
.dash-quick-action--indigo .dash-quick-action__icon{background:var(--indigo-50,#eef0ff);color:var(--indigo-600,#4f46e5)}
.dash-quick-action--amber .dash-quick-action__icon{background:var(--amber-50,#fff7e6);color:var(--amber-600,#b45309)}
.dash-quick-action--slate .dash-quick-action__icon{background:var(--slate-50,#f1f5f9);color:#475569}
.dash-announcement-list{display:flex;flex-direction:column}
.dash-announcement{display:flex;align-items:flex-start;gap:10px;padding:12px 16px;border-top:1px solid var(--line);color:var(--ink);text-decoration:none}
.dash-announcement:first-child{border-top:0}
.dash-announcement:hover{background:#fbfdff;text-decoration:none}
.dash-announcement__icon{display:grid;place-items:center;flex:none;width:32px;height:32px;border-radius:9px}
.dash-announcement__icon .ico{width:16px;height:16px}
.dash-announcement__body{display:flex;flex:1;flex-direction:column;gap:5px;min-width:0}
.dash-announcement__meta{display:flex;flex-wrap:wrap;align-items:center;gap:5px}
.dash-announcement__body strong{font-size:12.3px;line-height:1.35}
.dash-announcement__excerpt{display:-webkit-box;overflow:hidden;color:var(--muted);font-size:10.8px;line-height:1.45;-webkit-box-orient:vertical;-webkit-line-clamp:2}
.dash-announcement__date{color:var(--muted-2);font-size:10px}
.dash-announcement__arrow{flex:none;margin-top:8px;color:var(--muted-2)}
.dash-announcement__arrow .ico{width:14px;height:14px}
@media (max-width:1180px){.dash-grid{grid-template-columns:1fr !important}}
@media (max-width:760px){.dash-quick-actions__grid{grid-template-columns:repeat(2,minmax(0,1fr))}}
@media (max-width:420px){.dash-quick-actions__grid{grid-template-columns:1fr}.dash-quick-actions__head{align-items:flex-start;flex-direction:column;gap:3px}}
</style>
