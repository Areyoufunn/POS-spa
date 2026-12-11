<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\MenuItem;

class MenuItemSeeder extends Seeder
{
    public function run(): void
    {
        $menus = [
            ['name' => 'APPLE JUICE', 'category' => 'JUICE', 'price' => 25000, 'is_sold_out_86' => false],
            ['name' => 'AVOCADO JUICE', 'category' => 'JUICE', 'price' => 30000, 'is_sold_out_86' => false],
            ['name' => 'NASI GORENG', 'category' => 'FOOD', 'price' => 45000, 'is_sold_out_86' => false],
            ['name' => 'MIE INSTAN', 'category' => 'FOOD', 'price' => 20000, 'is_sold_out_86' => false],
            ['name' => 'KOPI HITAM', 'category' => 'COFFEE & TEA', 'price' => 15000, 'is_sold_out_86' => false],
            ['name' => 'ROKOK SURYA 12', 'category' => 'ROKOK', 'price' => 35000, 'is_sold_out_86' => false],
            ['name' => 'COCA COLA', 'category' => 'SOFT DRINK', 'price' => 15000, 'is_sold_out_86' => false],
            ['name' => 'KACANG GARUDA', 'category' => 'SNACK', 'price' => 10000, 'is_sold_out_86' => true],
        ];

        foreach ($menus as $menu) {
            MenuItem::create($menu);
        }
    }
}