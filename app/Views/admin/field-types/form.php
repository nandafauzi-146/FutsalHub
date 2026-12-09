<?= $this->extend('layouts/app') ?>

<?= $this->section('title') ?><?= $type ? 'Edit Jenis Permukaan' : 'Tambah Jenis Permukaan' ?> |
FutsalHub<?= $this->endSection() ?>

<?= $this->section('content') ?>
<header class="ph">
    <div>
        <h1><?= $type ? 'Edit Jenis Permukaan' : 'Tambah Jenis Permukaan' ?></h1>
        <p>Nama yang diperbarui akan diterapkan ke lapangan yang menggunakannya.</p>
    </div>
    <a class="btn o" href="<?= site_url('admin/field-types') ?>">Kembali</a>
</header>

<?php $errors = session('errors') ?? []; ?>
<form class="card form-wrap" method="post"
    action="<?= $type ? site_url('admin/field-types/' . $type['id'] . '/update') : site_url('admin/field-types') ?>">
    <?= csrf_field() ?>
    <div class="fg">
        <label class="l" for="name">Nama jenis permukaan</label>
        <input id="name" name="name" value="<?= esc(old('name', $type['name'] ?? '')) ?>" required maxlength="100"
            class="<?= isset($errors['name']) ? 'bad' : '' ?>">
        <?php if (isset($errors['name'])): ?>
            <div class="err"><?= esc($errors['name']) ?></div><?php endif; ?>
    </div>
    <?php if (isset($errors['status'])): ?>
        <div class="err"><?= esc($errors['status']) ?></div><?php endif; ?>
    <div class="form-actions">
        <button class="btn" type="submit"><?= $type ? 'Simpan perubahan' : 'Tambah jenis' ?></button>
        <a class="btn o" href="<?= site_url('admin/field-types') ?>">Batal</a>
    </div>
</form>
<?= $this->endSection() ?>