<div class="me">
    <div class="av"><?= esc(strtoupper(mb_substr((string) session('name'), 0, 1))) ?></div>
    <span><?= esc(session('name')) ?></span>
</div>
<button type="button" class="lk" id="themeBtn" title="Ganti tema">
    <?= icon('moon') ?>Tema
</button>
<form method="post" action="<?= site_url('logout') ?>" class="lg"
      data-confirm="Yakin ingin keluar?" data-label="Keluar"
      data-confirm-description="Anda perlu masuk kembali untuk menggunakan akun.">
    <?= csrf_field() ?>
    <button class="lk" type="submit"><?= icon('logout') ?>Keluar</button>
</form>