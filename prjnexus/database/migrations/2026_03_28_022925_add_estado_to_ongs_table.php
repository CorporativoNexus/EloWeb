<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    // database/migrations/xxxx_add_estado_to_ongs_table.php
    public function up(): void
    {
        Schema::table('ongs', function (Blueprint $table) {
            $table->string('estado', 2)->nullable()->after('cidade'); // 'SP', 'RJ', etc.
        });
    }
    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('ongs', function (Blueprint $table) {
            //
        });
    }
};
