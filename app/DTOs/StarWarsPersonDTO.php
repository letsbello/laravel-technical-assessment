<?php

namespace App\DTOs;

readonly class StarWarsPersonDTO
{
    public function __construct(
        public string $name,
        public string $birthYear,
        public string $eyeColor,
        public string $gender,
        public string $hairColor,
        public string $height,
        public string $mass,
        public string $skinColor,
        public string $homeworld,
        public array  $films,
        public array  $species,
        public array  $starships,
        public array  $vehicles,
        public string $url,
        public string $created,
        public string $edited
    ) {}

    public static function fromArray(array $data): self
    {
        return new self(
            name: $data['name'] ?? 'Unknown',
            birthYear: $data['birth_year'] ?? 'unknown',
            eyeColor: $data['eye_color'] ?? 'unknown',
            gender: $data['gender'] ?? 'unknown',
            hairColor: $data['hair_color'] ?? 'unknown',
            height: $data['height'] ?? 'unknown',
            mass: $data['mass'] ?? 'unknown',
            skinColor: $data['skin_color'] ?? 'unknown',
            homeworld: $data['homeworld'] ?? '',
            films: $data['films'] ?? [],
            species: $data['species'] ?? [],
            starships: $data['starships'] ?? [],
            vehicles: $data['vehicles'] ?? [],
            url: $data['url'] ?? '',
            created: $data['created'] ?? '',
            edited: $data['edited'] ?? ''
        );
    }

    public function toArray(): array
    {
        return [
            'name' => $this->name,
            'birth_year' => $this->birthYear,
            'eye_color' => $this->eyeColor,
            'gender' => $this->gender,
            'hair_color' => $this->hairColor,
            'height' => $this->height,
            'mass' => $this->mass,
            'skin_color' => $this->skinColor,
            'homeworld' => $this->homeworld,
            'films' => $this->films,
            'species' => $this->species,
            'starships' => $this->starships,
            'vehicles' => $this->vehicles,
            'url' => $this->url,
            'created' => $this->created,
            'edited' => $this->edited,
        ];
    }
}
