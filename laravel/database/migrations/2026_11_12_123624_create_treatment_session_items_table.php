<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('treatment_session_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('treatment_session_id')->constrained('treatment_sessions')->cascadeOnDelete();
            $table->foreignId('package_id')->constrained('packages')->restrictOnDelete();
            $table->decimal('price', 15, 2); // Harga saat diambil (snapshot)
            $table->timestamps();
        });
    }
    public function down(): void {
        Schema::dropIfExists('treatment_session_items');
    }
};