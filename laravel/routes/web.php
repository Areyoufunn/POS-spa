<?php

use App\Http\Controllers\AuthController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\GroController;
use App\Http\Controllers\BarController;

Route::get('/', function () {
    return redirect()->route('login');
});

Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');




Route::middleware('auth')->group(function () {
    Route::get('/kasir/dashboard', function () {
        return view('kasir.dashboard');
    })->name('kasir.dashboard');
    // Route FO / GRO
    Route::get('/gro/dashboard', [GroController::class, 'index'])->name('gro.dashboard');
    Route::post('/api/gro/assign', [GroController::class, 'assign'])->name('gro.assign');

    Route::get('/api/gro/therapists', [GroController::class, 'getTherapists']);
    Route::post('/api/gro/assign-therapists', [GroController::class, 'assignTherapists']);

    // Route Booking
    Route::get('/api/gro/bookings', [GroController::class, 'getBookings']);
    Route::post('/api/gro/bookings', [GroController::class, 'storeBooking']);
    Route::post('/api/gro/bookings/{id}/cancel', [GroController::class, 'cancelBooking']);
    //Room kapasistas
    Route::get('/api/gro/rooms', [GroController::class, 'getRooms']);
    Route::post('/api/gro/assign-room', [GroController::class, 'assignRoom']);

    Route::get('/api/gro/fnb-orders/{wristband_id}', [GroController::class, 'getFnbOrders']);
    Route::post('/api/gro/fnb-orders', [GroController::class, 'storeFnbOrder']);
    Route::post('/api/gro/fnb-orders/{id}/cancel', [GroController::class, 'cancelFnbOrder']);

    // Route KDS Bar
    Route::get('/bar/dashboard', [BarController::class, 'index'])->name('bar.dashboard');
    Route::get('/api/bar/orders', [BarController::class, 'getOrders']);
    Route::post('/api/bar/orders/{id}/status', [BarController::class, 'updateStatus']);

    Route::get('/api/bar/lockers', [BarController::class, 'getActiveLockers']);
    Route::get('/api/bar/menus', [BarController::class, 'getMenus']);
    Route::post('/api/bar/orders', [BarController::class, 'storeOrder']);

    // Panggil rute admin
    require __DIR__ . '/admin.php';
});

// API Kasir Routes
Route::prefix('api')->group(function () {
    require __DIR__ . '/kasir.php';
});

