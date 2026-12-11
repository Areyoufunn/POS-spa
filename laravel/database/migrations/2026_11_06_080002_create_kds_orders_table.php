<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('kds_orders', function (Blueprint $table) {
            $table->id();
            $table->foreignId('wristband_id')->nullable()->constrained('wristbands')->nullOnDelete();
            $table->foreignId('menu_item_id')->nullable()->constrained('menu_items')->nullOnDelete();
            $table->integer('qty')->default(1);
            $table->string('status')->default('NEW'); // NEW, IN_PROGRESS, DONE
            $table->boolean('is_refill')->default(false);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('kds_orders');
    }
};