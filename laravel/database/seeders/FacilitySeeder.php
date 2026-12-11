<?php
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Package;

class FacilitySeeder extends Seeder
{
    public function run(): void
    {
        $facilities = [
            // REFLEXY
            ['name' => 'REFLEXY 60', 'category' => 'REFLEXY', 'type' => 'SINGLE', 'duration_minutes' => 60, 'price' => 100000],
            ['name' => 'REFLEXY 90', 'category' => 'REFLEXY', 'type' => 'SINGLE', 'duration_minutes' => 90, 'price' => 150000],
            // DELUXE
            ['name' => 'DELUXE A', 'category' => 'DELUXE', 'type' => 'SINGLE', 'duration_minutes' => 60, 'price' => 150000],
            ['name' => 'DELUXE B', 'category' => 'DELUXE', 'type' => 'SINGLE', 'duration_minutes' => 90, 'price' => 200000],
            ['name' => 'DELUXE C', 'category' => 'DELUXE', 'type' => 'TWIN', 'duration_minutes' => 90, 'price' => 250000],
            // VIP
            ['name' => 'VIP A', 'category' => 'VIP', 'type' => 'SINGLE', 'duration_minutes' => 90, 'price' => 250000],
            ['name' => 'VIP B', 'category' => 'VIP', 'type' => 'SINGLE', 'duration_minutes' => 135, 'price' => 300000],
            // PRINCESS
            ['name' => 'PRINCESS A', 'category' => 'PRINCESS', 'type' => 'SINGLE', 'duration_minutes' => 135, 'price' => 350000],
            ['name' => 'PRINCESS B', 'category' => 'PRINCESS', 'type' => 'TWIN', 'duration_minutes' => 135, 'price' => 400000],
            // EMPEROR (3 Jam / 180 Menit)
            ['name' => 'EMPEROR SUITE', 'category' => 'EMPEROR', 'type' => 'TWIN', 'duration_minutes' => 180, 'price' => 750000],
            ['name' => 'KTV EMPEROR', 'category' => 'EMPEROR', 'type' => 'TWIN', 'duration_minutes' => 180, 'price' => 1000000],
            // ADD-ON
            ['name' => 'OXYGEN', 'category' => 'ADD-ON', 'type' => 'SINGLE', 'duration_minutes' => 0, 'price' => 50000],
            ['name' => 'ENTRANCE FEE', 'category' => 'ADD-ON', 'type' => 'SINGLE', 'duration_minutes' => 0, 'price' => 50000],
            ['name' => 'MEMBER ENTRANCE FEE', 'category' => 'ADD-ON', 'type' => 'SINGLE', 'duration_minutes' => 0, 'price' => 0],
        ];

        foreach ($facilities as $fac) {
            Package::updateOrCreate(['name' => $fac['name']], $fac);
        }
    }
}