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
        Schema::create('anime_download_link', function (Blueprint $table) {
            $table->id();
            $table->foreignId('anime_id')->constrained('anime_management')->onDelete('cascade');
            $table->integer('episode');
            $table->text('path_name');
            $table->text('url');
            $table->string('video_format')->nullable();
            $table->string('episode_duration')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('anime_download_link');
    }
};
