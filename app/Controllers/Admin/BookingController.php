<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\BookingModel;
use App\Models\FieldModel;
use CodeIgniter\Exceptions\PageNotFoundException;
use DateTimeImmutable;

class BookingController extends BaseController
{
    private const STATUSES = [
        BookingModel::STATUS_PENDING,
        BookingModel::STATUS_CONFIRMED,
        BookingModel::STATUS_CANCELLED,
    ];

    public function index()
    {
        $bookings = (new BookingModel())->withDetails();
        $search = trim(substr((string) $this->request->getGet('search'), 0, 100));
        $status = (string) $this->request->getGet('status');
        $date = (string) $this->request->getGet('date');

        if ($search !== '') {
            $bookings->groupStart()
                ->like('users.name', $search)
                ->orLike('users.phone', $search)
                ->orLike('fields.name', $search)
                ->groupEnd();
        }
        if (\in_array($status, self::STATUSES, true)) {
            $bookings->where('bookings.status', $status);
        } else {
            $status = '';
        }
        if ($this->isDate($date)) {
            $bookings->where('bookings.booking_date', $date);
        } else {
            $date = '';
        }

        return view('admin/bookings/index', [
            'bookings' => $bookings->orderBy('bookings.booking_date', 'DESC')->orderBy('bookings.start_time')->paginate(10),
            'pager' => $bookings->pager,
            'search' => $search,
            'status' => $status,
            'date' => $date,
            'statuses' => self::STATUSES,
        ]);
    }

    public function show(int $bookingId)
    {
        $booking = (new BookingModel())->withDetails()->where('bookings.id', $bookingId)->first();
        if ($booking === null) {
            throw PageNotFoundException::forPageNotFound();
        }

        return view('admin/bookings/show', ['booking' => $booking]);
    }

    public function edit(int $bookingId)
    {
        $booking = (new BookingModel())->withDetails()->where('bookings.id', $bookingId)->first();
        if ($booking === null) {
            throw PageNotFoundException::forPageNotFound();
        }

        return view('admin/bookings/edit', [
            'booking' => $booking,
            'fields' => (new FieldModel())->where('is_active', 1)->orderBy('name')->findAll(),
        ]);
    }

    public function update(int $bookingId)
    {
        $rules = [
            'field_id' => 'required|integer',
            'booking_date' => 'required|valid_date[Y-m-d]',
            'start_time' => 'required|in_list[' . implode(',', BookingModel::startSlots()) . ']',
            'end_time' => 'required|in_list[' . implode(',', BookingModel::endSlots()) . ']',
        ];
        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $fieldId = (int) $this->request->getPost('field_id');
        $date = (string) $this->request->getPost('booking_date');
        $start = (string) $this->request->getPost('start_time');
        $end = (string) $this->request->getPost('end_time');
        if (!$this->isDate($date) || $date < date('Y-m-d')) {
            return redirect()->back()->withInput()->with('errors', ['booking_date' => 'Tanggal tidak boleh di masa lalu.']);
        }
        if ($end <= $start) {
            return redirect()->back()->withInput()->with('errors', ['end_time' => 'Jam selesai harus setelah jam mulai.']);
        }

        $db = db_connect();
        $bookings = new BookingModel();
        $db->transBegin();
        $lock = $db->DBDriver === 'MySQLi' ? ' FOR UPDATE' : '';
        $booking = $db->query('SELECT id, status FROM bookings WHERE id = ?' . $lock, [$bookingId])->getRowArray();
        if ($booking === null) {
            $db->transRollback();
            throw PageNotFoundException::forPageNotFound();
        }
        $field = $db->query('SELECT id, is_active, price_per_hour FROM fields WHERE id = ?' . $lock, [$fieldId])->getRowArray();
        if ($field === null || (int) $field['is_active'] !== 1) {
            $db->transRollback();
            return redirect()->back()->withInput()->with('errors', ['field_id' => 'Lapangan tidak tersedia.']);
        }
        if ($booking['status'] !== BookingModel::STATUS_CANCELLED && $bookings->isConflict($fieldId, $date, $start, $end, $bookingId)) {
            $db->transRollback();
            return redirect()->back()->withInput()->with('errors', ['booking_date' => 'Jadwal tersebut sudah terbooking.']);
        }

        $duration = (int) substr($end, 0, 2) - (int) substr($start, 0, 2);
        $updated = $bookings->update($bookingId, [
            'field_id' => $fieldId,
            'booking_date' => $date,
            'start_time' => $start,
            'end_time' => $end,
            'total_price' => $duration * (int) $field['price_per_hour'],
        ]);
        if (!$updated || !$db->transStatus()) {
            $db->transRollback();
            return redirect()->back()->withInput()->with('errors', ['status' => 'Perubahan jadwal gagal disimpan.']);
        }
        $db->transCommit();

        return redirect()->to('/admin/bookings/' . $bookingId)->with('success', 'Jadwal booking berhasil diperbarui.');
    }

    public function updateStatus(int $bookingId)
    {
        $status = (string) $this->request->getPost('status');
        if (!\in_array($status, self::STATUSES, true)) {
            return redirect()->back()->with('errors', ['status' => 'Status booking tidak valid.']);
        }

        $db = db_connect();
        $bookings = new BookingModel();
        $db->transBegin();
        $lock = $db->DBDriver === 'MySQLi' ? ' FOR UPDATE' : '';
        $booking = $db->query('SELECT id, field_id, booking_date, start_time, end_time FROM bookings WHERE id = ?' . $lock, [$bookingId])->getRowArray();
        if ($booking === null) {
            $db->transRollback();
            throw PageNotFoundException::forPageNotFound();
        }

        if ($status !== BookingModel::STATUS_CANCELLED) {
            $db->query('SELECT id FROM fields WHERE id = ?' . $lock, [$booking['field_id']])->getRowArray();
            if ($bookings->isConflict((int) $booking['field_id'], $booking['booking_date'], $booking['start_time'], $booking['end_time'], $bookingId)) {
                $db->transRollback();
                return redirect()->back()->with('errors', ['status' => 'Status tidak dapat diaktifkan karena jadwal bertabrakan dengan booking lain.']);
            }
        }

        if (!$bookings->update($bookingId, ['status' => $status]) || !$db->transStatus()) {
            $db->transRollback();
            return redirect()->back()->with('errors', ['status' => 'Status booking gagal diperbarui.']);
        }
        $db->transCommit();

        return redirect()->back()->with('success', 'Status booking berhasil diperbarui.');
    }

    public function destroy(int $bookingId)
    {
        $bookings = new BookingModel();
        if ($bookings->find($bookingId) === null) {
            throw PageNotFoundException::forPageNotFound();
        }
        $bookings->delete($bookingId);

        return redirect()->to('/admin/bookings')->with('success', 'Booking berhasil dihapus.');
    }

    private function isDate(string $value): bool
    {
        $date = DateTimeImmutable::createFromFormat('!Y-m-d', $value);
        return $date !== false && $date->format('Y-m-d') === $value;
    }
}