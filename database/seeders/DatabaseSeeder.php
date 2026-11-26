<?php

namespace Database\Seeders;

use App\Models\Media;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call(MediaSeeder::class);

        $nafis = User::factory()->create(['name' => 'Hellen', 'email' => 'Hellen@flipplay.test']);
        $budi  = User::factory()->create(['name' => 'Budi', 'email' => 'budi@flipplay.test']);
        User::factory()->create(['name' => 'Citra', 'email' => 'citra@flipplay.test']);

        // Contoh isi koleksi awal (pivot media_user)
        $nafis->media()->attach([
            Media::where('title', 'Attack on Titan')->value('id') => ['status' => 'completed'],
            Media::where('title', 'Spy x Family')->value('id')    => ['status' => 'watching'],
        ]);
        $budi->media()->attach(Media::where('title', 'Your Name')->value('id'), ['status' => 'plan_to_watch']);
    }
}
