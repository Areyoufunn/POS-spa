<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('uid_ranges', function (Blueprint $table) {
            $table->id();
            $table->foreignId('branch_id')->constrained()->cascadeOnDelete();
            $table->string('category_name'); // Kasir, Therapist HR, OB, dll
            $table->integer('start_uid');
            $table->integer('end_uid');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('uid_ranges');
    }
};