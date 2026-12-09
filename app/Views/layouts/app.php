<?php
$admin = session('role') === 'admin';

$links = $admin
    ? [
        ['admin', 'Dashboard', 'home', ['admin']],
        ['admin/fields', 'Data Lapangan', 'grid', ['admin/fields*']],
        ['admin/schedule', 'Jadwal Lapangan', 'calendar-check', ['admin/schedule*']],
        ['admin/bookings', 'Data Booking', 'calendar', ['admin/bookings*']],
    ]
    : [
        ['lapangan', 'Lapangan', 'grid', ['lapangan*', 'booking/*']],
        ['riwayat', 'Riwayat', 'clock', ['riwayat*']],
    ];

$navId = $admin ? 'admin-nav' : 'user-nav';
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <title><?= $this->renderSection('title') ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:wght@400;500;600;700;800&display=swap"
        rel="stylesheet">
    <script>
        try {
            const theme = localStorage.getItem('theme');
            if (theme) document.documentElement.dataset.theme = theme;
        } catch   { }
    </script>
    <link rel="stylesheet" href="<?= base_url('assets/css/app.css') ?>">
    <script src="<?= base_url('assets/js/app.js') ?>" defer></script>
</head>

<body>
    <div class="shell">
        <aside class="sidebar">
            <div class="sidebar-header">
                <a class="logo" href="<?= site_url($admin ? 'admin' : 'lapangan') ?>"><?= icon('ball') ?>FutsalHub</a>
                <button class="nav-toggle" type="button" data-mobile-nav aria-controls="<?= $navId ?>"
                    aria-expanded="false" aria-label="<?= $admin ? 'Buka menu admin' : 'Buka menu pengguna' ?>">
                    <?= icon('menu') ?>
                </button>
            </div>
            <div class="sidebar-body" id="<?= $navId ?>" data-nav-panel>
                <small><?= $admin ? 'Menu admin' : 'Menu pengguna' ?></small>
                <?php foreach ($links as [$path, $label, $iconName, $patterns]): ?>
                    <?php
                    $active = false;
                    foreach ($patterns as $pattern) {
                        if (url_is($pattern)) {
                            $active = true;
                            break;
                        }
                    }
                    ?>
                    <a class="lk <?= $active ? 'on' : '' ?>" href="<?= site_url($path) ?>">
                        <?= icon($iconName) ?>     <?= esc($label) ?>
                        <?php if ($admin && $path === 'admin/bookings'): ?><span class="nav-count" data-pending-count
                                hidden></span><?php endif; ?>
                    </a>
                <?php endforeach; ?>
                <div class="sep"></div>
                <?= $this->include('partials/tools') ?>
            </div>
        </aside>
        <main class="page-main">
            <?= $this->include('partials/flash') ?>
            <?= $this->renderSection('content') ?>
        </main>
    </div>
    <?php if ($admin): ?>
        <div class="toast-container" data-admin-notifications data-poll-url="<?= site_url('admin/notifications') ?>"
            data-bookings-url="<?= site_url('admin/bookings') ?>" aria-label="Notifikasi booking" aria-live="polite"
            aria-relevant="additions"></div>
    <?php endif; ?>
</body>

</html>