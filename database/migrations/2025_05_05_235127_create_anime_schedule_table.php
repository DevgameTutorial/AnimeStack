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
        Schema::create('anime_schedule', function (Blueprint $table) {
            $table->id();
            $table->foreignId('anime_id')->constrained('anime_management')->onDelete('cascade');
            $table->string('day'); // Senin, Selasa, Rabu, Kamis, Jumat, Sabtu, Minggu
            $table->integer('position')->default(0); // untuk urutan anime dalam satu hari
            $table->timestamps();

            // Memastikan satu anime hanya muncul sekali dalam jadwal untuk setiap hari
            $table->unique(['anime_id', 'day']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('anime_schedule');
    }
};
