<?php

namespace Database\Seeders;

use App\Models\Media;
use Illuminate\Database\Seeder;

class MediaSeeder extends Seeder
{
    public function run(): void
    {
        $items = [
            ['title' => 'Attack on Titan', 'type' => 'anime', 'genre' => 'Action', 'aura' => 'Dark', 'episodes' => 87, 'release_year' => 2013, 'rating' => 9.0],
            ['title' => 'Frieren: Beyond Journey\'s End', 'type' => 'anime', 'genre' => 'Fantasy', 'aura' => 'Chill', 'episodes' => 28, 'release_year' => 2023, 'rating' => 9.3],
            ['title' => 'Spy x Family', 'type' => 'anime', 'genre' => 'Comedy', 'aura' => 'Wholesome', 'episodes' => 37, 'release_year' => 2022, 'rating' => 8.5],
            ['title' => 'One Piece', 'type' => 'manga', 'genre' => 'Adventure', 'aura' => 'Hype', 'episodes' => null, 'release_year' => 1997, 'rating' => 9.2],
            ['title' => 'Your Name', 'type' => 'movie', 'genre' => 'Romance', 'aura' => 'Chill', 'episodes' => 1, 'release_year' => 2016, 'rating' => 8.8],
            ['title' => 'Spirited Away', 'type' => 'movie', 'genre' => 'Fantasy', 'aura' => 'Wholesome', 'episodes' => 1, 'release_year' => 2001, 'rating' => 8.9],
        ];

        foreach ($items as $item) {
            Media::create($item);
        }

        // Tambahan data acak dari factory
        Media::factory(4)->create();
    }
}
