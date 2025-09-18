<?php

use App\Services\StarWarsApiService;
use App\DTOs\StarWarsPeopleResponseDTO;
use App\DTOs\StarWarsPersonDTO;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Url;
use Livewire\Volt\Component;

new #[Layout('components.layouts.app')] class extends Component {

    #[Url(as: 'search')]
    public string $search = '';

    public array $people = [];
    public bool $loading = false;
    public string $error = '';
    public int $totalCount = 0;

    public function mount(): void
    {
        if (!empty($this->search)) {
            $this->searchPeople();
        }
    }

    public function updatedSearch(): void
    {
        $this->searchPeople();
    }

    public function searchPeople(): void
    {
        $this->loading = true;
        $this->error = '';

        try {
            $starWarsService = app(StarWarsApiService::class);
            $result = $starWarsService->searchPeople($this->search);

            if ($result->success) {
                $this->people = array_map(fn(StarWarsPersonDTO $person) => $person->toArray(), $result->results);
                $this->totalCount = $result->count;
            } else {
                $this->error = $result->error ?? 'Unknown error occurred';
                $this->people = [];
                $this->totalCount = 0;
            }
        } catch (Exception $e) {
            $this->error = 'An unexpected error occurred';
            $this->people = [];
            $this->totalCount = 0;
        }

        $this->loading = false;
    }

    public function clearSearch(): void
    {
        $this->search = '';
        $this->people = [];
        $this->totalCount = 0;
        $this->error = '';
    }
}; ?>

<section class="w-full">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <flux:heading size="xl" class="mb-8">Star Wars People Search</flux:heading>

        <div class="mb-6">
            <flux:input
                wire:model.live.debounce.500ms="search"
                placeholder="Search Star Wars characters..."
                icon="magnifying-glass"
                class="w-full max-w-md"
            />
            @if($search)
                <div class="mt-2 flex items-center gap-2">
                    <flux:text size="sm" class="text-gray-600 dark:text-gray-300">
                        Searching for: <span class="font-medium">"{{ $search }}"</span>
                    </flux:text>
                    <flux:button
                        size="sm"
                        variant="ghost"
                        wire:click="clearSearch"
                        icon="x-mark"
                    >
                        Clear
                    </flux:button>
                </div>
            @endif

            @if($totalCount > 0)
                <div class="mt-2">
                    <flux:text size="sm" class="text-gray-600 dark:text-gray-300">
                        Found {{ $totalCount }} {{ Str::plural('character', $totalCount) }}
                    </flux:text>
                </div>
            @endif
        </div>

        @if($loading)
            <div class="flex justify-center items-center py-12">
                <div class="animate-spin rounded-full h-8 w-8 border-b-2 border-blue-600"></div>
                <flux:text class="ml-3 text-gray-600 dark:text-gray-300">Searching...</flux:text>
            </div>
        @elseif($error)
            <div class="bg-red-50 dark:bg-red-900/20 border border-red-200 dark:border-red-800 rounded-lg p-4 mb-6">
                <flux:text class="text-red-800 dark:text-red-200">{{ $error }}</flux:text>
            </div>
        @endif

        <div class="space-y-6">
            @forelse ($people as $person)
                <div class="bg-white dark:bg-gray-800 rounded-lg border border-gray-200 dark:border-gray-700 p-6">
                    <div class="space-y-4">
                        <div class="flex items-start justify-between">
                            <div>
                                <flux:heading size="lg" class="text-gray-900 dark:text-gray-100">{{ $person['name'] }}</flux:heading>
                                <div class="mt-2 grid grid-cols-1 md:grid-cols-2 gap-y-1 gap-x-6">
                                    @if($person['birth_year'] && $person['birth_year'] !== 'unknown')
                                        <flux:text size="sm" class="text-gray-600 dark:text-gray-300">
                                            <span class="font-medium">Birth Year:</span> {{ $person['birth_year'] }}
                                        </flux:text>
                                    @endif
                                    @if($person['gender'] && $person['gender'] !== 'unknown')
                                        <flux:text size="sm" class="text-gray-600 dark:text-gray-300">
                                            <span class="font-medium">Gender:</span> {{ ucfirst($person['gender']) }}
                                        </flux:text>
                                    @endif
                                    @if($person['height'] && $person['height'] !== 'unknown')
                                        <flux:text size="sm" class="text-gray-600 dark:text-gray-300">
                                            <span class="font-medium">Height:</span> {{ $person['height'] }} cm
                                        </flux:text>
                                    @endif
                                    @if($person['mass'] && $person['mass'] !== 'unknown')
                                        <flux:text size="sm" class="text-gray-600 dark:text-gray-300">
                                            <span class="font-medium">Mass:</span> {{ $person['mass'] }} kg
                                        </flux:text>
                                    @endif
                                    @if($person['eye_color'] && $person['eye_color'] !== 'unknown')
                                        <flux:text size="sm" class="text-gray-600 dark:text-gray-300">
                                            <span class="font-medium">Eye Color:</span> {{ ucwords($person['eye_color']) }}
                                        </flux:text>
                                    @endif
                                    @if($person['hair_color'] && $person['hair_color'] !== 'unknown')
                                        <flux:text size="sm" class="text-gray-600 dark:text-gray-300">
                                            <span class="font-medium">Hair Color:</span> {{ ucwords($person['hair_color']) }}
                                        </flux:text>
                                    @endif
                                    @if($person['skin_color'] && $person['skin_color'] !== 'unknown')
                                        <flux:text size="sm" class="text-gray-600 dark:text-gray-300">
                                            <span class="font-medium">Skin Color:</span> {{ ucwords($person['skin_color']) }}
                                        </flux:text>
                                    @endif
                                </div>
                            </div>
                            <div class="flex flex-col gap-2">
                                @if(count($person['films']) > 0)
                                    <flux:badge variant="outline" size="sm">
                                        {{ count($person['films']) }} {{ Str::plural('film', count($person['films'])) }}
                                    </flux:badge>
                                @endif
                                @if(count($person['starships']) > 0)
                                    <flux:badge variant="outline" size="sm">
                                        {{ count($person['starships']) }} {{ Str::plural('starship', count($person['starships'])) }}
                                    </flux:badge>
                                @endif
                                @if(count($person['vehicles']) > 0)
                                    <flux:badge variant="outline" size="sm">
                                        {{ count($person['vehicles']) }} {{ Str::plural('vehicle', count($person['vehicles'])) }}
                                    </flux:badge>
                                @endif
                            </div>
                        </div>

                        @if(count($person['films']) > 0 || count($person['starships']) > 0 || count($person['vehicles']) > 0)
                            <div class="border-t border-gray-200 dark:border-gray-600 pt-4">
                                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                                    @if(count($person['films']) > 0)
                                        <div>
                                            <flux:heading size="sm" class="mb-2 text-gray-800 dark:text-gray-200">Films</flux:heading>
                                            <flux:text size="xs" class="text-gray-600 dark:text-gray-300">
                                                Appears in {{ count($person['films']) }} {{ Str::plural('film', count($person['films'])) }}
                                            </flux:text>
                                        </div>
                                    @endif
                                    @if(count($person['starships']) > 0)
                                        <div>
                                            <flux:heading size="sm" class="mb-2 text-gray-800 dark:text-gray-200">Starships</flux:heading>
                                            <flux:text size="xs" class="text-gray-600 dark:text-gray-300">
                                                Pilots {{ count($person['starships']) }} {{ Str::plural('starship', count($person['starships'])) }}
                                            </flux:text>
                                        </div>
                                    @endif
                                    @if(count($person['vehicles']) > 0)
                                        <div>
                                            <flux:heading size="sm" class="mb-2 text-gray-800 dark:text-gray-200">Vehicles</flux:heading>
                                            <flux:text size="xs" class="text-gray-600 dark:text-gray-300">
                                                Pilots {{ count($person['vehicles']) }} {{ Str::plural('vehicle', count($person['vehicles'])) }}
                                            </flux:text>
                                        </div>
                                    @endif
                                </div>
                            </div>
                        @endif
                    </div>
                </div>
            @empty
                @if(!$loading && !$error)
                    <div class="bg-white dark:bg-gray-800 rounded-lg border border-gray-200 dark:border-gray-700 p-8 text-center">
                        @if($search)
                            <flux:heading size="lg" class="text-gray-600 dark:text-gray-300 mb-2">No results found</flux:heading>
                            <flux:text class="text-gray-500 dark:text-gray-400">No characters match your search criteria for "{{ $search }}".</flux:text>
                        @else
                            <flux:heading size="lg" class="text-gray-600 dark:text-gray-300 mb-2">Search Star Wars Characters</flux:heading>
                            <flux:text class="text-gray-500 dark:text-gray-400">Enter a character name above to start searching.</flux:text>
                        @endif
                    </div>
                @endif
            @endforelse
        </div>
    </div>
</section>
