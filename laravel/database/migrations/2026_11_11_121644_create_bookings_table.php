<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('bookings', function (Blueprint $table) {
            $table->id();
            $table->string('booking_code')->unique(); // BKG-YYYYMMDD-XXXX
            $table->string('customer_name');
            //$table->string('phone')->nullable();
            $table->enum('customer_type', ['REGULAR', 'MEMBER', 'FOC'])->default('REGULAR');
            $table->integer('pax')->default(1);
            
            $table->date('booking_date');
            $table->time('booking_time');
            
            $table->foreignId('package_id')->constrained('packages')->restrictOnDelete();
            $table->foreignId('therapist_id')->constrained('therapists')->restrictOnDelete();
            $table->foreignId('room_id')->nullable()->constrained('rooms')->nullOnDelete(); // Opsional
            
            $table->enum('status', ['PENDING', 'CONFIRMED', 'CANCELLED', 'COMPLETED'])->default('PENDING');
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });
    }
    public function down(): void { Schema::dropIfExists('bookings'); }
};