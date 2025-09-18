<?php

namespace Database\Factories;

use App\Models\Movie;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Movie>
 */
class MovieFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $genres = ['Action', 'Comedy', 'Drama', 'Horror', 'Romance', 'Sci-Fi', 'Thriller', 'Adventure', 'Fantasy', 'Crime'];

        return [
            'title' => fake()->words(rand(2, 4), true),
            'release_date' => fake()->dateTimeBetween('-50 years', 'now')->format('Y-m-d'),
            'genre' => fake()->randomElement($genres),
            'duration' => fake()->numberBetween(90, 180),
            'director' => fake()->name(),
            'description' => fake()->paragraph(2),
        ];
    }
}
