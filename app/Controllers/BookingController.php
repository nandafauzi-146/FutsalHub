<?php

namespace App\Controllers;

use App\Models\BookingModel;
use App\Models\FieldModel;
use CodeIgniter\Exceptions\PageNotFoundException;
use CodeIgniter\HTTP\ResponseInterface;
use DateTimeImmutable;

/**
 * @property ResponseInterface $response
 */
class BookingController extends BaseController
{
    public function create(int $fieldId)
    {
        $field = (new FieldModel())->where('is_active', 1)->find($fieldId);
        if ($field === null) {
            throw PageNotFoundException::forPageNotFound();
        }

        $date = $this->validBookingDate($this->request->getGet('date')) ?? date('Y-m-d');
        $bookings = (new BookingModel())->activeOn($fieldId, $date);
        $taken = [];

        foreach ($bookings as $booking) {
            $firstHour = (int) substr($booking['start_time'], 0, 2);
            $lastHour = (int) substr($booking['end_time'], 0, 2);
            for ($hour = $firstHour; $hour < $lastHour; $hour++) {
                $taken[] = $hour;
            }
        }

        return view('bookings/create', [
            'field' => $field,
            'date' => $date,
            'hours' => BookingModel::HOURS,
            'taken' => array_values(array_unique($taken)),
        ]);
    }

    public function store(int $fieldId)
    {
        $field = (new FieldModel())->where('is_active', 1)->find($fieldId);
        if ($field === null) {
            throw PageNotFoundException::forPageNotFound();
        }

        $startSlots = implode(',', BookingModel::startSlots());
        $endSlots = implode(',', BookingModel::endSlots());
        $rules = [
            'booking_date' => 'required|valid_date[Y-m-d]',
            'start_time' => 'required|in_list[' . $startSlots . ']',
            'end_time' => 'required|in_list[' . $endSlots . ']',
        ];
        $messages = [
            'booking_date' => [
                'required' => 'Tanggal booking wajib dipilih.',
                'valid_date' => 'Tanggal booking tidak valid.',
            ],
            'start_time' => [
                'required' => 'Jam mulai wajib dipilih.',
                'in_list' => 'Jam mulai tidak valid.',
            ],
            'end_time' => [
                'required' => 'Jam selesai wajib dipilih.',
                'in_list' => 'Jam selesai tidak valid.',
            ],
        ];

        if (!$this->validate($rules, $messages)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $date = (string) $this->request->getPost('booking_date');
        $start = (string) $this->request->getPost('start_time');
        $end = (string) $this->request->getPost('end_time');
        if ($this->validBookingDate($date) !== $date) {
            return redirect()->back()->withInput()->with('errors', ['booking_date' => 'Tanggal tidak boleh di masa lalu.']);
        }
        if ($end <= $start) {
            return redirect()->back()->withInput()->with('errors', ['end_time' => 'Jam selesai harus setelah jam mulai.']);
        }

        $db = db_connect();
        $bookings = new BookingModel();
        $db->transBegin();

        $lock = $db->DBDriver === 'MySQLi' ? ' FOR UPDATE' : '';
        $lockedField = $db->query('SELECT id, is_active, price_per_hour FROM fields WHERE id = ?' . $lock, [$fieldId])->getRowArray();
        if ($lockedField === null || (int) $lockedField['is_active'] !== 1) {
            $db->transRollback();
            throw PageNotFoundException::forPageNotFound();
        }

        if ($bookings->isConflict($fieldId, $date, $start, $end)) {
            $db->transRollback();
            return redirect()->back()->withInput()->with('errors', ['start_time' => 'Jadwal sudah dibooking, pilih jam lain.']);
        }

        $duration = (int) substr($end, 0, 2) - (int) substr($start, 0, 2);
        $inserted = $bookings->insert([
            'user_id' => (int) session('userId'),
            'field_id' => $fieldId,
            'booking_date' => $date,
            'start_time' => $start,
            'end_time' => $end,
            'total_price' => $duration * (int) $lockedField['price_per_hour'],
            'status' => BookingModel::STATUS_PENDING,
        ]);

        if ($inserted === false || !$db->transStatus()) {
            $db->transRollback();
            return redirect()->back()->withInput()->with('errors', ['status' => 'Booking gagal disimpan. Silakan coba kembali.']);
        }

        $db->transCommit();

        return redirect()->to('/riwayat')->with('success', 'Booking berhasil dibuat dan menunggu konfirmasi admin.');
    }

    public function history()
    {
        return view('bookings/history', [
            'bookings' => (new BookingModel())->getByUser((int) session('userId')),
        ]);
    }

    public function cancel(int $bookingId)
    {
        $db = db_connect();
        $bookings = new BookingModel();
        $db->transBegin();
        $lock = $db->DBDriver === 'MySQLi' ? ' FOR UPDATE' : '';
        $booking = $db->query('SELECT user_id, status FROM bookings WHERE id = ?' . $lock, [$bookingId])->getRowArray();

        if ($booking === null) {
            $db->transRollback();
            throw PageNotFoundException::forPageNotFound();
        }
        if ((int) $booking['user_id'] !== (int) session('userId')) {
            $db->transRollback();
            return $this->response->setStatusCode(403)->setBody('Anda tidak dapat membatalkan booking pengguna lain.');
        }
        if ($booking['status'] !== BookingModel::STATUS_PENDING) {
            $db->transRollback();
            return redirect()->to('/riwayat')->with('errors', ['status' => 'Hanya booking yang menunggu konfirmasi yang dapat dibatalkan.']);
        }

        if (!$bookings->update($bookingId, ['status' => BookingModel::STATUS_CANCELLED]) || !$db->transStatus()) {
            $db->transRollback();
            return redirect()->to('/riwayat')->with('errors', ['status' => 'Booking gagal dibatalkan. Silakan coba kembali.']);
        }
        $db->transCommit();

        return redirect()->to('/riwayat')->with('success', 'Booking berhasil dibatalkan.');
    }

    private function validBookingDate(mixed $value): ?string
    {
        if (!\is_string($value)) {
            return null;
        }

        $date = DateTimeImmutable::createFromFormat('!Y-m-d', $value);
        if ($date === false || $date->format('Y-m-d') !== $value || $value < date('Y-m-d')) {
            return null;
        }

        return $value;
    }
}