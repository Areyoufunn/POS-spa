<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            RoleSeeder::class,
            UserSeeder::class,
            RoomSeeder::class,
            MasterDataSeeder::class, // Seeder Terapis & Paket
            LockerSeeder::class,     // Seeder Gelang/Locker (Pastikan ini ada)
            BranchAndUidSeeder::class,
        ]);
    }
}