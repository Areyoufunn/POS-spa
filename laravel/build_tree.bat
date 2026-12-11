@echo off
echo ===================================================
echo 🚀 SETUP FULL TREE POS SPA v2.0
echo ===================================================

:: 1. PINDAH KE FOLDER PROJECT LARAVEL (WAJIB)
echo [0] Pindah ke D:\laragon\www\spa_modern_app\laravel...
D:
cd \laragon\www\spa_modern_app\laravel

:: 2. Python Bridge
echo [1] Membuat struktur Python Bridge...
mkdir python_bridge\api python_bridge\core python_bridge\logs
echo Flask==3.0.2 > python_bridge\requirements.txt
echo pyzk==0.9.3 >> python_bridge\requirements.txt
echo python-escpos==3.1 >> python_bridge\requirements.txt
echo. > python_bridge\logs\hardware.log

:: 3. Controllers (Domain-Driven)
echo [2] Membuat struktur Controllers per Role...
mkdir app\Http\Controllers\Admin
mkdir app\Http\Controllers\Kasir
mkdir app\Http\Controllers\GRO
mkdir app\Http\Controllers\Bar
mkdir app\Http\Controllers\Api

:: 4. Services (Bussiness Logic)
echo [3] Membuat folder Services...
mkdir app\Services
echo ^<?php namespace App\Services; class BillingService {} > app\Services\BillingService.php
echo ^<?php namespace App\Services; class HardwareService {} > app\Services\HardwareService.php

:: 5. Assets & SVG Components
echo [4] Membuat struktur Assets (SVG/PNG Only)...
mkdir public\assets\icons
mkdir public\assets\images
mkdir resources\views\components
echo ^<img src="{{ asset('assets/icons/' . $name . '.svg') }}" class="{{ $class ?? '' }}" alt="icon"^> > resources\views\components\icon.blade.php

:: 6. Routes
echo [5] Memecah file Routes...
echo ^<?php use Illuminate\Support\Facades\Route; > routes\admin.php
echo ^<?php use Illuminate\Support\Facades\Route; > routes\kasir.php
echo ^<?php use Illuminate\Support\Facades\Route; > routes\gro.php
echo ^<?php use Illuminate\Support\Facades\Route; > routes\bar.php

:: 7. Git Branching
echo [6] Mengatur Git Tree...
git init
git add .
git commit -m "chore: setup domain-driven architecture and python bridge"
git branch -M main
git checkout -b develop

echo ===================================================
echo ✅ TREE DEVELOPMENT BERHASIL DIBUAT!
echo ===================================================
pause