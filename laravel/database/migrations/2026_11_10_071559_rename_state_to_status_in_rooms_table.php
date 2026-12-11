<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('rooms', function (Blueprint $table) {
            // Ubah kolom state menjadi status
            if (Schema::hasColumn('rooms', 'state')) {
                $table->renameColumn('state', 'status');
            }
        });
    }

    public function down(): void
    {
        //
    }
};