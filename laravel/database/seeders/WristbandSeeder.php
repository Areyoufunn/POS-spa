<?php

namespace Database\Seeders;

use App\Models\Wristband;
use Illuminate\Database\Seeder;

class WristbandSeeder extends Seeder
{
    public function run(): void
    {
        for ($i = 1; $i <= 10; $i++) {
            Wristband::create([
                'code' => 'RFID-' . str_pad($i, 3, '0', STR_PAD_LEFT), // RFID-001, RFID-002, dst.
                'status' => 'AVAILABLE'
            ]);
        }
    }
}