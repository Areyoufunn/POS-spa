<?php

use Illuminate\Support\Facades\Route;

Route::middleware('auth')->group(function () {
    require __DIR__ . '/kasir.php';
    require __DIR__ . '/gro.php'; // Pastikan ini ada
    require __DIR__ . '/bar.php';
});