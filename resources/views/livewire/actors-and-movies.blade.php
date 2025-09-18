<?php

use App\Models\Actor;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Url;
use Livewire\Volt\Component;
use Livewire\WithPagination;

new #[Layout('components.layouts.app')] class extends Component {
    use WithPagination;

    #[Url(as: 'search')]
    public string $search = '';

    public function updatedSearch(): void
    {
        $this->resetPage();
    }

    public function with(): array
    {
        $query = Actor::with('movies');

        if (!empty($this->search)) {
            $query->where('name', 'like', '%' . $this->search . '%');
        }

        return [
            'actors' => $query->paginate(10),
        ];
    }
}; ?>

<section class="w-full">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <flux:heading size="xl" class="mb-8">Actors & Movies</flux:heading>

        <div class="mb-6">
            <flux:input
                wire:model.live.debounce.500ms="search"
                placeholder="Search actors, movies, genres, directors..."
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
                        wire:click="$set('search', '')"
                        icon="x-mark"
                    >
                        Clear
                    </flux:button>
                </div>
            @endif
        </div>

        <div class="space-y-6">
            @forelse ($actors as $actor)
                <div class="bg-white dark:bg-gray-800 rounded-lg border border-gray-200 dark:border-gray-700 p-6">
                    <div class="space-y-4">
                        <div class="flex items-start justify-between">
                            <div>
                                <flux:heading size="lg" class="text-gray-900 dark:text-gray-100">{{ $actor->name }}</flux:heading>
                                <div class="mt-2 space-y-1">
                                    @if($actor->birth_date)
                                        <flux:text size="sm" class="text-gray-600 dark:text-gray-300">
                                            <span class="font-medium">Born:</span> {{ $actor->birth_date->format('F j, Y') }}
                                        </flux:text>
                                    @endif
                                    @if($actor->nationality)
                                        <flux:text size="sm" class="text-gray-600 dark:text-gray-300">
                                            <span class="font-medium">Nationality:</span> {{ $actor->nationality }}
                                        </flux:text>
                                    @endif
                                </div>
                            </div>
                            <flux:badge variant="outline" size="sm">
                                {{ $actor->movies->count() }} {{ Str::plural('movie', $actor->movies->count()) }}
                            </flux:badge>
                        </div>

                        @if($actor->biography)
                            <flux:text size="sm" class="text-gray-700 dark:text-gray-200">
                                {{ Str::limit($actor->biography, 200) }}
                            </flux:text>
                        @endif

                        @if($actor->movies->count() > 0)
                            <div class="border-t border-gray-200 dark:border-gray-600 pt-4">
                                <flux:heading size="sm" class="mb-3 text-gray-800 dark:text-gray-200">Movies</flux:heading>
                                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                                    @foreach($actor->movies as $movie)
                                        <div class="bg-gray-50 dark:bg-gray-700 rounded-md border border-gray-200 dark:border-gray-600 p-4">
                                            <div class="space-y-2">
                                                <flux:heading size="sm" class="text-gray-900 dark:text-gray-100">{{ $movie->title }}</flux:heading>
                                                <div class="space-y-1">
                                                    @if($movie->release_date)
                                                        <flux:text size="xs" class="text-gray-600 dark:text-gray-300">
                                                            <span class="font-medium">Released:</span> {{ $movie->release_date->format('Y') }}
                                                        </flux:text>
                                                    @endif
                                                    @if($movie->genre)
                                                        <flux:text size="xs" class="text-gray-600 dark:text-gray-300">
                                                            <span class="font-medium">Genre:</span> {{ $movie->genre }}
                                                        </flux:text>
                                                    @endif
                                                    @if($movie->director)
                                                        <flux:text size="xs" class="text-gray-600 dark:text-gray-300">
                                                            <span class="font-medium">Director:</span> {{ $movie->director }}
                                                        </flux:text>
                                                    @endif
                                                    @if($movie->duration)
                                                        <flux:text size="xs" class="text-gray-600 dark:text-gray-300">
                                                            <span class="font-medium">Duration:</span> {{ $movie->duration }} min
                                                        </flux:text>
                                                    @endif
                                                </div>
                                                @if($movie->description)
                                                    <flux:text size="xs" class="text-gray-700 dark:text-gray-200 mt-2">
                                                        {{ Str::limit($movie->description, 100) }}
                                                    </flux:text>
                                                @endif
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        @else
                            <div class="border-t border-gray-200 dark:border-gray-600 pt-4">
                                <flux:text size="sm" class="text-gray-500 dark:text-gray-400 italic">
                                    No movies found for this actor.
                                </flux:text>
                            </div>
                        @endif
                    </div>
                </div>
            @empty
                <div class="bg-white dark:bg-gray-800 rounded-lg border border-gray-200 dark:border-gray-700 p-8 text-center">
                    @if($search)
                        <flux:heading size="lg" class="text-gray-600 dark:text-gray-300 mb-2">No results found</flux:heading>
                        <flux:text class="text-gray-500 dark:text-gray-400">No actors match your search criteria for "{{ $search }}".</flux:text>
                    @else
                        <flux:heading size="lg" class="text-gray-600 dark:text-gray-300 mb-2">No actors found</flux:heading>
                        <flux:text class="text-gray-500 dark:text-gray-400">There are no actors in the database yet.</flux:text>
                    @endif
                </div>
            @endforelse
        </div>

        @if($actors->hasPages())
            <div class="mt-8">
                {{ $actors->links() }}
            </div>
        @endif
    </div>
</section>
