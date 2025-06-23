<?php

namespace Database\Factories;

use App\Enums\Genre;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Movie>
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
		return [
			'title' => $this->faker->sentence(3),
			'release_year' => $this->faker->numberBetween(1901, now()->year),
			'genres' => collect(Genre::cases())
				->random(rand(1, 3))
				->values()
				->all(),
			'synopsis' => $this->faker->paragraph(3),
		];
	}
}
