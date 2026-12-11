<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Kasir\BillController;
use App\Http\Controllers\Kasir\TreatmentSessionController;
use App\Http\Controllers\Kasir\InventoryController;
use App\Http\Controllers\Kasir\AttendanceController;
use App\Http\Controllers\Kasir\DiscountController;
use App\Http\Controllers\Kasir\LoungeMonitorController;
use App\Http\Controllers\Kasir\ReportController;
use App\Http\Controllers\Kasir\WristbandController;
use App\Http\Controllers\Kasir\MemberController;

Route::prefix('kasir')->group(function () {
    // 1. Rute Bills (Tagihan & Pembayaran)
    Route::get('/bills', [BillController::class, 'index']);
    Route::post('/bills', [BillController::class, 'store']);
    Route::get('/bills/{id}', [BillController::class, 'show']);
    Route::post('/bills/{id}/pay', [BillController::class, 'pay']);
    Route::post('/bills/merge', [BillController::class, 'merge']);
    Route::post('/bills/unmerge', [BillController::class, 'unmerge']);
    Route::post('/bills/{id}/split-pay', [BillController::class, 'splitPay']);

    Route::get('/bookings/today', [WristbandController::class, 'getTodayBookings']);
    Route::post('/wristbands/check-in-booking', [WristbandController::class, 'checkInFromBooking']);

    Route::post('/members/verify-fingerprint', [MemberController::class, 'verifyFingerprint']);

    Route::get('/lounge/monitor', [LoungeMonitorController::class, 'index']);
    Route::post('/treatment-sessions', [TreatmentSessionController::class, 'store']);
    Route::post('/treatment-sessions/{id}/complete', [TreatmentSessionController::class, 'complete']);

    Route::get('/reports/daily', [ReportController::class, 'dailyReport']);

    Route::post('/wristbands/check-in', [WristbandController::class, 'checkIn']);

    Route::get('/members/search', [MemberController::class, 'search']);
    Route::post('/members/store', [MemberController::class, 'store']);
    Route::post('/members/assign', [MemberController::class, 'assignToWristband']);

    // 2. Rute Treatment Sessions (Penugasan Terapis)
    Route::post('/treatment-sessions', [TreatmentSessionController::class, 'store']);
    Route::post('/treatment-sessions/{id}/complete', [TreatmentSessionController::class, 'complete']);

    // 3. Rute Inventory (Manajemen Stok)
    Route::get('/inventory', [InventoryController::class, 'index']);
    Route::put('/inventory/{id}', [InventoryController::class, 'updateStock']);

    // 4. Rute Diskon / Kategori Pelanggan
    Route::get('/discounts', [DiscountController::class, 'index']);
    Route::post('/discounts', [DiscountController::class, 'store']); // Akses Manager/Admin

    // 5. Rute Sinkronisasi Absensi ZKTeco
    Route::post('/attendance/sync', [AttendanceController::class, 'syncFromDevice']);

    Route::get('/bills/wristband/{wristband_id}', [BillController::class, 'getActiveBillByWristband']);

    // batal locker
    Route::post('/bills/wristband/{wristband_id}/void', [BillController::class, 'voidByWristband']);
});