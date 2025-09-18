<?php

use App\DTOs\StarWarsPeopleResponseDTO;
use App\DTOs\StarWarsPersonDTO;
use App\Models\User;
use App\Services\StarWarsApiService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Mockery;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->user = User::factory()->create();
    $this->actingAs($this->user);
});

describe('Star Wars People Livewire Component', function () {

    it('displays initial state with search input and welcome message', function () {
        Livewire::test('star-wars-people')
            ->assertSee('Star Wars People Search')
            ->assertSee('Search Star Wars characters...')
            ->assertSee('Search Star Wars Characters')
            ->assertSee('Enter a character name above to start searching.');
    });

    it('performs search when search term is provided', function () {
        $mockPerson = new StarWarsPersonDTO(
            name: 'Luke Skywalker',
            birthYear: '19BBY',
            eyeColor: 'blue',
            gender: 'male',
            hairColor: 'blond',
            height: '172',
            mass: '77',
            skinColor: 'fair',
            homeworld: 'https://swapi.dev/api/planets/1/',
            films: ['https://swapi.dev/api/films/1/'],
            species: [],
            starships: ['https://swapi.dev/api/starships/12/'],
            vehicles: ['https://swapi.dev/api/vehicles/14/'],
            url: 'https://swapi.dev/api/people/1/',
            created: '2014-12-09T13:50:51.644000Z',
            edited: '2014-12-20T21:17:56.891000Z'
        );

        $mockResponse = new StarWarsPeopleResponseDTO(
            success: true,
            results: [$mockPerson],
            count: 1,
            next: null,
            previous: null
        );

        $mockService = Mockery::mock(StarWarsApiService::class);
        $mockService->shouldReceive('searchPeople')
            ->with('Luke')
            ->once()
            ->andReturn($mockResponse);

        $this->app->instance(StarWarsApiService::class, $mockService);

        Livewire::test('star-wars-people')
            ->set('search', 'Luke')
            ->assertSee('Luke Skywalker')
            ->assertSee('Found 1 character')
            ->assertSee('19BBY')
            ->assertSee('Male')
            ->assertSee('172 cm')
            ->assertSee('77 kg')
            ->assertSee('Blue')
            ->assertSee('Blond')
            ->assertSee('Fair');
    });

    it('displays loading state during search', function () {
        $mockService = Mockery::mock(StarWarsApiService::class);
        $mockService->shouldReceive('searchPeople')->andReturn(
            new StarWarsPeopleResponseDTO(true, [], 0, null, null)
        );

        $this->app->instance(StarWarsApiService::class, $mockService);

        $component = Livewire::test('star-wars-people');
        $component->set('loading', true);

        $component->assertSee('Searching...');
    });

    it('displays error message when API returns error', function () {
        $mockResponse = StarWarsPeopleResponseDTO::error('API request failed');

        $mockService = Mockery::mock(StarWarsApiService::class);
        $mockService->shouldReceive('searchPeople')
            ->with('invalid')
            ->once()
            ->andReturn($mockResponse);

        $this->app->instance(StarWarsApiService::class, $mockService);

        Livewire::test('star-wars-people')
            ->set('search', 'invalid')
            ->assertSee('API request failed');
    });

    it('clears search when clear button is clicked', function () {
        Livewire::test('star-wars-people')
            ->set('search', 'Luke')
            ->call('clearSearch')
            ->assertSet('search', '')
            ->assertSet('people', [])
            ->assertSet('totalCount', 0)
            ->assertSet('error', '');
    });

    it('displays character badges for films, starships, and vehicles', function () {
        $mockPerson = new StarWarsPersonDTO(
            name: 'Han Solo',
            birthYear: '29BBY',
            eyeColor: 'brown',
            gender: 'male',
            hairColor: 'brown',
            height: '180',
            mass: '80',
            skinColor: 'fair',
            homeworld: 'https://swapi.dev/api/planets/22/',
            films: ['https://swapi.dev/api/films/1/', 'https://swapi.dev/api/films/2/'],
            species: [],
            starships: ['https://swapi.dev/api/starships/10/', 'https://swapi.dev/api/starships/22/'],
            vehicles: ['https://swapi.dev/api/vehicles/14/'],
            url: 'https://swapi.dev/api/people/14/',
            created: '2014-12-10T16:49:14.582000Z',
            edited: '2014-12-20T21:17:50.334000Z'
        );

        $mockResponse = new StarWarsPeopleResponseDTO(
            success: true,
            results: [$mockPerson],
            count: 1,
            next: null,
            previous: null
        );

        $mockService = Mockery::mock(StarWarsApiService::class);
        $mockService->shouldReceive('searchPeople')
            ->with('Han')
            ->once()
            ->andReturn($mockResponse);

        $this->app->instance(StarWarsApiService::class, $mockService);

        Livewire::test('star-wars-people')
            ->set('search', 'Han')
            ->assertSee('Han Solo')
            ->assertSee('2 films')
            ->assertSee('2 starships')
            ->assertSee('1 vehicle')
            ->assertSee('Appears in 2 films')
            ->assertSee('Pilots 2 starships')
            ->assertSee('Pilots 1 vehicle');
    });

    it('handles characters with unknown attributes', function () {
        $mockPerson = new StarWarsPersonDTO(
            name: 'Unknown Character',
            birthYear: 'unknown',
            eyeColor: 'unknown',
            gender: 'unknown',
            hairColor: 'unknown',
            height: 'unknown',
            mass: 'unknown',
            skinColor: 'unknown',
            homeworld: '',
            films: [],
            species: [],
            starships: [],
            vehicles: [],
            url: '',
            created: '',
            edited: ''
        );

        $mockResponse = new StarWarsPeopleResponseDTO(
            success: true,
            results: [$mockPerson],
            count: 1,
            next: null,
            previous: null
        );

        $mockService = Mockery::mock(StarWarsApiService::class);
        $mockService->shouldReceive('searchPeople')
            ->with('unknown')
            ->once()
            ->andReturn($mockResponse);

        $this->app->instance(StarWarsApiService::class, $mockService);

        Livewire::test('star-wars-people')
            ->set('search', 'unknown')
            ->assertSee('Unknown Character')
            ->assertDontSee('Birth Year:')
            ->assertDontSee('Gender:')
            ->assertDontSee('Height:')
            ->assertDontSee('Mass:')
            ->assertDontSee('Eye Color:')
            ->assertDontSee('Hair Color:')
            ->assertDontSee('Skin Color:');
    });

    it('displays multiple search results correctly', function () {
        $mockPerson1 = new StarWarsPersonDTO(
            name: 'Luke Skywalker',
            birthYear: '19BBY',
            eyeColor: 'blue',
            gender: 'male',
            hairColor: 'blond',
            height: '172',
            mass: '77',
            skinColor: 'fair',
            homeworld: 'https://swapi.dev/api/planets/1/',
            films: ['https://swapi.dev/api/films/1/'],
            species: [],
            starships: [],
            vehicles: [],
            url: 'https://swapi.dev/api/people/1/',
            created: '2014-12-09T13:50:51.644000Z',
            edited: '2014-12-20T21:17:56.891000Z'
        );

        $mockPerson2 = new StarWarsPersonDTO(
            name: 'Leia Organa',
            birthYear: '19BBY',
            eyeColor: 'brown',
            gender: 'female',
            hairColor: 'brown',
            height: '150',
            mass: '49',
            skinColor: 'light',
            homeworld: 'https://swapi.dev/api/planets/2/',
            films: ['https://swapi.dev/api/films/1/'],
            species: [],
            starships: [],
            vehicles: [],
            url: 'https://swapi.dev/api/people/5/',
            created: '2014-12-10T15:20:09.791000Z',
            edited: '2014-12-20T21:17:50.315000Z'
        );

        $mockResponse = new StarWarsPeopleResponseDTO(
            success: true,
            results: [$mockPerson1, $mockPerson2],
            count: 2,
            next: null,
            previous: null
        );

        $mockService = Mockery::mock(StarWarsApiService::class);
        $mockService->shouldReceive('searchPeople')
            ->with('skywalker')
            ->once()
            ->andReturn($mockResponse);

        $this->app->instance(StarWarsApiService::class, $mockService);

        Livewire::test('star-wars-people')
            ->set('search', 'skywalker')
            ->assertSee('Found 2 characters')
            ->assertSee('Luke Skywalker')
            ->assertSee('Leia Organa');
    });

    it('handles exception in search gracefully', function () {
        $mockService = Mockery::mock(StarWarsApiService::class);
        $mockService->shouldReceive('searchPeople')
            ->with('error')
            ->once()
            ->andThrow(new \Exception('Network error'));

        $this->app->instance(StarWarsApiService::class, $mockService);

        Livewire::test('star-wars-people')
            ->set('search', 'error')
            ->assertSee('An unexpected error occurred');
    });

    it('performs search on mount when search parameter is provided', function () {
        $mockPerson = new StarWarsPersonDTO(
            name: 'Darth Vader',
            birthYear: '41.9BBY',
            eyeColor: 'yellow',
            gender: 'male',
            hairColor: 'none',
            height: '202',
            mass: '136',
            skinColor: 'white',
            homeworld: 'https://swapi.dev/api/planets/1/',
            films: ['https://swapi.dev/api/films/1/'],
            species: [],
            starships: [],
            vehicles: [],
            url: 'https://swapi.dev/api/people/4/',
            created: '2014-12-10T15:18:20.704000Z',
            edited: '2014-12-20T21:17:50.313000Z'
        );

        $mockResponse = new StarWarsPeopleResponseDTO(
            success: true,
            results: [$mockPerson],
            count: 1,
            next: null,
            previous: null
        );

        $mockService = Mockery::mock(StarWarsApiService::class);
        $mockService->shouldReceive('searchPeople')
            ->with('vader')
            ->once()
            ->andReturn($mockResponse);

        $this->app->instance(StarWarsApiService::class, $mockService);

        Livewire::test('star-wars-people', ['search' => 'vader'])
            ->assertSee('Darth Vader');
    });
});
