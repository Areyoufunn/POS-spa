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
        Schema::create('discounts', function (Blueprint $table) {
            $table->id();
            $table->string('name'); // Contoh: "Happy Hours", "Member VIP"
            $table->string('type'); // "PERCENTAGE" atau "FIXED"
            $table->decimal('value', 10, 2); // Nilai diskon (misal: 10 untuk 10% atau 50000 untuk potongan nominal)
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('discounts');
    }
};
