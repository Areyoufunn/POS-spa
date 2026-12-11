<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('treatment_sessions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('wristband_id')->nullable()->constrained('wristbands')->nullOnDelete(); // <-- TAMBAHAN
            $table->foreignId('room_id')->constrained('rooms')->restrictOnDelete();
            $table->foreignId('therapist_id')->constrained('therapists')->restrictOnDelete();
            $table->foreignId('package_id')->constrained('packages')->restrictOnDelete();
            $table->foreignId('bill_id')->nullable()->constrained('bills')->nullOnDelete();
            $table->dateTime('start_time');
            $table->dateTime('end_time')->nullable();
            $table->integer('duration_minutes');
            $table->enum('status', ['ONGOING', 'COMPLETED', 'CANCELLED'])->default('ONGOING');
            $table->timestamps();
        });
    }
    public function down(): void { Schema::dropIfExists('treatment_sessions'); }
};