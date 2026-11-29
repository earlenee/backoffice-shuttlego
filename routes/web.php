<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\VehicleController;
use App\Http\Controllers\RouteController;
use App\Http\Controllers\ScheduleController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\PromoController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\PickupPointController;
use App\Http\Controllers\DriverController;

Route::get('/', [PageController::class, 'landing'])->name('landing');
Route::get('/bantuan', [PageController::class, 'help'])->name('help');
Route::get('/tentang', [PageController::class, 'about'])->name('about');
Route::get('/rute', [BookingController::class, 'routesCatalog'])->name('passenger.routes');
Route::get('/api/cek-tiket', [BookingController::class, 'checkTicket'])->name('booking.check_ticket');
Route::post('/api/apply-promo', [BookingController::class, 'applyPromo'])->name('booking.apply_promo');

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register']);
Route::match(['get', 'post'], '/logout', [AuthController::class, 'logout'])->name('logout');

Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'passengerDashboard'])->name('passenger.dashboard');
    Route::get('/booking/pilih-kursi/{route}', [BookingController::class, 'seatSelection'])->name('passenger.seat_selection');
    Route::match(['get', 'post'], '/booking/ringkasan', [BookingController::class, 'bookingSummary'])->name('passenger.booking_summary');
    Route::post('/booking/process', [BookingController::class, 'processBooking'])->name('passenger.booking_process');
    Route::get('/booking/bayar/{booking}', [BookingController::class, 'paymentQris'])->name('passenger.payment_qris');
    Route::post('/booking/bayar/{booking}/confirm', [BookingController::class, 'confirmPayment'])->name('passenger.confirm_payment');
    Route::get('/pemesanan', [BookingController::class, 'myBookings'])->name('passenger.bookings');
    Route::post('/pemesanan/{booking}/cancel', [BookingController::class, 'cancelBooking'])->name('passenger.cancel_booking');
    Route::get('/api/lacak-armada/{booking}', [BookingController::class, 'trackFleet'])->name('passenger.track_fleet');
    Route::get('/profil', [PageController::class, 'profile'])->name('passenger.profile');
    Route::post('/profil', [PageController::class, 'updateProfile'])->name('passenger.update_profile');
});

Route::prefix('admin')->middleware(['auth', 'admin'])->group(function () {
    Route::get('/', [DashboardController::class, 'adminDashboard'])->name('admin.dashboard');
    Route::resource('kendaraan', VehicleController::class)->names([
        'index' => 'admin.vehicles.index',
        'store' => 'admin.vehicles.store',
        'update' => 'admin.vehicles.update',
        'destroy' => 'admin.vehicles.destroy',
    ])->parameters(['kendaraan' => 'vehicle']);
    Route::resource('rute', RouteController::class)->names([
        'index' => 'admin.routes.index',
        'store' => 'admin.routes.store',
        'update' => 'admin.routes.update',
        'destroy' => 'admin.routes.destroy',
    ])->parameters(['rute' => 'route']);
    Route::resource('jadwal', ScheduleController::class)->names([
        'index' => 'admin.schedules.index',
        'store' => 'admin.schedules.store',
        'update' => 'admin.schedules.update',
        'destroy' => 'admin.schedules.destroy',
    ])->parameters(['jadwal' => 'schedule']);
    Route::resource('promo', PromoController::class)->names([
        'index' => 'admin.promos.index',
        'store' => 'admin.promos.store',
        'update' => 'admin.promos.update',
        'destroy' => 'admin.promos.destroy',
    ])->parameters(['promo' => 'promo']);
    Route::patch('/promo/{promo}/toggle', [PromoController::class, 'toggleStatus'])->name('admin.promos.toggle');
    Route::resource('titik-jemput', PickupPointController::class)->names([
        'index' => 'admin.pickup_points.index',
        'store' => 'admin.pickup_points.store',
        'update' => 'admin.pickup_points.update',
        'destroy' => 'admin.pickup_points.destroy',
    ])->parameters(['titik-jemput' => 'pickup_point']);
    Route::patch('/titik-jemput/{pickup_point}/toggle', [PickupPointController::class, 'toggleStatus'])->name('admin.pickup_points.toggle');
    Route::get('/monitoring-kursi', [BookingController::class, 'adminSeatMonitoring'])->name('admin.seats.index');
    Route::get('/pemesanan', [BookingController::class, 'adminIndex'])->name('admin.bookings.index');
    Route::put('/pemesanan/{booking}/status', [BookingController::class, 'adminUpdateStatus'])->name('admin.bookings.update_status');
    Route::delete('/pemesanan/{booking}', [BookingController::class, 'adminDestroy'])->name('admin.bookings.destroy');
    Route::get('/laporan', [ReportController::class, 'index'])->name('admin.reports.index');
    Route::get('/laporan/export-excel', [ReportController::class, 'exportExcel'])->name('admin.reports.export_excel');
    Route::get('/pengaturan', [PageController::class, 'adminSettings'])->name('admin.settings.index');
    Route::post('/pengaturan', [PageController::class, 'updateAdminSettings'])->name('admin.settings.update');
});

Route::prefix('driver')->middleware(['auth', 'role:driver,admin'])->group(function () {
    Route::get('/', [DriverController::class, 'dashboard'])->name('driver.dashboard');
    Route::get('/jadwal', [DriverController::class, 'schedules'])->name('driver.schedules');
    Route::get('/jadwal/{schedule}', [DriverController::class, 'scheduleDetail'])->name('driver.schedule_detail');
    Route::post('/jadwal/{schedule}/status', [DriverController::class, 'updateTripStatus'])->name('driver.update_trip_status');
    Route::post('/penumpang/{booking}/boarding', [DriverController::class, 'confirmBoarding'])->name('driver.confirm_boarding');
});
