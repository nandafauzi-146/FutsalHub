<?= $this->extend('layouts/guest') ?>

<?= $this->section('title') ?>Masuk | FutsalHub<?= $this->endSection() ?>

<?= $this->section('content') ?>
    <h1>Masuk ke FutsalHub</h1>
    <p class="guest-intro">Masuk untuk mulai memesan lapangan.</p>

    <form method="post" action="<?= site_url('login') ?>" class="auth-form">
        <?= csrf_field() ?>
        <?= text_input('email', 'Email', 'email', 'nama@email.com', 'email') ?>
        <?= text_input('password', 'Password', 'password', 'Masukkan password', 'current-password') ?>
        <button class="btn w100" type="submit">Masuk</button>
    </form>

    <div class="sep-t">atau</div>
    <a href="<?= site_url('register') ?>" class="btn o w100">Daftar Akun Baru</a>
    <div class="demo">
        <b>Akun demo</b><br>
        Admin: admin@futsal.test / admin123<br>
        User: budi@mail.com / budi123
    </div>
<?= $this->endSection() ?>