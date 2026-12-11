<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\TherapistController;
use App\Http\Controllers\Admin\ShiftController;
use App\Http\Controllers\Admin\RoomController;
use App\Http\Controllers\Admin\PackageController;
use App\Http\Controllers\Admin\MenuController;
use App\Http\Controllers\Admin\InventoryController;
use App\Http\Controllers\Admin\EmployeeController;
use App\Http\Controllers\Admin\ScheduleController;
use App\Http\Controllers\Admin\TransactionController;

Route::prefix('admin')->middleware(['auth', 'role:Admin'])->group(function () {
    
    // 1. Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('admin.dashboard');
    
    // 2. Manajemen User
    Route::get('/users', [UserController::class, 'index'])->name('admin.users.index');
    Route::post('/users', [UserController::class, 'store'])->name('admin.users.store');
    Route::put('/users/{id}', [UserController::class, 'update'])->name('admin.users.update');
    Route::delete('/users/{id}', [UserController::class, 'destroy'])->name('admin.users.destroy');

    // 3. Manajemen Terapis
    Route::get('/therapists', [TherapistController::class, 'index'])->name('admin.therapists.index');
    Route::post('/therapists', [TherapistController::class, 'store'])->name('admin.therapists.store');
    Route::put('/therapists/{id}', [TherapistController::class, 'update'])->name('admin.therapists.update');
    Route::delete('/therapists/{id}', [TherapistController::class, 'destroy'])->name('admin.therapists.destroy');

    // 4. Shift Kerja
    Route::get('/shifts', [ShiftController::class, 'index'])->name('admin.shifts.index');
    Route::post('/shifts', [ShiftController::class, 'store'])->name('admin.shifts.store');
    Route::put('/shifts/{id}', [ShiftController::class, 'update'])->name('admin.shifts.update');
    Route::delete('/shifts/{id}', [ShiftController::class, 'destroy'])->name('admin.shifts.destroy');

    // 5. Master Kamar
    Route::get('/rooms', [RoomController::class, 'index'])->name('admin.rooms.index');
    Route::post('/rooms', [RoomController::class, 'store'])->name('admin.rooms.store');
    Route::put('/rooms/{id}', [RoomController::class, 'update'])->name('admin.rooms.update');
    Route::delete('/rooms/{id}', [RoomController::class, 'destroy'])->name('admin.rooms.destroy');

    // 6. Master Paket
    Route::get('/packages', [PackageController::class, 'index'])->name('admin.packages.index');
    Route::post('/packages', [PackageController::class, 'store'])->name('admin.packages.store');
    Route::put('/packages/{id}', [PackageController::class, 'update'])->name('admin.packages.update');
    Route::delete('/packages/{id}', [PackageController::class, 'destroy'])->name('admin.packages.destroy');

    // 7. Master Menu F&B
    Route::get('/menus', [MenuController::class, 'index'])->name('admin.menus.index');
    Route::post('/menus', [MenuController::class, 'store'])->name('admin.menus.store');
    Route::put('/menus/{id}', [MenuController::class, 'update'])->name('admin.menus.update');
    Route::delete('/menus/{id}', [MenuController::class, 'destroy'])->name('admin.menus.destroy');
    Route::post('/menus/{id}/toggle-86', [MenuController::class, 'toggle86'])->name('admin.menus.toggle86');

    // 8. Master Stok Barang (Inventory)
    Route::get('/inventory', [InventoryController::class, 'index'])->name('admin.inventory.index');
    Route::post('/inventory', [InventoryController::class, 'store'])->name('admin.inventory.store');
    Route::put('/inventory/{id}', [InventoryController::class, 'update'])->name('admin.inventory.update');
    Route::delete('/inventory/{id}', [InventoryController::class, 'destroy'])->name('admin.inventory.destroy');

    // 9. Rute Manajemen Karyawan
    Route::get('/employees', [EmployeeController::class, 'index'])->name('admin.employees.index');
    Route::post('/employees', [EmployeeController::class, 'store'])->name('admin.employees.store');
    Route::put('/employees/{id}', [EmployeeController::class, 'update'])->name('admin.employees.update');
    Route::delete('/employees/{id}', [EmployeeController::class, 'destroy'])->name('admin.employees.destroy');

    // Rute Jadwal Karyawan
    Route::get('/schedules', [ScheduleController::class, 'index'])->name('admin.schedules.index');
    Route::post('/schedules', [ScheduleController::class, 'store'])->name('admin.schedules.store');
    Route::delete('/schedules/{id}', [ScheduleController::class, 'destroy'])->name('admin.schedules.destroy');
    Route::post('/schedules/auto-generate', [ScheduleController::class, 'autoGenerate'])->name('admin.schedules.auto');
    Route::post('/schedules/update-single', [ScheduleController::class, 'updateSingle'])->name('admin.schedules.update-single');
    // Rute History Transaksi
    Route::get('/transactions', [TransactionController::class, 'index'])->name('admin.transactions.index');
    // Rute Resep F&B
    Route::get('/menus/{id}/recipes', [MenuController::class, 'getRecipes']);
    Route::post('/menus/{id}/recipes', [MenuController::class, 'storeRecipe']);
    Route::delete('/recipes/{id}', [MenuController::class, 'destroyRecipe']);
    //Solusi: Fitur "Sinkronisasi Ulang" (Resync)
    Route::post('/employees/{id}/sync-finger', [EmployeeController::class, 'syncFingerprint'])->name('admin.employees.sync');
});