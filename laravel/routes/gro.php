<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\GroController;

Route::prefix('gro')->middleware(['auth', 'role:GRO|Admin'])->group(function () {
    // Fasilitas & Terapis
    Route::post('/assign', [GroController::class, 'assign'])->name('gro.assign');
    Route::get('/therapists', [GroController::class, 'getTherapists']);
    Route::post('/assign-therapists', [GroController::class, 'assignTherapists']);
    
    // Kamar (Room)
    Route::get('/rooms', [GroController::class, 'getRooms']);
    Route::post('/assign-room', [GroController::class, 'assignRoom']);
    
    // Booking
    Route::get('/bookings', [GroController::class, 'getBookings']);
    Route::post('/bookings', [GroController::class, 'storeBooking']);
    Route::post('/bookings/{id}/cancel', [GroController::class, 'cancelBooking']);
    
    // F&B (Food & Beverage)
    Route::get('/fnb-orders/{wristband_id}', [GroController::class, 'getFnbOrders']);
    Route::post('/fnb-orders', [GroController::class, 'storeFnbOrder']);
    Route::post('/fnb-orders/{id}/cancel', [GroController::class, 'cancelFnbOrder']);
    Route::get('/menus', [GroController::class, 'getMenus']);

    // Batal Sesi (Force Close / Membersihkan data nyangkut)
    Route::post('/cancel-session', [GroController::class, 'cancelSession']);

    // Extend Sesion
    Route::post('/extend', [GroController::class, 'extendSession']);

    // Update Status progress dan finishing 
    Route::post('/update-status', [GroController::class, 'updateStatus']);

});