<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// Pivot table untuk relasi many-to-many Media <-> User (koleksi media milik pengguna).
// Nama tabel mengikuti konvensi Laravel: singular, urut alfabetis -> media_user.

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('media_user', function (Blueprint $table) {
            $table->id();
            $table->foreignId('media_id')->constrained('media')->cascadeOnDelete();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->enum('status', ['plan_to_watch', 'watching', 'completed'])->default('plan_to_watch');
            $table->timestamps();

            // Satu media hanya boleh masuk satu kali ke koleksi pengguna yang sama
            $table->unique(['media_id', 'user_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('media_user');
    }
};
