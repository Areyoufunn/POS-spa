<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('bookings', function (Blueprint $table) {
            // Ubah menjadi nullable agar bisa dikosongkan
            $table->foreignId('package_id')->nullable()->change();
            $table->foreignId('therapist_id')->nullable()->change();
        });
    }

    public function down(): void
    {
        // Biarkan kosong
    }
};