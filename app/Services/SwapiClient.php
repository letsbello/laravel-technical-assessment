<?php

namespace App\Services;

use App\Contracts\SwapiClientInterface;
use App\Dtos\SwapiPerson;
use Illuminate\Support\Facades\Http;

class SwapiClient implements SwapiClientInterface
{

	protected string $baseUrl;

	public function __construct()
	{
		$this->baseUrl = config('swapi.base_url');
	}

	public function getAllPeople(): array
	{

		$response = Http::get("{$this->baseUrl}people/");

		if (!$response->successful()) {
			throw new \RuntimeException("Failed to fetch people: {$response->status()}");
		}

		$data = $response->json();
		if (!is_array($data)) {
			throw new \UnexpectedValueException("Invalid response format from people endpoint.");
		}

		return array_map(fn($person) => $this->mapToDto($person), $data);
	}

	protected function mapToDto(array $person): SwapiPerson
	{
		return new SwapiPerson(
			name: $person['name'],
			height: $person['height'],
			mass: $person['mass'],
			hairColor: $person['hair_color'],
			skinColor: $person['skin_color'],
			eyeColor: $person['eye_color'],
			birthYear: $person['birth_year'],
			homeworld: $person['homeworld'],
			films: $person['films'] ?? [],
			species: $person['species'] ?? [],
			vehicles: $person['vehicles'] ?? [],
			starships: $person['starships'] ?? [],
		);
	}

	public function fetchResource(string $url): array
	{

		$response = Http::get($url);

		if (!$response->successful()) {
			throw new \RuntimeException("Failed to fetch resource: {$url}, status {$response->status()}");
		}

		$data = $response->json();
		if (!is_array($data)) {
			throw new \UnexpectedValueException("Invalid response format from resource: {$url}");
		}

		return $data;
	}
}