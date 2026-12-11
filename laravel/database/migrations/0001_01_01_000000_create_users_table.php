<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('username')->unique();
            $table->string('email')->nullable()->unique();
            $table->string('password');
            $table->string('pin_code')->nullable();
            $table->string('role')->default('kasir'); // admin, manager, kasir
            $table->rememberToken();
            $table->timestamps();
            $table->softDeletes();
        });
        // ... (biarkan tabel password_reset_tokens dan sessions bawaan Laravel)
    }
    public function down(): void {
        Schema::dropIfExists('users');
        Schema::dropIfExists('password_reset_tokens');
        Schema::dropIfExists('sessions');
    }
};