<?php use App\Models\BookingModel; ?>
<?= $this->extend('layouts/app') ?>

<?= $this->section('title') ?>Edit Booking #<?= (int) $booking['id'] ?> | FutsalHub<?= $this->endSection() ?>

<?= $this->section('content') ?>
<header class="ph">
    <div>
        <h1>Edit Jadwal Booking</h1>
        <p>Perbarui lapangan, tanggal, atau jam tanpa mengubah pemesan dan status.</p>
    </div>
    <a class="btn o" href="<?= site_url('admin/bookings/' . $booking['id']) ?>">Kembali ke detail</a>
</header>

<?php $errors = session('errors') ?? []; ?>
<div class="booking-edit-layout">
    <section class="card">
        <div class="booking-edit-summary">
            <span class="detail-eyebrow">Booking #<?= (int) $booking['id'] ?></span>
            <span
                class="pill <?= esc($booking['status']) ?>"><?= esc(['pending' => 'Menunggu', 'confirmed' => 'Dikonfirmasi', 'cancelled' => 'Dibatalkan'][$booking['status']] ?? ucfirst($booking['status'])) ?></span>
            <p><?= esc($booking['user_name']) ?> · <?= esc($booking['user_email']) ?></p>
        </div>
        <form method="post" action="<?= site_url('admin/bookings/' . $booking['id'] . '/update') ?>">
            <?= csrf_field() ?>
            <div class="fg">
                <label class="l" for="field_id">Lapangan</label>
                <select id="field_id" name="field_id" required class="<?= isset($errors['field_id']) ? 'bad' : '' ?>">
                    <?php foreach ($fields as $field): ?>
                        <option value="<?= (int) $field['id'] ?>" <?= (int) old('field_id', $booking['field_id']) === (int) $field['id'] ? 'selected' : '' ?>><?= esc($field['name']) ?> · Rp
                            <?= number_format((int) $field['price_per_hour'], 0, ',', '.') ?>/jam</option>
                    <?php endforeach; ?>
                </select>
                <?php if (isset($errors['field_id'])): ?>
                    <div class="err"><?= esc($errors['field_id']) ?></div><?php endif; ?>
            </div>
            <div class="fg">
                <label class="l" for="booking_date">Tanggal</label>
                <input id="booking_date" name="booking_date" type="date" min="<?= date('Y-m-d') ?>"
                    value="<?= esc(old('booking_date', substr($booking['booking_date'], 0, 10))) ?>" required
                    class="<?= isset($errors['booking_date']) ? 'bad' : '' ?>">
                <?php if (isset($errors['booking_date'])): ?>
                    <div class="err"><?= esc($errors['booking_date']) ?></div><?php endif; ?>
            </div>
            <div class="edit-time-grid">
                <div class="fg"><label class="l" for="start_time">Jam mulai</label><select id="start_time"
                        name="start_time" required><?php foreach (BookingModel::startSlots() as $time): ?>
                            <option value="<?= $time ?>" <?= substr(old('start_time', $booking['start_time']), 0, 5) === $time ? 'selected' : '' ?>><?= $time ?></option><?php endforeach; ?>
                    </select><?php if (isset($errors['start_time'])): ?>
                        <div class="err"><?= esc($errors['start_time']) ?></div><?php endif; ?>
                </div>
                <div class="fg"><label class="l" for="end_time">Jam selesai</label><select id="end_time" name="end_time"
                        required><?php foreach (BookingModel::endSlots() as $time): ?>
                            <option value="<?= $time ?>" <?= substr(old('end_time', $booking['end_time']), 0, 5) === $time ? 'selected' : '' ?>><?= $time ?></option><?php endforeach; ?>
                    </select><?php if (isset($errors['end_time'])): ?>
                        <div class="err"><?= esc($errors['end_time']) ?></div><?php endif; ?>
                </div>
            </div>
            <div class="form-actions"><button class="btn" type="submit" <?= $fields === [] ? 'disabled' : '' ?>>Simpan
                    perubahan jadwal</button><a class="btn o"
                    href="<?= site_url('admin/bookings/' . $booking['id']) ?>">Batal</a></div>
        </form>
    </section>
    <aside class="card edit-note">
        <span class="empty-icon"><?= icon('calendar-check') ?></span>
        <h2>Jadwal tetap aman</h2>
        <p>Sistem mengecek bentrok lagi saat disimpan. Booking lain yang menunggu atau dikonfirmasi akan mencegah jadwal
            yang sama.</p>
        <p>Harga total dihitung ulang mengikuti durasi dan harga lapangan baru. Pemesan dan status booking tidak
            berubah.</p>
    </aside>
</div>
<?= $this->endSection() ?>