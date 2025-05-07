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
        // Tabel pivot untuk relasi many-to-many antara anime dan kategori
        Schema::create('anime_management_category_relation', function (Blueprint $table) {
            $table->id();
            $table->foreignId('anime_id')->constrained('anime_management')->onDelete('cascade');
            $table->foreignId('category_id')->constrained('anime_category')->onDelete('cascade');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('anime_management_category_relation');
    }
};
