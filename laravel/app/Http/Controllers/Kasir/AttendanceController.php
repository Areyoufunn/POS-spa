<?php

namespace App\Http\Controllers\Kasir;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Process; // Fitur Process di Laravel untuk menjalankan skrip eksternal

class AttendanceController extends Controller
{
    // Menjalankan sinkronisasi absensi dari mesin ZKTeco
    public function syncFromDevice()
    {
        // Menjalankan skrip Python bridge
        $result = Process::run('python base_path("python_bridge/sync_attendance.py")');

        if ($result->successful()) {
            return response()->json([
                'success' => true,
                'message' => 'Sinkronisasi absensi sidik jari berhasil dijalankan.',
                'output' => $result->output()
            ], 200);
        }

        return response()->json([
            'success' => false,
            'message' => 'Gagal menjalankan sinkronisasi mesin absensi.',
            'error' => $result->errorOutput()
        ], 500);
    }
}