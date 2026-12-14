<?php

namespace Database\Factories;

use App\Models\Track;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Track>
 */
class TrackFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'uuid' => 'trk-' . Str::uuid(),
            'title' => fake()->sentence(3),
            'artist' => fake()->name(),
            'music' => 'tracks/musics/test.mp3',
            'image' => 'tracks/images/test.jpg',
            'display' => fake()->boolean(90),
            'plays_count' => fake()->numberBetween(0, 10000),
        ];
    }
}
