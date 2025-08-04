<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Jalankan migrasi.
     */
    public function up(): void
    {
        Schema::table('tasks', function (Blueprint $table) {
            // Menambahkan kolom 'deadline' sebagai datetime, bisa null, setelah kolom 'description'
            $table->dateTime('deadline')->nullable()->after('description');
        });
    }

    /**
     * Batalkan migrasi.
     */
    public function down(): void
    {
        Schema::table('tasks', function (Blueprint $table) {
            // Menghapus kolom 'deadline' jika migrasi dibatalkan
            $table->dropColumn('deadline');
        });
    }
};