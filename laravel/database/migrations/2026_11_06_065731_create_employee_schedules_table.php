<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('employee_schedules', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained('users')->restrictOnDelete();
            
            // Pastikan menggunakan foreignId agar tipe datanya otomatis unsignedBigInteger
            $table->foreignId('therapist_id')->nullable()->constrained('therapists')->restrictOnDelete();
            
            $table->foreignId('shift_id')->nullable()->constrained('shifts')->nullOnDelete();
            $table->date('schedule_date');
            $table->enum('status', ['HADIR', 'OFF', 'IZIN_MENDADAK'])->default('HADIR');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('employee_schedules');
    }
};
