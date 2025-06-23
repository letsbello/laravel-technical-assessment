<?php

namespace Database\Seeders;

use App\Models\Actor;
use App\Models\Movie;
use Illuminate\Database\Seeder;

class ActorSeeder extends Seeder
{
	/**
	 * Run the database seeds.
	 */
	public function run(): void
	{
		$movies = Movie::factory()->count(10)->create();

		Actor::factory()
			->count(30)
			->create()
			->each(function ($actor) use ($movies) {
				// Attach each actor to 2–4 random movies
				$actor->movies()->attach(
					$movies->random(rand(2, 4))->pluck('id')->all()
				);
			});

		// Optionally ensure each movie has at least 2 actors
		$actors = Actor::all();

		$movies->each(function ($movie) use ($actors) {
			if ($movie->actors()->count() < 2) {
				$movie->actors()->attach(
					$actors->random(rand(2, 4))->pluck('id')->all()
				);
			}
		});
	}
}
