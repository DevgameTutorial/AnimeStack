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
        Schema::create('anime_management', function (Blueprint $table) {
            $table->id();
            $table->text('title');
            $table->text('alternative_title')->nullable();
            $table->text('producer')->nullable();
            $table->text('studio')->nullable();
            $table->text('thumbnail')->nullable();
            $table->integer('total_episodes');
            $table->string('status_ongoing')->nullable();
            $table->decimal('rating', 3, 1);
            $table->text('synopsis')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('anime_management');
    }
};
