<?php

namespace App\Models;

use CodeIgniter\Model;

class BookingModel extends Model
{
    protected $table = 'bookings';
    protected $primaryKey = 'id';
    protected $useAutoIncrement = true;
    protected $returnType = 'array';

    protected $allowedFields = [
        'user_id',
        'field_id',
        'booking_date',
        'start_time',
        'end_time',
        'total_price',
        'status',
    ];

    protected $useTimestamps = true;
    protected $dateFormat = 'datetime';
    protected $createdField = 'created_at';
    protected $updatedField = 'updated_at';

    protected $validationRules = [
        'user_id' => 'required|integer',
        'field_id' => 'required|integer',
        'booking_date' => 'required|valid_date[Y-m-d]',
        'start_time' => 'required',
        'end_time' => 'required',
        'total_price' => 'required|integer',
    ];

    // Booking beserta nama user dan nama lapangan (pengganti relasi Eloquent)
    public function withDetails()
    {
        return $this->select('bookings.*, users.name AS user_name, users.email AS user_email, users.phone AS user_phone, fields.name AS field_name, fields.type, fields.price_per_hour')
            ->join('users', 'users.id = bookings.user_id')
            ->join('fields', 'fields.id = bookings.field_id');
    }

    // Riwayat booking milik satu user
    public function getByUser(int $userId): array
    {
        return $this->withDetails()
            ->where('bookings.user_id', $userId)
            ->orderBy('bookings.booking_date', 'DESC')
            ->findAll();
    }

    // Cek bentrok jadwal pada lapangan dan tanggal yang sama
    public function isConflict(int $fieldId, string $date, string $start, string $end, ?int $exceptBookingId = null): bool
    {
        $query = $this->where('field_id', $fieldId)
            ->where('booking_date', $date)
            ->whereIn('status', [self::STATUS_PENDING, self::STATUS_CONFIRMED])
            ->where('start_time <', $end)
            ->where('end_time >', $start);

        if ($exceptBookingId !== null) {
            $query->where('id !=', $exceptBookingId);
        }

        return $query->countAllResults() > 0;
    }

    // Booking pending yang lewat batas waktu (untuk command pembatalan otomatis)
    public function getExpiredPending(int $hours = 24): array
    {
        $limit = date('Y-m-d H:i:s', strtotime("-{$hours} hours"));

        return $this->where('status', 'pending')
            ->where('created_at <', $limit)
            ->findAll();
    }

    public const STATUS_PENDING = 'pending';
    public const STATUS_CONFIRMED = 'confirmed';
    public const STATUS_CANCELLED = 'cancelled';

    public const HOURS = [8, 9, 10, 11, 12, 13, 14, 15, 16, 17, 18, 19, 20, 21, 22];

    public static function startSlots(): array
    {
        return array_map(static fn(int $h): string => \sprintf('%02d:00', $h), self::HOURS);
    }

    public static function endSlots(): array
    {
        return array_map(static fn(int $h): string => \sprintf('%02d:00', $h + 1), self::HOURS);
    }

    // Booking yang masih aktif (bukan dibatalkan) pada satu lapangan dan tanggal
    public function activeOn(int $fieldId, string $date): array
    {
        return $this->where('field_id', $fieldId)
            ->where('booking_date', $date)
            ->where('status !=', self::STATUS_CANCELLED)
            ->findAll();
    }

}