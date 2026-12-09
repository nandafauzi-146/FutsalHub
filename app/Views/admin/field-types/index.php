<?= $this->extend('layouts/app') ?>

<?= $this->section('title') ?>Jenis Permukaan | FutsalHub<?= $this->endSection() ?>

<?= $this->section('content') ?>
<header class="ph">
    <div>
        <h1>Jenis Permukaan</h1>
        <p>Kelola pilihan jenis permukaan untuk lapangan.</p>
    </div>
    <div class="section-links">
        <a class="btn o" href="<?= site_url('admin/fields') ?>">Data lapangan</a>
        <a class="btn" href="<?= site_url('admin/field-types/create') ?>"><?= icon('plus') ?>Tambah jenis</a>
    </div>
</header>

<?php if ($types === []): ?>
    <div class="card empty">
        <h2>Belum ada jenis permukaan</h2>
        <p>Tambahkan jenis permukaan agar bisa dipilih saat membuat lapangan.</p>
    </div>
<?php else: ?>
    <div class="tw">
        <table>
            <thead>
                <tr>
                    <th>Jenis permukaan</th>
                    <th>Lapangan menggunakan</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($types as $type): ?>
                    <?php $usageCount = $usageCounts[$type['name']] ?? 0; ?>
                    <tr>
                        <td><b><?= esc($type['name']) ?></b></td>
                        <td><?= $usageCount ?> lapangan</td>
                        <td>
                            <div class="acts">
                                <a class="btn o s" href="<?= site_url('admin/field-types/' . $type['id'] . '/edit') ?>">Edit</a>
                                <form method="post" action="<?= site_url('admin/field-types/' . $type['id'] . '/delete') ?>"
                                    data-confirm="Hapus jenis permukaan ini?" data-label="Hapus">
                                    <?= csrf_field() ?>
                                    <button class="btn d s" type="submit" <?= $usageCount > 0 ? 'disabled title="Masih digunakan oleh lapangan"' : '' ?>>Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
<?php endif; ?>
<?= $this->endSection() ?>