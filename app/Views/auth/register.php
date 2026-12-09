<?= $this->extend('layouts/guest') ?>

<?= $this->section('title') ?>Daftar | FutsalHub<?= $this->endSection() ?>

<?= $this->section('content') ?>
    <h1>Daftar akun</h1>
    <p class="guest-intro">Buat akun untuk memesan lapangan.</p>

    <form method="post" action="<?= site_url('register') ?>" class="auth-form">
        <?= csrf_field() ?>
        <?= text_input('name', 'Nama lengkap', 'text', '', 'name') ?>
        <?= text_input('email', 'Email', 'email', '', 'email') ?>
        <?= text_input('phone', 'No. HP', 'tel', '08xxxxxxxxxx', 'tel') ?>
        <?= text_input('password', 'Password', 'password', '', 'new-password') ?>
        <?= text_input('password_confirmation', 'Konfirmasi password', 'password', '', 'new-password') ?>
        <button class="btn w100" type="submit">Daftar</button>
    </form>

    <div class="sep-t">Sudah punya akun?</div>
    <a href="<?= site_url('login') ?>" class="btn o w100">Masuk</a>
<?= $this->endSection() ?>