<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('media', function (Blueprint $table) {
            $table->id();
            $table->string('title')->unique();
            $table->enum('type', ['anime', 'manga', 'movie', 'series']);
            $table->string('genre');
            $table->string('aura')->nullable();          // mood/vibe ala FlipPlay (Chill, Hype, Dark, ...)
            $table->unsignedInteger('episodes')->nullable();
            $table->unsignedSmallInteger('release_year')->nullable();
            $table->decimal('rating', 3, 1)->nullable(); // 0.0 - 10.0
            $table->text('synopsis')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('media');
    }
};
