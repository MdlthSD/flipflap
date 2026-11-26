<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class MediaFactory extends Factory
{
    public function definition(): array
    {
        return [
            'title'        => ucwords($this->faker->unique()->words(3, true)),
            'type'         => $this->faker->randomElement(['anime', 'manga', 'movie', 'series']),
            'genre'        => $this->faker->randomElement(['Action', 'Romance', 'Comedy', 'Fantasy', 'Slice of Life', 'Thriller']),
            'aura'         => $this->faker->randomElement(['Chill', 'Hype', 'Dark', 'Wholesome']),
            'episodes'     => $this->faker->numberBetween(1, 100),
            'release_year' => $this->faker->numberBetween(1995, 2026),
            'rating'       => $this->faker->randomFloat(1, 5, 10),
            'synopsis'     => $this->faker->sentence(12),
        ];
    }
}
