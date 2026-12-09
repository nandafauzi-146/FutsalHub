<?= $this->extend('layouts/app') ?>

<?= $this->section('title') ?>Data Lapangan | FutsalHub<?= $this->endSection() ?>

<?= $this->section('content') ?>
<header class="ph">
    <div>
        <h1>Data Lapangan</h1>
        <p>Atur harga, jenis, dan ketersediaan lapangan.</p>
    </div>
    <div class="section-links">
        <button class="btn o" type="button" data-open-field-types>Kelola jenis permukaan</button>
        <a class="btn" href="<?= site_url('admin/fields/create') ?>"><?= icon('plus') ?>Tambah lapangan</a>
    </div>
</header>

<dialog class="field-type-modal" data-field-type-modal aria-labelledby="field-type-modal-title">
    <div class="field-type-modal-card">
        <header class="field-type-modal-header">
            <div>
                <h2 id="field-type-modal-title">Jenis Permukaan</h2>
                <p>Kelola pilihan permukaan lapangan.</p>
            </div>
            <button class="icon-button" type="button" data-close-field-types aria-label="Tutup popup">&times;</button>
        </header>

        <?php $errors = session('errors') ?? []; ?>
        <form class="field-type-add" method="post" action="<?= site_url('admin/field-types') ?>">
            <?= csrf_field() ?>
            <div class="fg">
                <label class="l" for="field-type-name">Nama jenis permukaan</label>
                <input id="field-type-name" name="name" value="<?= esc(old('name')) ?>" required maxlength="100"
                    class="<?= isset($errors['name']) ? 'bad' : '' ?>">
                <?php if (isset($errors['name'])): ?>
                    <div class="err"><?= esc($errors['name']) ?></div><?php endif; ?>
            </div>
            <button class="btn s" type="submit"><?= icon('plus') ?>Tambah</button>
        </form>

        <?php if ($fieldTypes === []): ?>
            <div class="empty field-type-empty">Belum ada jenis permukaan.</div>
        <?php else: ?>
            <div class="field-type-list">
                <?php foreach ($fieldTypes as $fieldType): ?>
                    <?php $usageCount = $fieldTypeUsage[$fieldType['name']] ?? 0; ?>
                    <div class="field-type-row" data-field-type-row>
                        <div class="field-type-view">
                            <div><strong><?= esc($fieldType['name']) ?></strong><span><?= $usageCount ?> lapangan
                                    menggunakan</span></div>
                            <div class="acts">
                                <button class="btn o s" type="button" data-edit-field-type>Edit</button>
                                <form method="post"
                                    action="<?= site_url('admin/field-types/' . $fieldType['id'] . '/delete') ?>"
                                    data-confirm="Hapus jenis permukaan ini?" data-label="Hapus">
                                    <?= csrf_field() ?>
                                    <button class="btn d s" type="submit" <?= $usageCount > 0 ? 'disabled title="Masih digunakan oleh lapangan"' : '' ?>>Hapus</button>
                                </form>
                            </div>
                        </div>
                        <form class="field-type-edit" method="post"
                            action="<?= site_url('admin/field-types/' . $fieldType['id'] . '/update') ?>">
                            <?= csrf_field() ?>
                            <input name="name" value="<?= esc($fieldType['name']) ?>" required maxlength="100"
                                aria-label="Nama jenis permukaan">
                            <button class="btn s" type="submit">Simpan</button>
                            <button class="btn o s" type="button" data-cancel-edit>Batal</button>
                        </form>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</dialog>

<?php if ($fields === []): ?>
    <div class="card empty">
        <h2>Belum ada lapangan</h2>
        <p>Tambahkan lapangan untuk mulai menerima booking.</p>
    </div>
<?php else: ?>
    <div class="tw">
        <table>
            <thead>
                <tr>
                    <th>Nama</th>
                    <th>Jenis</th>
                    <th>Harga / jam</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($fields as $field): ?>
                    <tr>
                        <td><b><?= esc($field['name']) ?></b></td>
                        <td class="capitalize"><?= esc($field['type']) ?></td>
                        <td>Rp <?= number_format((int) $field['price_per_hour'], 0, ',', '.') ?></td>
                        <td><span
                                class="pill <?= (int) $field['is_active'] === 1 ? '' : 'cancelled' ?>"><?= (int) $field['is_active'] === 1 ? 'Aktif' : 'Nonaktif' ?></span>
                        </td>
                        <td>
                            <div class="acts">
                                <a class="btn o s" href="<?= site_url('admin/fields/' . $field['id'] . '/edit') ?>">Edit</a>
                                <form method="post" action="<?= site_url('admin/fields/' . $field['id'] . '/delete') ?>"
                                    data-confirm="Hapus lapangan ini? Booking terkait juga akan terhapus." data-label="Hapus">
                                    <?= csrf_field() ?>
                                    <button class="btn d s" type="submit">Hapus</button>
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