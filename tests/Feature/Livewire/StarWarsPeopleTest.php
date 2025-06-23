<?php

use Livewire\Livewire;
use App\Livewire\StarWarsPeople;
use App\Dtos\SwapiPerson;
use App\Contracts\SwapiClientInterface;

beforeEach(function () {
	$this->mockClient = mock(SwapiClientInterface::class);
	$this->mockClient->shouldReceive('getAllPeople')->andReturn([
		new SwapiPerson(
			name: 'Luke Skywalker',
			height: '172',
			mass: '77',
			hairColor: 'blond',
			skinColor: 'fair',
			eyeColor: 'blue',
			birthYear: '19BBY',
			homeworld: 'url-homeworld',
			films: ['url-film'],
			species: [],
			vehicles: [],
			starships: [],
		),
	]);
	app()->instance(SwapiClientInterface::class, $this->mockClient);
});

it('displays characters from API', function () {
	Livewire::test(StarWarsPeople::class)
		->assertSee('Luke Skywalker');
});

it('filters characters by name', function () {
	Livewire::test(StarWarsPeople::class)
		->set('search', 'luke')
		->assertSee('Luke Skywalker')
		->set('search', 'vader')
		->assertDontSee('Luke Skywalker');
});

it('opens modal and resolves external data for a character', function () {
	$this->mockClient->shouldReceive('fetchResource')->with('url-homeworld')->andReturn(['name' => 'Tatooine']);
	$this->mockClient->shouldReceive('fetchResource')->with('url-film')->andReturn(['title' => 'A New Hope']);

	Livewire::test(StarWarsPeople::class)
		->call('openModal', [
			'name' => 'Luke Skywalker',
			'height' => '172',
			'mass' => '77',
			'hairColor' => 'blond',
			'skinColor' => 'fair',
			'eyeColor' => 'blue',
			'birthYear' => '19BBY',
			'homeworld' => 'url-homeworld',
			'films' => ['url-film'],
			'species' => [],
			'vehicles' => [],
			'starships' => [],
		])
		->assertSet('selectedCharacter.name', 'Luke Skywalker')
		->assertSet('selectedCharacter.homeworld', 'Tatooine')
		->assertSet('selectedCharacter.films.0', 'A New Hope')
		->assertSet('showModal', true);
});