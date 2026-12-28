<?php
/**
 * Main application shell (sidebar + topbar + content).
 * @var string $content
 * @var array|null $currentUser
 */
use App\Core\Nav;
use App\Core\Session;

$currentUser = $currentUser ?? auth();
$badges = $badges ?? [];
$navGroups = Nav::forUser($currentUser, $badges);
$flashMessages = Session::flashes();
$companyFaviconUrl = company_logo_icon_url(32);
$companyTouchIconUrl = company_logo_icon_url(192);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="theme-color" content="#0b2135">
    <meta name="mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-status-bar-style" content="default">
    <meta name="apple-mobile-web-app-title" content="<?= e(setting('company_name', 'HRIS')) ?>">
    <meta name="description" content="HRIS Enterprise PT Asia Raya Group — presensi geofence, jadwal shift, cuti, lembur, dan payroll.">
    <title><?= e($pageTitle ?? 'Dashboard') ?> · <?= e(setting('company_name', config('app_name'))) ?></title>
    <link rel="manifest" href="<?= url('manifest.webmanifest') ?>">
    <?php if ($companyFaviconUrl !== ''): ?><link rel="icon" href="<?= e($companyFaviconUrl) ?>"><?php endif; ?>
    <?php if ($companyTouchIconUrl !== ''): ?><link rel="apple-touch-icon" href="<?= e($companyTouchIconUrl) ?>"><?php endif; ?>
    <link rel="stylesheet" href="<?= asset('css/app.css') ?>?v=<?= APP_BUILD ?>-pwa">
    <?= $head ?? '' ?>
</head>
<body>
<div class="pwa-offline-banner hidden" data-pwa-offline role="status" aria-live="polite">
    <?= icon('info') ?> Anda sedang offline. Halaman aplikasi membutuhkan koneksi internet.
</div>
<div class="app-shell">
    <?= \App\Core\View::partial('partials.sidebar', ['navGroups' => $navGroups, 'currentUser' => $currentUser]) ?>
    <div class="sidebar-backdrop" data-nav-toggle></div>

    <div class="app-main">
        <?= \App\Core\View::partial('partials.mobile-top', [
            'currentUser'         => $currentUser,
            'unreadNotifications' => $unreadNotifications ?? 0,
        ]) ?>
        <?= \App\Core\View::partial('partials.topbar', [
            'currentUser'         => $currentUser,
            'unreadNotifications' => $unreadNotifications ?? 0,
            'recentNotifications' => $recentNotifications ?? [],
        ]) ?>

        <main class="page">
            <?php if ($flashMessages): ?>
                <div class="flash-stack">
                    <?php foreach ($flashMessages as $flash): ?>
                        <?php
                        $tone = $flash['type'] === 'success' ? 'success' : ($flash['type'] === 'error' ? 'error' : ($flash['type'] === 'warning' ? 'warning' : 'info'));
                        $iconName = $tone === 'success' ? 'check' : ($tone === 'error' ? 'alert' : ($tone === 'warning' ? 'alert' : 'info'));
                        ?>
                        <div class="alert alert-<?= $tone ?>" role="alert">
                            <?= icon($iconName) ?>
                            <div><?= e($flash['message']) ?></div>
                            <button type="button" class="alert__close" aria-label="Tutup"><?= icon('x') ?></button>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>

            <?= $content ?>
        </main>
    </div>
</div>

<?= \App\Core\View::partial('partials.bottom-nav', ['currentUser' => $currentUser]) ?>

<script>window.HRIS_BASE = <?= json_encode(base_path()) ?>;</script>
<script src="<?= asset('js/app.js') ?>?v=<?= APP_BUILD ?>-pwa-install-fallback"></script>
<?= $scripts ?? '' ?>
</body>
</html>
