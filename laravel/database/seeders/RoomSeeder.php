<?php
namespace Database\Seeders;
use App\Models\Room;
use Illuminate\Database\Seeder;

class RoomSeeder extends Seeder {
    public function run(): void {
        $rooms = [
            ['name' => 'VIP ATHENA', 'capacity' => 1, 'status' => 'AVAILABLE'],
            ['name' => 'VIP HERA', 'capacity' => 1, 'status' => 'AVAILABLE'],
            ['name' => 'DELUXE 15', 'capacity' => 1, 'status' => 'AVAILABLE'],
            ['name' => 'DELUXE 16', 'capacity' => 1, 'status' => 'AVAILABLE'],
            ['name' => 'PRINCESS A', 'capacity' => 1, 'status' => 'AVAILABLE'],
            ['name' => 'EMPEROR SUITE', 'capacity' => 4, 'status' => 'AVAILABLE'],
        ];
        foreach ($rooms as $room) {
            Room::updateOrCreate(['name' => $room['name']], $room);
        }
    }
}