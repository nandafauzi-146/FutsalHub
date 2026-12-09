<?= $this->extend('layouts/app') ?>

<?= $this->section('title') ?>Data Booking | FutsalHub<?= $this->endSection() ?>

<?= $this->section('content') ?>
<header class="ph">
    <div>
        <h1>Data Booking</h1>
        <p>Pantau dan kelola semua pesanan.</p>
    </div>
</header>

<form method="get" action="<?= site_url('admin/bookings') ?>" class="bar booking-filters">
    <input type="search" name="search" value="<?= esc($search) ?>" placeholder="Nama pemesan, nomor HP, lapangan"
        aria-label="Cari booking">
    <input type="date" name="date" value="<?= esc($date) ?>" aria-label="Filter tanggal">
    <?php if ($status !== ''): ?><input type="hidden" name="status" value="<?= esc($status) ?>"><?php endif; ?>
    <div class="filter-actions"><button class="btn s" type="submit">Terapkan filter</button><a class="btn o s"
            href="<?= site_url('admin/bookings') ?>">Atur ulang</a></div>
</form>

<nav class="chips status-filters" aria-label="Filter status booking">
    <a class="chip <?= $status === '' ? 'on' : '' ?>" href="<?= site_url('admin/bookings') ?>">Semua</a>
    <?php foreach ($statuses as $filterStatus): ?>
        <?php $label = ['pending' => 'Menunggu', 'confirmed' => 'Dikonfirmasi', 'cancelled' => 'Dibatalkan'][$filterStatus]; ?>
        <a class="chip <?= $status === $filterStatus ? 'on' : '' ?>"
            href="<?= site_url('admin/bookings?status=' . $filterStatus) ?>"><?= esc($label) ?></a>
    <?php endforeach; ?>
</nav>

<?php if ($bookings === []): ?>
    <div class="card empty">
        <h2>Booking tidak ditemukan</h2>
        <p>Ubah filter atau kata pencarian untuk melihat hasil lain.</p>
    </div>
<?php else: ?>
    <div class="tw">
        <table>
            <thead>
                <tr>
                    <th>Pemesan</th>
                    <th>Lapangan</th>
                    <th>Tanggal</th>
                    <th>Jam</th>
                    <th>Total</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($bookings as $booking): ?>
                    <?php
                    $labels = ['pending' => 'Menunggu', 'confirmed' => 'Dikonfirmasi', 'cancelled' => 'Dibatalkan'];
                    $nextStatus = $booking['status'] === 'confirmed' ? 'cancelled' : 'confirmed';
                    $actionLabel = ['pending' => 'Konfirmasi', 'confirmed' => 'Batalkan', 'cancelled' => 'Aktifkan'][$booking['status']] ?? 'Ubah status';
                    ?>
                    <tr>
                        <td><b><?= esc($booking['user_name']) ?></b><br><span
                                class="muted"><?= esc($booking['user_phone']) ?></span></td>
                        <td><?= esc($booking['field_name']) ?></td>
                        <td><?= esc(date('d/m/Y', strtotime($booking['booking_date']))) ?></td>
                        <td><?= esc(substr($booking['start_time'], 0, 5)) ?>–<?= esc(substr($booking['end_time'], 0, 5)) ?></td>
                        <td>Rp <?= number_format((int) $booking['total_price'], 0, ',', '.') ?></td>
                        <td>
                            <form method="post" action="<?= site_url('admin/bookings/' . $booking['id'] . '/status') ?>"
                                data-confirm="<?= esc($actionLabel) ?> booking ini?" data-label="<?= esc($actionLabel) ?>">
                                <?= csrf_field() ?><input type="hidden" name="status" value="<?= esc($nextStatus) ?>">
                                <button class="pill status-trigger <?= esc($booking['status']) ?>" type="submit"
                                    aria-label="<?= esc($labels[$booking['status']] ?? $booking['status']) ?>. Klik untuk <?= esc(strtolower($actionLabel)) ?> booking"><?= esc($labels[$booking['status']] ?? ucfirst($booking['status'])) ?></button>
                            </form>
                        </td>
                        <td>
                            <div class="acts">
                                <a class="btn o s" href="<?= site_url('admin/bookings/' . $booking['id']) ?>">Detail</a>
                                <a class="btn o s" href="<?= site_url('admin/bookings/' . $booking['id'] . '/edit') ?>">Edit</a>
                                <form method="post" action="<?= site_url('admin/bookings/' . $booking['id'] . '/delete') ?>"
                                    data-confirm="Hapus booking ini?" data-label="Hapus">
                                    <?= csrf_field() ?><button class="btn d s" type="submit">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <?= $pager->links() ?>
<?php endif; ?>
<?= $this->endSection() ?>