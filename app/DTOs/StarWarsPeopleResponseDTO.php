<?php

namespace App\DTOs;

readonly class StarWarsPeopleResponseDTO
{
    /**
     * @param StarWarsPersonDTO[] $results
     */
    public function __construct(
        public bool $success,
        public array $results,
        public int $count,
        public ?string $next,
        public ?string $previous,
        public ?string $error = null
    ) {}

    public static function fromArray(array $data): self
    {
        return new self(
            success: true,
            results: array_map(fn($person) => StarWarsPersonDTO::fromArray($person), $data['results'] ?? []),
            count: $data['count'] ?? 0,
            next: $data['next'] ?? null,
            previous: $data['previous'] ?? null
        );
    }

    public static function error(string $message): self
    {
        return new self(
            success: false,
            results: [],
            count: 0,
            next: null,
            previous: null,
            error: $message
        );
    }
}
