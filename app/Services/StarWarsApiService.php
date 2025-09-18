<?php

namespace App\Services;

use App\DTOs\StarWarsPeopleResponseDTO;
use App\DTOs\StarWarsPersonDTO;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class StarWarsApiService
{
    private const BASE_URL = 'https://swapi.dev/api';
    private const CACHE_TTL = 3600;

    public function searchPeople(string $search = ''): StarWarsPeopleResponseDTO
    {
        $cacheKey = "starwars_people_search_" . md5($search);

        return Cache::remember($cacheKey, self::CACHE_TTL, function () use ($search) {
            try {
                $url = self::BASE_URL . '/people/';
                $params = [];

                if (!empty($search)) {
                    $params['search'] = $search;
                }

                $response = Http::timeout(10)->get($url, $params);

                if ($response->successful()) {
                    return StarWarsPeopleResponseDTO::fromArray($response->json());
                }

                Log::error('SW-API request failed', [
                    'status' => $response->status(),
                    'body' => $response->body()
                ]);

                return StarWarsPeopleResponseDTO::error('API request failed');

            } catch (\Exception $e) {
                Log::error('SW-API service error', [
                    'message' => $e->getMessage(),
                    'search' => $search
                ]);

                return StarWarsPeopleResponseDTO::error('Service temporarily unavailable');
            }
        });
    }
}
