<?= $this->extend('layouts/app') ?>

<?= $this->section('title') ?>Dashboard Admin | FutsalHub<?= $this->endSection() ?>

<?= $this->section('content') ?>
<header class="ph">
    <div>
        <h1>Dashboard</h1>
        <p>Ringkasan aktivitas booking.</p>
    </div>
</header>

<div class="stats">
    <a class="card st" href="<?= site_url('admin/fields') ?>">
        <span class="ic"><?= icon('grid') ?></span>
        <div><span>Total lapangan</span><b><?= number_format($totalFields) ?></b></div>
    </a>
    <div class="card st">
        <span class="ic"><?= icon('users') ?></span>
        <div><span>Total pengguna</span><b><?= number_format($totalUsers) ?></b></div>
    </div>
    <a class="card st" href="<?= site_url('admin/bookings?status=pending') ?>">
        <span class="ic"><?= icon('alert') ?></span>
        <div><span>Booking menunggu</span><b><?= number_format($pending) ?></b></div>
    </a>
    <a class="card st" href="<?= site_url('admin/bookings?status=confirmed') ?>">
        <span class="ic"><?= icon('cash') ?></span>
        <div><span>Pendapatan terkonfirmasi</span><b>Rp <?= number_format((int) $revenue, 0, ',', '.') ?></b></div>
    </a>
</div>

<div class="section-heading">
    <div>
        <h2 class="section-title">Booking terbaru</h2>
        <p class="muted">Pesanan terakhir yang masuk.</p>
    </div>
    <div class="section-links"><a href="<?= site_url('admin/bookings') ?>">Semua booking →</a><a
            href="<?= site_url('admin/schedule') ?>">Kalender lapangan →</a></div>
</div>
<?php if ($recent === []): ?>
    <div class="card empty">
        <h2>Belum ada booking</h2>
        <p>Pesanan terbaru akan muncul di sini.</p>
    </div>
<?php else: ?>
    <div class="tw">
        <table>
            <thead>
                <tr>
                    <th>Pemesan</th>
                    <th>Lapangan</th>
                    <th>Tanggal</th>
                    <th>Total</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($recent as $booking): ?>
                    <?php $label = ['pending' => 'Menunggu', 'confirmed' => 'Dikonfirmasi', 'cancelled' => 'Dibatalkan'][$booking['status']] ?? ucfirst($booking['status']); ?>
                    <tr>
                        <td><?= esc($booking['user_name']) ?></td>
                        <td><?= esc($booking['field_name']) ?></td>
                        <td><?= esc(date('d/m/Y', strtotime($booking['booking_date']))) ?></td>
                        <td>Rp <?= number_format((int) $booking['total_price'], 0, ',', '.') ?></td>
                        <td><span class="pill <?= esc($booking['status']) ?>"><?= esc($label) ?></span></td>
                        <td>
                            <div class="acts"><a class="btn o s"
                                    href="<?= site_url('admin/bookings/' . $booking['id']) ?>">Detail</a><a class="btn o s"
                                    href="<?= site_url('admin/bookings/' . $booking['id'] . '/edit') ?>">Edit</a></div>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
<?php endif; ?>
<?= $this->endSection() ?>