<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\BookingModel;
use CodeIgniter\HTTP\CLIRequest;
use CodeIgniter\HTTP\IncomingRequest;
use CodeIgniter\HTTP\ResponseInterface;

/**
 * @property CLIRequest|IncomingRequest $request
 * @property ResponseInterface $response
 */
class NotificationController extends BaseController
{
    public function poll()
    {
        $db = db_connect();
        $latestRow = $db->table('bookings')->selectMax('id', 'latest_id')->get()->getRowArray();
        $latestId = (int) ($latestRow['latest_id'] ?? 0);
        $hasCursor = $this->request->getGet('after_id') !== null;
        $afterId = min(max(0, (int) $this->request->getGet('after_id')), $latestId);
        $pendingCount = $db->table('bookings')
            ->where('status', BookingModel::STATUS_PENDING)
            ->countAllResults();

        $notifications = [];
        $cursorId = $latestId;
        if ($hasCursor) {
            $notifications = $db->table('bookings')
                ->select('bookings.id, bookings.booking_date, bookings.start_time, bookings.end_time, users.name AS user_name, fields.name AS field_name')
                ->join('users', 'users.id = bookings.user_id')
                ->join('fields', 'fields.id = bookings.field_id')
                ->where('bookings.id >', $afterId)
                ->where('bookings.status', BookingModel::STATUS_PENDING)
                ->orderBy('bookings.id', 'ASC')
                ->get(20)
                ->getResultArray();

            if (\count($notifications) === 20) {
                $cursorId = (int) $notifications[19]['id'];
            }
        }

        return $this->response
            ->setHeader('Cache-Control', 'no-store')
            ->setJSON([
                'pendingCount' => $pendingCount,
                'cursorId' => $cursorId,
                'notifications' => $notifications,
            ]);
    }
}