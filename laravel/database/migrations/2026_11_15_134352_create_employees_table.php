<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('employees', function (Blueprint $table) {
            $table->id();
            $table->string('nik')->unique(); 
            $table->string('name');
            
            // Tipe Karyawan & Izin Otorisasi
            $table->enum('employee_type', ['STAFF', 'THERAPIST', 'PR', 'MANAGER'])->default('STAFF');
            $table->boolean('can_authorize')->default(false);
            
            $table->string('role')->nullable(); // Role Login (Kasir/GRO/Admin/Bar)
            $table->string('phone')->nullable();
            
            // Integrasi Fingerprint
            $table->string('fingerprint_id')->nullable()->unique(); 
            $table->string('pin_code')->nullable();
            
            $table->enum('status', ['AKTIF', 'NON_AKTIF'])->default('AKTIF');
            
            // Relasi
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('therapist_id')->nullable()->constrained('therapists')->nullOnDelete();
            
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('employees');
    }
};