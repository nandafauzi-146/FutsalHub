<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

$routes->get('/', 'Home::index');

// Hanya untuk tamu (belum login)
$routes->group('', ['filter' => 'guest'], static function ($routes) {
    $routes->get('login', 'AuthController::showLogin');
    $routes->post('login', 'AuthController::login');
    $routes->get('register', 'AuthController::showRegister');
    $routes->post('register', 'AuthController::register');
});

// Harus login
$routes->group('', ['filter' => 'auth'], static function ($routes) {
    $routes->post('logout', 'AuthController::logout');

    $routes->get('lapangan', 'FieldController::index');
    $routes->get('booking/(:num)/create', 'BookingController::create/$1');
    $routes->post('booking/(:num)', 'BookingController::store/$1');
    $routes->get('riwayat', 'BookingController::history');
    $routes->post('riwayat/(:num)/batal', 'BookingController::cancel/$1');
});

// Khusus admin
$routes->group('admin', ['filter' => 'admin', 'namespace' => 'App\Controllers\Admin'], static function ($routes) {
    $routes->get('/', 'DashboardController::index');
    $routes->get('notifications', 'NotificationController::poll');

    // Lapangan (CRUD)
    $routes->get('fields', 'FieldController::index');
    $routes->get('fields/create', 'FieldController::create');
    $routes->post('fields', 'FieldController::store');
    $routes->get('fields/(:num)/edit', 'FieldController::edit/$1');
    $routes->post('fields/(:num)/update', 'FieldController::update/$1');
    $routes->post('fields/(:num)/delete', 'FieldController::destroy/$1');

    // Jenis permukaan
    $routes->get('field-types', 'FieldTypeController::index');
    $routes->get('field-types/create', 'FieldTypeController::create');
    $routes->post('field-types', 'FieldTypeController::store');
    $routes->get('field-types/(:num)/edit', 'FieldTypeController::edit/$1');
    $routes->post('field-types/(:num)/update', 'FieldTypeController::update/$1');
    $routes->post('field-types/(:num)/delete', 'FieldTypeController::destroy/$1');

    // Jadwal
    $routes->get('schedule', 'ScheduleController::index');

    // Booking
    $routes->get('bookings', 'BookingController::index');
    $routes->get('bookings/(:num)', 'BookingController::show/$1');
    $routes->get('bookings/(:num)/edit', 'BookingController::edit/$1');
    $routes->post('bookings/(:num)/update', 'BookingController::update/$1');
    $routes->post('bookings/(:num)/status', 'BookingController::updateStatus/$1');
    $routes->post('bookings/(:num)/delete', 'BookingController::destroy/$1');
});