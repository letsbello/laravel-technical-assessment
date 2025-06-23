<?php

use App\Livewire\Actors;
use App\Models\Actor;
use App\Models\Movie;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;

uses(RefreshDatabase::class);

it('renders successfully', function () {
	Livewire::test(Actors::class)
		->assertStatus(200);
});

it('displays actor names', function () {
	$fakeName = 'Robert De Niro';

	Livewire::test(Actors::class)
		->assertDontSee($fakeName);

	Actor::factory()->create(['name' => $fakeName]);

	Livewire::test(Actors::class)
		->assertSee($fakeName);
});

it('shows movie titles for each actor', function () {

	Livewire::test(Actors::class)
		->assertDontSee('Blade Runner');

	$movie = Movie::factory()->create(['title' => 'Blade Runner']);
	$actor = Actor::factory()->create(['name' => 'Harrison Ford']);
	$actor->movies()->attach($movie);

	Livewire::test(Actors::class)
		->assertSee('Harrison Ford')
		->assertSee('Blade Runner');
});