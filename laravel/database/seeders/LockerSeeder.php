<?php

namespace Database\Seeders;

use App\Models\Wristband;
use Illuminate\Database\Seeder;

class LockerSeeder extends Seeder
{
    public function run(): void
    {
        for ($i = 1; $i <= 120; $i++) {
            Wristband::updateOrCreate(
                ['locker_number' => $i], // Cek berdasarkan nomor locker
                [
                    'code' => 'RFID-' . str_pad($i, 3, '0', STR_PAD_LEFT),
                    'status' => 'AVAILABLE'
                ]
            );
        }
        
        Wristband::updateOrCreate(['locker_number' => 555], ['code' => 'RFID-STAFF', 'status' => 'AVAILABLE']);
        Wristband::updateOrCreate(['locker_number' => 888], ['code' => 'RFID-MANAGER', 'status' => 'AVAILABLE']);
    }
}