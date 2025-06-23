<?php

namespace App\Dtos;

class SwapiPerson
{
	public function __construct(
		public string $name,
		public string $height,
		public string $mass,
		public string $hairColor,
		public string $skinColor,
		public string $eyeColor,
		public string $birthYear,
		public string $homeworld,
		public array $films = [],
		public array $species = [],
		public array $vehicles = [],
		public array $starships = [],
	) {}

	public function toJson(): string
	{
		return json_encode($this);
	}
}