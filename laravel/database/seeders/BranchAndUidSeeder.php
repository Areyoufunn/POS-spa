<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Branch;
use App\Models\UidRange;

class BranchAndUidSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Buat Cabang HR dan GS
        $cabangHR = Branch::firstOrCreate(['code' => 'HR'], ['name' => 'Atmosphere Cabang HR']);
        $cabangGS = Branch::firstOrCreate(['code' => 'GS'], ['name' => 'Atmosphere Cabang GS']);

        // ==========================================
        // 2. Buat Range UID untuk Cabang HR
        // ==========================================
        $rangesHR = [
            ['category_name' => 'Therapist HR', 'start_uid' => 1, 'end_uid' => 100],
            ['category_name' => 'Kasir', 'start_uid' => 101, 'end_uid' => 150],
            ['category_name' => 'FO / GRO', 'start_uid' => 151, 'end_uid' => 199],
            ['category_name' => 'Therapist GS', 'start_uid' => 200, 'end_uid' => 300], // (Jika GS ada di HR)
            ['category_name' => 'Staff Umum (OB/Bar/Kitchen)', 'start_uid' => 301, 'end_uid' => 400],
            ['category_name' => 'PR', 'start_uid' => 401, 'end_uid' => 450],
            ['category_name' => 'Accounting', 'start_uid' => 451, 'end_uid' => 500],
            ['category_name' => 'Therapist Reflex', 'start_uid' => 600, 'end_uid' => 699],
            ['category_name' => 'Manager', 'start_uid' => 700, 'end_uid' => 799],
            ['category_name' => 'Therapist China', 'start_uid' => 800, 'end_uid' => 899],
            ['category_name' => 'Admin', 'start_uid' => 900, 'end_uid' => 999],
        ];

        foreach ($rangesHR as $range) {
            UidRange::firstOrCreate(
                ['branch_id' => $cabangHR->id, 'category_name' => $range['category_name']],
                ['start_uid' => $range['start_uid'], 'end_uid' => $range['end_uid']]
            );
        }

        // ==========================================
        // 3. Buat Range UID untuk Cabang GS
        // ==========================================
        // Sesuai kesepakatan, GS punya range terapis 200-300, sisanya bisa disesuaikan
        $rangesGS = [
            ['category_name' => 'Therapist GS', 'start_uid' => 200, 'end_uid' => 300],
            ['category_name' => 'Kasir', 'start_uid' => 301, 'end_uid' => 350],
            ['category_name' => 'FO / GRO', 'start_uid' => 351, 'end_uid' => 399],
            ['category_name' => 'Staff Umum (OB/Bar/Kitchen)', 'start_uid' => 401, 'end_uid' => 450],
            ['category_name' => 'PR', 'start_uid' => 451, 'end_uid' => 499],
            ['category_name' => 'Accounting', 'start_uid' => 500, 'end_uid' => 550],
            ['category_name' => 'Manager', 'start_uid' => 700, 'end_uid' => 799],
            ['category_name' => 'Admin', 'start_uid' => 900, 'end_uid' => 999],
        ];

        foreach ($rangesGS as $range) {
            UidRange::firstOrCreate(
                ['branch_id' => $cabangGS->id, 'category_name' => $range['category_name']],
                ['start_uid' => $range['start_uid'], 'end_uid' => $range['end_uid']]
            );
        }
    }
}