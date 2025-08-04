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
        Schema::create('events', function (Blueprint $table) {
            $table->id();
            $table->string('title'); // Judul acara
            $table->text('description')->nullable(); // Deskripsi acara (opsional)
            $table->dateTime('event_date'); // Tanggal dan waktu acara
            $table->string('location')->nullable(); // Lokasi acara (opsional)
            // Anda bisa menambahkan kolom lain sesuai kebutuhan, misalnya 'user_id' jika terkait dengan user
            $table->timestamps(); // Kolom created_at dan updated_at
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('events');
    }
};