<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('employees', function (Blueprint $table) {
            // Hapus kolom lama jika tidak dipakai
            if (Schema::hasColumn('employees', 'fingerprint_id')) {
                $table->dropColumn('fingerprint_id');
            }

            // Tambah kolom baru
            $table->foreignId('branch_id')->nullable()->constrained()->nullOnDelete();
            $table->string('therapist_category')->nullable(); // HR, GS, China, Reflex
            
            // 3 Tipe Fingerprint UID
            $table->integer('attendance_uid')->nullable(); // F1: Absensi
            $table->integer('room_uid')->nullable();       // F2: Masuk Kamar (Khusus Terapis)
            $table->integer('auth_uid')->nullable();       // F3: Otorisasi FOC (Khusus Manager/PR)
        });
    }

    public function down(): void
    {
        Schema::table('employees', function (Blueprint $table) {
            $table->dropForeign(['branch_id']);
            $table->dropColumn(['branch_id', 'therapist_category', 'attendance_uid', 'room_uid', 'auth_uid']);
        });
    }
};