<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\BookingModel;
use App\Models\FieldModel;
use DateTimeImmutable;

/**
 * @property \CodeIgniter\HTTP\CLIRequest|\CodeIgniter\HTTP\IncomingRequest $request
 */
class ScheduleController extends BaseController
{
    private const MONTHS = [
        1 => 'Januari',
        2 => 'Februari',
        3 => 'Maret',
        4 => 'April',
        5 => 'Mei',
        6 => 'Juni',
        7 => 'Juli',
        8 => 'Agustus',
        9 => 'September',
        10 => 'Oktober',
        11 => 'November',
        12 => 'Desember',
    ];

    private const WEEKDAYS = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];

    public function index()
    {
        $fields = (new FieldModel())->orderBy('is_active', 'DESC')->orderBy('name')->findAll();
        $month = (string) $this->request->getGet('month');
        if (!preg_match('/^\d{4}-(0[1-9]|1[0-2])$/', $month)) {
            $month = date('Y-m');
        }
        $monthStart = DateTimeImmutable::createFromFormat('!Y-m-d', $month . '-01');
        $monthEnd = $monthStart->modify('last day of this month');

        $requestedFieldId = (int) $this->request->getGet('field_id');
        $selectedField = null;
        foreach ($fields as $field) {
            if ((int) $field['id'] === $requestedFieldId) {
                $selectedField = $field;
                break;
            }
        }
        if ($selectedField === null) {
            foreach ($fields as $field) {
                if ((int) $field['is_active'] === 1) {
                    $selectedField = $field;
                    break;
                }
            }
        }

        $requestedDate = (string) $this->request->getGet('date');
        $today = date('Y-m-d');
        $selectedDate = $this->isDate($requestedDate) && substr($requestedDate, 0, 7) === $month
            ? $requestedDate
            : (substr($today, 0, 7) === $month ? $today : $monthStart->format('Y-m-d'));
        $selectedDateObject = new DateTimeImmutable($selectedDate);

        $bookingsByDate = [];
        if ($selectedField !== null) {
            $monthBookings = (new BookingModel())->withDetails()
                ->where('bookings.field_id', $selectedField['id'])
                ->where('bookings.booking_date >=', $monthStart->format('Y-m-d'))
                ->where('bookings.booking_date <=', $monthEnd->format('Y-m-d'))
                ->where('bookings.status !=', BookingModel::STATUS_CANCELLED)
                ->orderBy('bookings.booking_date')
                ->orderBy('bookings.start_time')
                ->findAll();
            foreach ($monthBookings as $booking) {
                $bookingsByDate[substr($booking['booking_date'], 0, 10)][] = $booking;
            }
        }

        $calendarStart = $monthStart->modify('-' . ((int) $monthStart->format('N') - 1) . ' days');
        $calendarEnd = $monthEnd->modify('+' . (7 - (int) $monthEnd->format('N')) . ' days');
        $calendarDays = [];
        for ($day = $calendarStart; $day <= $calendarEnd; $day = $day->modify('+1 day')) {
            $date = $day->format('Y-m-d');
            $dayBookings = $bookingsByDate[$date] ?? [];
            $calendarDays[] = [
                'date' => $date,
                'number' => $day->format('j'),
                'inMonth' => $day->format('Y-m') === $month,
                'selected' => $date === $selectedDate,
                'today' => $date === $today,
                'bookings' => $dayBookings,
            ];
        }

        $selectedBookings = $bookingsByDate[$selectedDate] ?? [];
        $slots = [];
        foreach (BookingModel::HOURS as $hour) {
            $booking = null;
            foreach ($selectedBookings as $candidate) {
                if ((int) substr($candidate['start_time'], 0, 2) <= $hour && (int) substr($candidate['end_time'], 0, 2) > $hour) {
                    $booking = $candidate;
                    break;
                }
            }
            $slots[] = ['hour' => $hour, 'booking' => $booking];
        }

        return view('admin/schedule/index', [
            'fields' => $fields,
            'selectedField' => $selectedField,
            'month' => $month,
            'monthLabel' => self::MONTHS[(int) $monthStart->format('n')] . ' ' . $monthStart->format('Y'),
            'previousMonth' => $monthStart->modify('-1 month')->format('Y-m'),
            'nextMonth' => $monthStart->modify('+1 month')->format('Y-m'),
            'selectedDate' => $selectedDate,
            'selectedDateLabel' => self::WEEKDAYS[(int) $selectedDateObject->format('w')] . ', ' . $selectedDateObject->format('j') . ' ' . self::MONTHS[(int) $selectedDateObject->format('n')] . ' ' . $selectedDateObject->format('Y'),
            'calendarDays' => $calendarDays,
            'slots' => $slots,
            'freeCount' => \count(array_filter($slots, static fn(array $slot): bool => $slot['booking'] === null)),
            'weekdays' => ['Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab', 'Min'],
        ]);
    }

    private function isDate(string $value): bool
    {
        $date = DateTimeImmutable::createFromFormat('!Y-m-d', $value);
        return $date !== false && $date->format('Y-m-d') === $value;
    }
}