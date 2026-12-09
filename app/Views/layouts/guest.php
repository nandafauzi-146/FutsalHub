<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <title><?= $this->renderSection('title') ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <script>
        try {
            const theme = localStorage.getItem('theme');
            if (theme) document.documentElement.dataset.theme = theme;
        } catch {}
    </script>
    <link rel="stylesheet" href="<?= base_url('assets/css/app.css') ?>">
    <script src="<?= base_url('assets/js/app.js') ?>" defer></script>
</head>
<body>
    <?= $this->include('partials/flash') ?>
    <main class="login">
        <div class="box">
            <a class="logo guest-logo" href="<?= site_url('login') ?>"><?= icon('ball') ?>FutsalHub</a>
            <?= $this->renderSection('content') ?>
        </div>
    </main>
</body>
</html>