<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Therapist;
use App\Models\Package;

class MasterDataSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Buat Data Terapis
        Therapist::create(['therapist_code' => 'TR-01', 'name' => 'Budi', 'status' => 'STANDBY']);
        Therapist::create(['therapist_code' => 'TR-02', 'name' => 'Ani', 'status' => 'STANDBY']);
        Therapist::create(['therapist_code' => 'TR-03', 'name' => 'Citra', 'status' => 'STANDBY']);

        // 2. Buat Data Paket
        Package::create(['name' => 'Reflexy 60m', 'price' => 150000, 'duration_minutes' => 60]);
        Package::create(['name' => 'Reflexy 90m', 'price' => 200000, 'duration_minutes' => 90]);
        Package::create(['name' => 'Deluxe A', 'price' => 350000, 'duration_minutes' => 120]);
    }
}