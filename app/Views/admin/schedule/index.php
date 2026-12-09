<?= $this->extend('layouts/app') ?>

<?= $this->section('title') ?>Jadwal Lapangan | FutsalHub<?= $this->endSection() ?>

<?= $this->section('content') ?>
<header class="ph">
    <div>
        <h1>Jadwal Lapangan</h1>
        <p>Lihat ketersediaan harian dan atur jadwal booking.</p>
    </div>
    <a href="<?= site_url('admin/bookings') ?>" class="btn o">Data Booking</a>
</header>

<?php if ($fields === []): ?>
    <div class="card empty">
        <h2>Belum ada lapangan</h2>
        <p>Tambahkan lapangan sebelum mengatur jadwal.</p><a class="btn s"
            href="<?= site_url('admin/fields/create') ?>"><?= icon('plus') ?>Tambah lapangan</a>
    </div>
<?php else: ?>
    <form class="card schedule-filters" method="get" action="<?= site_url('admin/schedule') ?>">
        <div class="fg"><label class="l" for="schedule-field">Lapangan</label><select id="schedule-field"
                name="field_id"><?php foreach ($fields as $field): ?>
                    <option value="<?= (int) $field['id'] ?>" <?= $selectedField && (int) $selectedField['id'] === (int) $field['id'] ? 'selected' : '' ?>>
                        <?= esc($field['name']) ?>         <?= (int) $field['is_active'] === 1 ? '' : ' · nonaktif' ?>
                    </option>
                <?php endforeach; ?>
            </select></div>
        <div class="fg"><label class="l" for="schedule-month">Bulan</label><input id="schedule-month" type="month"
                name="month" value="<?= esc($month) ?>"></div>
        <input type="hidden" name="date" value="<?= esc($selectedDate) ?>">
        <button class="btn s" type="submit">Tampilkan jadwal</button>
    </form>

    <?php if ($selectedField): ?>
        <?php $queryBase = ['field_id' => $selectedField['id']]; ?>
        <section class="card schedule-calendar">
            <div class="calendar-heading">
                <div><span class="detail-eyebrow"><?= esc($selectedField['name']) ?></span>
                    <h2>Kalender <span><?= esc($monthLabel) ?></span></h2>
                </div>
                <div class="calendar-month">
                    <a class="btn o s" aria-label="Bulan sebelumnya"
                        href="<?= site_url('admin/schedule') . '?' . http_build_query($queryBase + ['month' => $previousMonth]) ?>">‹</a>
                    <strong><?= esc($monthLabel) ?></strong>
                    <a class="btn o s" aria-label="Bulan berikutnya"
                        href="<?= site_url('admin/schedule') . '?' . http_build_query($queryBase + ['month' => $nextMonth]) ?>">›</a>
                </div>
            </div>
            <div class="calendar-legend"><span><i class="legend-free"></i>Ada slot kosong</span><span><i
                        class="legend-booked"></i>Semua slot terisi</span><span><i class="legend-inactive"></i>Lapangan
                    nonaktif</span></div>
            <div class="calendar-scroll">
                <div class="calendar-grid calendar-weekdays">
                    <?php foreach ($weekdays as $weekday): ?><span><?= esc($weekday) ?></span><?php endforeach; ?>
                </div>
                <div class="calendar-grid calendar-days">
                    <?php foreach ($calendarDays as $day): ?>
                        <?php
                        $classes = ['calendar-day'];
                        if (!$day['inMonth'])
                            $classes[] = 'outside-month';
                        if ($day['selected'])
                            $classes[] = 'selected-day';
                        if ((int) $selectedField['is_active'] !== 1)
                            $classes[] = 'field-inactive';
                        $dayLink = site_url('admin/schedule') . '?' . http_build_query($queryBase + ['month' => $month, 'date' => $day['date']]);
                        ?>
                        <a class="<?= esc(implode(' ', $classes)) ?>" href="<?= esc($dayLink) ?>" <?= $day['today'] ? 'aria-current="date"' : '' ?>>
                            <span class="calendar-day-number"><?= esc($day['number']) ?></span>
                            <?php if ((int) $selectedField['is_active'] === 1): ?>
                                <?php if ($day['bookings'] === []): ?><span class="calendar-free">Slot
                                        tersedia</span><?php else: ?><span class="calendar-count"><?= count($day['bookings']) ?>
                                        booking</span><span
                                        class="calendar-event-preview"><?php foreach (array_slice($day['bookings'], 0, 2) as $booking): ?><span><?= esc(substr($booking['start_time'], 0, 5)) ?>
                                                <?= esc($booking['user_name']) ?></span><?php endforeach; ?></span><?php endif; ?>
                            <?php else: ?><span class="calendar-count">Nonaktif</span><?php endif; ?>
                        </a>
                    <?php endforeach; ?>
                </div>
            </div>
        </section>

        <section class="schedule-day-section">
            <div class="section-heading">
                <div>
                    <h2 class="section-title"><?= esc($selectedDateLabel) ?></h2>
                    <p class="muted"><?= $freeCount ?> dari <?= count($slots) ?> slot masih kosong</p>
                </div>
            </div>
            <?php if ($selectedBookings = array_filter($slots, static fn(array $slot): bool => $slot['booking'] !== null)): ?>
                <div class="day-bookings">
                    <?php $seen = [];
                    foreach ($selectedBookings as $slot):
                        $booking = $slot['booking'];
                        if (isset($seen[$booking['id']]))
                            continue;
                        $seen[$booking['id']] = true; ?>
                        <?php $label = ['pending' => 'Menunggu', 'confirmed' => 'Dikonfirmasi'][$booking['status']] ?? ucfirst($booking['status']); ?>
                        <article class="card day-booking">
                            <div class="day-booking-time">
                                <?= icon('clock') ?><strong><?= esc(substr($booking['start_time'], 0, 5)) ?>–<?= esc(substr($booking['end_time'], 0, 5)) ?></strong>
                            </div>
                            <div class="day-booking-person">
                                <b><?= esc($booking['user_name']) ?></b><span><?= esc($booking['user_email']) ?></span>
                            </div>
                            <span class="pill <?= esc($booking['status']) ?>"><?= esc($label) ?></span>
                            <div class="acts"><a class="btn o s" href="<?= site_url('admin/bookings/' . $booking['id']) ?>">Detail</a><a
                                    class="btn o s" href="<?= site_url('admin/bookings/' . $booking['id'] . '/edit') ?>">Edit</a></div>
                        </article>
                    <?php endforeach; ?>
                </div>
            <?php else: ?>
                <div class="card empty">
                    <h2>Belum ada booking di tanggal ini</h2>
                    <p>Slot di bawah masih tersedia untuk dipesan.</p>
                </div>
            <?php endif; ?>

            <div class="availability-slots">
                <?php foreach ($slots as $slot): ?>
                    <?php if ($slot['booking']): ?>
                        <a class="availability-slot is-booked"
                            href="<?= site_url('admin/bookings/' . $slot['booking']['id'] . '/edit') ?>">
                            <span><?= sprintf('%02d:00', $slot['hour']) ?></span><b><?= esc($slot['booking']['user_name']) ?></b><small><?= esc($slot['booking']['status']) ?>
                                · Edit booking</small>
                        </a>
                    <?php elseif ((int) $selectedField['is_active'] === 1): ?>
                        <div class="availability-slot is-free">
                            <span><?= sprintf('%02d:00', $slot['hour']) ?></span><b>Tersedia</b><small>Belum ada booking</small>
                        </div>
                    <?php else: ?>
                        <div class="availability-slot is-unavailable">
                            <span><?= sprintf('%02d:00', $slot['hour']) ?></span><b>Nonaktif</b><small>Lapangan tidak tersedia</small>
                        </div>
                    <?php endif; ?>
                <?php endforeach; ?>
            </div>
        </section>
    <?php endif; ?>
<?php endif; ?>
<?= $this->endSection() ?>