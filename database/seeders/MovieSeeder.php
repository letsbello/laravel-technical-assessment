<?php

namespace Database\Seeders;

use App\Models\Actor;
use App\Models\Movie;
use Illuminate\Database\Seeder;

class MovieSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $movies = Movie::factory(10)->create();

        foreach ($movies as $movie) {
            $actorCount = rand(2, 4);
            $actors = Actor::inRandomOrder()->take($actorCount)->get();
            $movie->actors()->attach($actors);
        }
    }
}
