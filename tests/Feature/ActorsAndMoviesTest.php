<?php

use App\Models\Actor;
use App\Models\Movie;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->user = User::factory()->create();
    $this->actingAs($this->user);
});

describe('Actors and Movies Livewire Component', function () {

    it('displays all actors when no search term is provided', function () {
        $actors = Actor::factory(3)->create();

        Livewire::test('actors-and-movies')
            ->assertSee($actors[0]->name)
            ->assertSee($actors[1]->name)
            ->assertSee($actors[2]->name);
    });

    it('filters actors by name when search term is provided', function () {
        $matchingActor = Actor::factory()->create(['name' => 'Robert Downey Jr.']);
        $nonMatchingActor = Actor::factory()->create(['name' => 'Chris Evans']);

        Livewire::test('actors-and-movies')
            ->set('search', 'Robert')
            ->assertSee($matchingActor->name)
            ->assertDontSee($nonMatchingActor->name);
    });

    it('performs partial name matching', function () {
        $actor = Actor::factory()->create(['name' => 'Tom Hanks']);

        Livewire::test('actors-and-movies')
            ->set('search', 'Tom')
            ->assertSee($actor->name);
    });

    it('shows no results message when search returns no matches', function () {
        Actor::factory()->create(['name' => 'John Doe']);

        Livewire::test('actors-and-movies')
            ->set('search', 'NonExistentActor')
            ->assertSee('No results found')
            ->assertSee('No actors match your search criteria for', false)
            ->assertSee('NonExistentActor');
    });

    it('clears search when clear button is clicked', function () {
        $actor = Actor::factory()->create(['name' => 'Jennifer Lawrence']);

        Livewire::test('actors-and-movies')
            ->set('search', 'Jennifer')
            ->call('$set', 'search', '')
            ->assertSet('search', '')
            ->assertSee($actor->name);
    });

    it('displays actor details correctly', function () {
        $actor = Actor::factory()->create([
            'name' => 'Morgan Freeman',
            'birth_date' => '1937-06-01',
            'nationality' => 'American',
            'biography' => 'An acclaimed American actor known for his distinctive voice.'
        ]);

        Livewire::test('actors-and-movies')
            ->assertSee($actor->name)
            ->assertSee('Born:')
            ->assertSee('June 1, 1937')
            ->assertSee('Nationality:')
            ->assertSee('American')
            ->assertSee('An acclaimed American actor');
    });

    it('displays associated movies for an actor', function () {
        $actor = Actor::factory()->create(['name' => 'Leonardo DiCaprio']);
        $movie = Movie::factory()->create([
            'title' => 'Inception',
            'release_date' => '2010-07-16',
            'genre' => 'Sci-Fi',
            'director' => 'Christopher Nolan',
            'duration' => 148
        ]);

        $actor->movies()->attach($movie);

        Livewire::test('actors-and-movies')
            ->assertSee($actor->name)
            ->assertSee('1 movie')
            ->assertSee('Inception')
            ->assertSee('Released:')
            ->assertSee('2010')
            ->assertSee('Genre:')
            ->assertSee('Sci-Fi')
            ->assertSee('Director:')
            ->assertSee('Christopher Nolan')
            ->assertSee('Duration:')
            ->assertSee('148 min');
    });

    it('handles actors with no movies', function () {
        $actor = Actor::factory()->create(['name' => 'New Actor']);

        Livewire::test('actors-and-movies')
            ->assertSee($actor->name)
            ->assertSee('0 movies')
            ->assertSee('No movies found for this actor');
    });

    it('shows empty state when no actors exist', function () {
        Livewire::test('actors-and-movies')
            ->assertSee('No actors found')
            ->assertSee('There are no actors in the database yet');
    });

    it('handles search with special characters', function () {
        $actor = Actor::factory()->create(['name' => "O'Connor"]);

        Livewire::test('actors-and-movies')
            ->set('search', "O'Connor")
            ->assertSee($actor->name);
    });

    it('handles empty search string properly', function () {
        $actors = Actor::factory(3)->create();

        Livewire::test('actors-and-movies')
            ->set('search', '')
            ->assertSee($actors[0]->name)
            ->assertSee($actors[1]->name)
            ->assertSee($actors[2]->name);
    });
});
