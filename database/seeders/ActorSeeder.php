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

        foreach ($actors as $actor) {
            $movieCount = rand(3, 5);
            $movies = Movie::factory($movieCount)->create();

            $actor->movies()->attach($movies);
        }
    }
}
