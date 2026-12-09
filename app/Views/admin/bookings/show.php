<?= $this->extend('layouts/app') ?>

<?= $this->section('title') ?>Detail Booking #<?= (int) $booking['id'] ?> | FutsalHub<?= $this->endSection() ?>

<?= $this->section('content') ?>
<header class="ph">
    <div>
        <h1>Detail Booking</h1>
        <p>Informasi lengkap pesanan #<?= (int) $booking['id'] ?>.</p>
    </div>
    <div class="form-actions"><a class="btn" href="<?= site_url('admin/bookings/' . $booking['id'] . '/edit') ?>">Edit
            jadwal</a><a class="btn o" href="<?= site_url('admin/bookings') ?>">Kembali ke data booking</a></div>
</header>

<?php $labels = ['pending' => 'Menunggu', 'confirmed' => 'Dikonfirmasi', 'cancelled' => 'Dibatalkan']; ?>
<div class="booking-detail-grid">
    <section class="card booking-detail-card">
        <div class="booking-detail-heading">
            <div><span class="detail-eyebrow">Booking #<?= (int) $booking['id'] ?></span>
                <h2><?= esc($booking['field_name']) ?></h2>
            </div>
            <span
                class="pill <?= esc($booking['status']) ?>"><?= esc($labels[$booking['status']] ?? ucfirst($booking['status'])) ?></span>
        </div>
        <dl class="detail-list">
            <div>
                <dt>Tanggal</dt>
                <dd><?= esc(date('d/m/Y', strtotime($booking['booking_date']))) ?></dd>
            </div>
            <div>
                <dt>Jam</dt>
                <dd><?= esc(substr($booking['start_time'], 0, 5)) ?>–<?= esc(substr($booking['end_time'], 0, 5)) ?></dd>
            </div>
            <div>
                <dt>Jenis lapangan</dt>
                <dd class="capitalize"><?= esc($booking['type']) ?></dd>
            </div>
            <div>
                <dt>Harga per jam</dt>
                <dd>Rp <?= number_format((int) $booking['price_per_hour'], 0, ',', '.') ?></dd>
            </div>
            <div>
                <dt>Durasi</dt>
                <dd><?= (int) substr($booking['end_time'], 0, 2) - (int) substr($booking['start_time'], 0, 2) ?> jam
                </dd>
            </div>
            <div class="detail-total">
                <dt>Total</dt>
                <dd>Rp <?= number_format((int) $booking['total_price'], 0, ',', '.') ?></dd>
            </div>
        </dl>
        <?php $nextStatus = $booking['status'] === 'confirmed' ? 'cancelled' : 'confirmed'; ?>
        <form method="post" action="<?= site_url('admin/bookings/' . $booking['id'] . '/status') ?>"
            data-confirm="Ubah status booking ini?" data-label="Ubah status">
            <?= csrf_field() ?><input type="hidden" name="status" value="<?= esc($nextStatus) ?>">
            <button class="btn o"
                type="submit"><?= $nextStatus === 'confirmed' ? 'Konfirmasi booking' : 'Batalkan booking' ?></button>
        </form>
    </section>
    <aside class="card booking-detail-card">
        <div class="booking-detail-heading">
            <div><span class="detail-eyebrow">Informasi pelanggan</span>
                <h2><?= esc($booking['user_name']) ?></h2>
            </div>
            <div class="av detail-avatar"><?= esc(strtoupper(mb_substr($booking['user_name'], 0, 1))) ?></div>
        </div>
        <dl class="detail-list">
            <div>
                <dt>Email</dt>
                <dd><?= esc($booking['user_email']) ?></dd>
            </div>
            <div>
                <dt>Nomor HP</dt>
                <dd><?= esc($booking['user_phone']) ?></dd>
            </div>
            <div>
                <dt>Dibuat</dt>
                <dd><?= esc(date('d/m/Y H:i', strtotime($booking['created_at']))) ?></dd>
            </div>
        </dl>
        <a class="btn o s" href="<?= site_url('admin/bookings?search=' . rawurlencode($booking['user_name'])) ?>">Lihat
            booking pelanggan ini</a>
    </aside>
</div>
<?= $this->endSection() ?>