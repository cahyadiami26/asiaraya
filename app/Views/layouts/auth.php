<?php
/**
 * Shell autentikasi (login, lupa kata sandi, atur ulang kata sandi).
 * @var string $content
 */
$flashMessages = \App\Core\Session::flashes();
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
    <title><?= e($title ?? 'Masuk') ?> · <?= e(setting('company_name', 'PT Asia Raya Group')) ?> HRIS</title>
    <link rel="manifest" href="<?= url('manifest.webmanifest') ?>">
    <?php if ($companyFaviconUrl !== ''): ?><link rel="icon" href="<?= e($companyFaviconUrl) ?>"><?php endif; ?>
    <?php if ($companyTouchIconUrl !== ''): ?><link rel="apple-touch-icon" href="<?= e($companyTouchIconUrl) ?>"><?php endif; ?>
    <link rel="stylesheet" href="<?= asset('css/app.css') ?>?v=<?= APP_BUILD ?>-pwa">
</head>
<body class="auth-body">
<?php if ($flashMessages): ?>
    <div class="auth-flash">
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
<button type="button" class="btn btn-primary pwa-install-action pwa-install-action--auth hidden" data-pwa-install aria-label="Pasang aplikasi HRIS">
    <?= icon('download') ?> Pasang aplikasi HRIS
</button>
<div class="pwa-offline-banner hidden" data-pwa-offline role="status" aria-live="polite">
    <?= icon('info') ?> Anda sedang offline. Halaman aplikasi membutuhkan koneksi internet.
</div>
<script>window.HRIS_BASE = <?= json_encode(base_path()) ?>;</script>
<script src="<?= asset('js/app.js') ?>?v=<?= APP_BUILD ?>-pwa-install-fallback"></script>
</body>
</html>
