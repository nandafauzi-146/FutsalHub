<?php use App\Models\FieldModel; ?>
<?= $this->extend('layouts/app') ?>

<?= $this->section('title') ?>Pilih Lapangan | FutsalHub<?= $this->endSection() ?>

<?= $this->section('content') ?>
<header class="hero">
    <h1>Temukan lapangan</h1>
    <p>Pilih lapangan dan waktu bermain. Jadwal yang sudah menunggu konfirmasi atau dikonfirmasi tidak dapat dipesan
        kembali.</p>
</header>

<form class="bar search-bar" method="get" action="<?= site_url('lapangan') ?>">
    <input type="search" name="q" value="<?= esc($search) ?>" placeholder="Cari nama atau fasilitas"
        aria-label="Cari lapangan">
    <select name="type" aria-label="Filter jenis lapangan">
        <option value="">Semua jenis</option>
        <?php foreach ($types as $type): ?>
            <option value="<?= esc($type) ?>" <?= $selectedType === $type ? 'selected' : '' ?>><?= esc(ucfirst($type)) ?>
            </option>
        <?php endforeach; ?>
    </select>
    <button class="btn s" type="submit"><?= icon('search') ?>Cari</button>
</form>

<?php if ($fields === []): ?>
    <div class="card empty">
        <h2>Lapangan tidak ditemukan</h2>
        <p>Ubah pencarian atau filter jenis lapangan.</p>
        <a class="btn o s" href="<?= site_url('lapangan') ?>">Atur ulang</a>
    </div>
<?php else: ?>
    <div class="grid">
        <?php foreach ($fields as $field): ?>
            <article class="card fc">
                <div class="pitch <?= esc(FieldModel::TYPE_CLASS[$field['type']] ?? '') ?>">
                    <span><?= esc($field['type']) ?></span>
                </div>
                <div class="fb">
                    <h2><?= esc($field['name']) ?></h2>
                    <p><?= esc($field['description'] ?: 'Siap digunakan untuk sesi futsal Anda.') ?></p>
                    <div class="pr">
                        <b>Rp <?= number_format((int) $field['price_per_hour'], 0, ',', '.') ?><small> / jam</small></b>
                        <a class="btn s" href="<?= site_url('booking/' . $field['id'] . '/create') ?>">Pilih jadwal</a>
                    </div>
                </div>
            </article>
        <?php endforeach; ?>
    </div>
<?php endif; ?>
<?= $this->endSection() ?>