<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::table('treatment_sessions', function (Blueprint $table) {
            $table->string('gro_name')->nullable()->after('therapist_id');
        });
    }
    public function down(): void {
        Schema::table('treatment_sessions', function (Blueprint $table) {
            $table->dropColumn('gro_name');
        });
    }
};