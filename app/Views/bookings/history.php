<?php use App\Models\BookingModel; ?>
<?= $this->extend('layouts/app') ?>

<?= $this->section('title') ?>Riwayat Booking | FutsalHub<?= $this->endSection() ?>

<?= $this->section('content') ?>
<header class="ph">
    <div>
        <h1>Riwayat Booking</h1>
        <p>Semua pesanan lapangan Anda.</p>
    </div>
    <a class="btn" href="<?= site_url('lapangan') ?>"><?= icon('plus') ?>Booking lapangan</a>
</header>

<?php if ($bookings === []): ?>
    <div class="card empty">
        <h2>Belum ada booking</h2>
        <p>Pesanan lapangan Anda akan tampil di sini.</p>
        <a class="btn s" href="<?= site_url('lapangan') ?>">Cari lapangan</a>
    </div>
<?php else: ?>
    <div class="tw">
        <table>
            <thead>
                <tr>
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
                    <?php $statusLabel = ['pending' => 'Menunggu', 'confirmed' => 'Dikonfirmasi', 'cancelled' => 'Dibatalkan'][$booking['status']] ?? ucfirst($booking['status']); ?>
                    <tr>
                        <td><b><?= esc($booking['field_name']) ?></b></td>
                        <td><?= esc(date('d/m/Y', strtotime($booking['booking_date']))) ?></td>
                        <td><?= esc(substr($booking['start_time'], 0, 5)) ?>–<?= esc(substr($booking['end_time'], 0, 5)) ?></td>
                        <td>Rp <?= number_format((int) $booking['total_price'], 0, ',', '.') ?></td>
                        <td><span class="pill <?= esc($booking['status']) ?>"><?= esc($statusLabel) ?></span></td>
                        <td>
                            <?php if ($booking['status'] === BookingModel::STATUS_PENDING): ?>
                                <form method="post" action="<?= site_url('riwayat/' . $booking['id'] . '/batal') ?>"
                                    data-confirm="Batalkan booking ini?" data-label="Batalkan">
                                    <?= csrf_field() ?>
                                    <button class="btn d s" type="submit">Batalkan</button>
                                </form>
                            <?php else: ?>
                                <span class="muted">-</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
<?php endif; ?>
<?= $this->endSection() ?>