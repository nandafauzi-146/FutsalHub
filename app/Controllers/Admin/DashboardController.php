<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\BookingModel;
use App\Models\FieldModel;
use App\Models\UserModel;

class DashboardController extends BaseController
{
    public function index()
    {
        $bookings = new BookingModel();
        $revenue = (new BookingModel())->selectSum('total_price')
            ->where('status', BookingModel::STATUS_CONFIRMED)
            ->first();

        return view('admin/dashboard', [
            'totalFields' => (new FieldModel())->countAllResults(),
            'totalUsers' => (new UserModel())->where('role', 'user')->countAllResults(),
            'pending' => $bookings->where('status', BookingModel::STATUS_PENDING)->countAllResults(),
            'revenue' => (int) ($revenue['total_price'] ?? 0),
            'recent' => (new BookingModel())->withDetails()->orderBy('bookings.created_at', 'DESC')->findAll(5),
        ]);
    }
}