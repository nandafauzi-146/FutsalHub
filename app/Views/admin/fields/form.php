<?php use App\Models\FieldModel; ?>
<?= $this->extend('layouts/app') ?>

<?= $this->section('title') ?><?= $field ? 'Edit Lapangan' : 'Tambah Lapangan' ?> | FutsalHub<?= $this->endSection() ?>

<?= $this->section('content') ?>
<header class="ph">
    <div>
        <h1><?= $field ? 'Edit Lapangan' : 'Tambah Lapangan' ?></h1>
        <p>Informasi lapangan dan tarif per jam.</p>
    </div>
    <a class="btn o" href="<?= site_url('admin/fields') ?>">Kembali</a>
</header>

<?php $errors = session('errors') ?? []; ?>
<form class="card form-wrap" method="post"
    action="<?= $field ? site_url('admin/fields/' . $field['id'] . '/update') : site_url('admin/fields') ?>">
    <?= csrf_field() ?>
    <div class="fg">
        <label class="l" for="name">Nama lapangan</label>
        <input id="name" name="name" value="<?= esc(old('name', $field['name'] ?? '')) ?>" required maxlength="255"
            class="<?= isset($errors['name']) ? 'bad' : '' ?>">
        <?php if (isset($errors['name'])): ?>
            <div class="err"><?= esc($errors['name']) ?></div><?php endif; ?>
    </div>
    <div class="fg">
        <label class="l" for="type">Jenis permukaan</label>
        <select id="type" name="type" required class="<?= isset($errors['type']) ? 'bad' : '' ?>">
            <?php foreach ($types as $type): ?>
                <option value="<?= esc($type) ?>" <?= old('type', $field['type'] ?? '') === $type ? 'selected' : '' ?>>
                    <?= esc(ucfirst($type)) ?>
                </option><?php endforeach; ?>
        </select>
        <?php if (isset($errors['type'])): ?>
            <div class="err"><?= esc($errors['type']) ?></div><?php endif; ?>
    </div>
    <div class="fg">
        <label class="l" for="price_per_hour">Harga per jam (Rp)</label>
        <input id="price_per_hour" name="price_per_hour" type="number" min="1" step="1" inputmode="numeric"
            value="<?= esc(old('price_per_hour', $field['price_per_hour'] ?? '')) ?>" required
            class="<?= isset($errors['price_per_hour']) ? 'bad' : '' ?>">
        <?php if (isset($errors['price_per_hour'])): ?>
            <div class="err"><?= esc($errors['price_per_hour']) ?></div><?php endif; ?>
    </div>
    <div class="fg">
        <label class="l" for="description">Deskripsi</label>
        <textarea id="description" name="description" rows="4"
            maxlength="1000"><?= esc(old('description', $field['description'] ?? '')) ?></textarea>
        <?php if (isset($errors['description'])): ?>
            <div class="err"><?= esc($errors['description']) ?></div><?php endif; ?>
    </div>
    <div class="fg">
        <label class="l" for="is_active">Ketersediaan</label>
        <select id="is_active" name="is_active" required>
            <option value="1" <?= (string) old('is_active', $field['is_active'] ?? '1') === '1' ? 'selected' : '' ?>>Aktif
            </option>
            <option value="0" <?= (string) old('is_active', $field['is_active'] ?? '1') === '0' ? 'selected' : '' ?>>
                Nonaktif</option>
        </select>
    </div>
    <div class="form-actions">
        <button class="btn" type="submit"><?= $field ? 'Simpan perubahan' : 'Tambah lapangan' ?></button>
        <a class="btn o" href="<?= site_url('admin/fields') ?>">Batal</a>
    </div>
</form>
<?= $this->endSection() ?>