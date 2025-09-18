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
        $actors = Actor::factory(5)->create();
        $movies = Movie::factory(10)->create(); // Create 10 movies to be shared

        foreach ($actors as $actor) {
            $movieCount = rand(3, 5);
            $randomMovies = $movies->random($movieCount);
            $actor->movies()->attach($randomMovies);
        }
    }
}
