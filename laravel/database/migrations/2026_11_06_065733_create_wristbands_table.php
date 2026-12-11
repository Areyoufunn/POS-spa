<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('wristbands', function (Blueprint $table) {
            $table->id();
            $table->integer('locker_number')->unique(); // Nomor Locker (1, 2, 555, 888)
            $table->string('code')->unique();           // Kode RFID unik (RFID-001)
            $table->enum('status', ['AVAILABLE', 'IN_USE', 'LOST', 'BROKEN'])->default('AVAILABLE');
            $table->foreignId('member_id')->nullable()->constrained('members')->nullOnDelete();
            $table->timestamps();
        });
    }
    public function down(): void { Schema::dropIfExists('wristbands'); }
};