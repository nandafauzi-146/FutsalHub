<?php use App\Models\BookingModel; ?>
<?= $this->extend('layouts/app') ?>

<?= $this->section('title') ?>Booking <?= esc($field['name']) ?> | FutsalHub<?= $this->endSection() ?>

<?= $this->section('content') ?>
<header class="ph centered">
    <div>
        <h1>Booking <?= esc($field['name']) ?></h1>
        <p>Pilih tanggal, jam mulai, dan jam selesai. Durasi minimal satu jam.</p>
    </div>
</header>

<div class="two">
    <section class="card">
        <form method="get" action="<?= site_url('booking/' . $field['id'] . '/create') ?>" class="date-picker">
            <div class="fg">
                <label class="l" for="booking-date">Tanggal</label>
                <input id="booking-date" type="date" name="date" min="<?= date('Y-m-d') ?>" value="<?= esc($date) ?>">
            </div>
            <button class="btn o s" type="submit">Lihat jadwal</button>
        </form>

        <?php $errors = session('errors') ?? []; ?>
        <?php if (isset($errors['status'])): ?>
            <div class="err"><?= esc($errors['status']) ?></div><?php endif; ?>
        <form method="post" action="<?= site_url('booking/' . $field['id']) ?>">
            <?= csrf_field() ?>
            <input type="hidden" name="booking_date" value="<?= esc(old('booking_date', $date)) ?>">
            <div class="edit-time-grid">
                <div class="fg">
                    <label class="l" for="start-time">Jam mulai</label>
                    <select id="start-time" name="start_time" class="<?= isset($errors['start_time']) ? 'bad' : '' ?>"
                        required>
                        <option value="">Pilih jam</option>
                        <?php foreach ($hours as $hour): ?>
                            <?php $time = sprintf('%02d:00', $hour); ?>
                            <option value="<?= $time ?>" <?= in_array($hour, $taken, true) ? 'disabled' : '' ?>
                                <?= old('start_time') === $time ? 'selected' : '' ?>>
                                <?= $time ?>    <?= in_array($hour, $taken, true) ? ' · penuh' : '' ?></option>
                        <?php endforeach; ?>
                    </select>
                    <?php if (isset($errors['start_time'])): ?>
                        <div class="err"><?= esc($errors['start_time']) ?></div><?php endif; ?>
                </div>
                <div class="fg">
                    <label class="l" for="end-time">Jam selesai</label>
                    <select id="end-time" name="end_time" class="<?= isset($errors['end_time']) ? 'bad' : '' ?>"
                        required>
                        <option value="">Pilih jam</option>
                        <?php foreach (BookingModel::endSlots() as $time): ?>
                            <option value="<?= $time ?>" <?= old('end_time') === $time ? 'selected' : '' ?>><?= $time ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                    <?php if (isset($errors['end_time'])): ?>
                        <div class="err"><?= esc($errors['end_time']) ?></div><?php endif; ?>
                </div>
            </div>
            <div class="leg"><span><i class="selected-key"></i>Slot tersedia</span><span><i class="taken-key"></i>Slot
                    terisi</span></div>
            <div class="booking-actions">
                <button class="btn" type="submit">Konfirmasi booking</button>
                <a class="btn o" href="<?= site_url('lapangan') ?>">Kembali</a>
            </div>
        </form>
    </section>

    <aside class="card sum" aria-live="polite">
        <h2>Ringkasan</h2>
        <div><span>Lapangan</span><span><?= esc($field['name']) ?></span></div>
        <div><span>Jenis</span><span class="capitalize"><?= esc($field['type']) ?></span></div>
        <div><span>Harga</span><span>Rp <?= number_format((int) $field['price_per_hour'], 0, ',', '.') ?>/jam</span>
        </div>
        <div><span>Tanggal</span><span><?= esc(date('d/m/Y', strtotime($date))) ?></span></div>
        <div><span>Jam</span><span>08:00–23:00</span></div>
    </aside>
</div>
<?= $this->endSection() ?>