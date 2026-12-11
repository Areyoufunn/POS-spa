<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // 1. Tambah kolom is_closing_shift di tabel shifts
        Schema::table('shifts', function (Blueprint $table) {
            $table->boolean('is_closing_shift')->default(false)->after('end_time');
        });

        // 2. Tambah kolom business_date di tabel attendances
        Schema::table('attendances', function (Blueprint $table) {
            $table->date('business_date')->nullable()->after('employee_schedule_id');
        });
    }

    public function down(): void
    {
        Schema::table('shifts', function (Blueprint $table) {
            $table->dropColumn('is_closing_shift');
        });

        Schema::table('attendances', function (Blueprint $table) {
            $table->dropColumn('business_date');
        });
    }
};