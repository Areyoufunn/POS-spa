<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('bills', function (Blueprint $table) {
            $table->id();
            $table->string('bill_number')->unique();
            $table->foreignId('user_id')->constrained('users')->restrictOnDelete();
            $table->foreignId('room_id')->nullable()->constrained('rooms')->nullOnDelete();
            $table->foreignId('wristband_id')->nullable()->constrained('wristbands')->nullOnDelete();
            $table->foreignId('parent_bill_id')->nullable()->constrained('bills')->nullOnDelete();
            $table->string('merge_tag')->nullable();
            $table->string('customer_name')->nullable();
            $table->string('member_number')->nullable();
            $table->decimal('subtotal', 15, 2)->default(0);
            $table->decimal('discount', 15, 2)->default(0);
            $table->decimal('tax', 15, 2)->default(0);
            $table->decimal('total_amount', 15, 2)->default(0);
            $table->decimal('paid_amount', 15, 2)->default(0);
            $table->decimal('change_amount', 15, 2)->default(0);
            $table->decimal('tip_amount', 15, 2)->default(0);
            $table->string('payment_method')->nullable();
            $table->json('split_payments')->nullable();
            $table->enum('status', ['PENDING', 'PAID', 'VOID'])->default('PENDING');
            $table->timestamps();
            $table->index(['status', 'created_at']);
        });
    }
    public function down(): void { Schema::dropIfExists('bills'); }
};