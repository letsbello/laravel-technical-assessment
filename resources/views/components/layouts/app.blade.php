<x-layouts.app.sidebar :title="$title ?? null">
    <flux:main>
        <nav class="flex gap-4 p-4 bg-zinc-800 text-zinc-100 text-lg justify-center">
            <a
                href="{{ route('actors') }}"
                @class([
					'hover:underline',
					'font-semibold' => request()->routeIs('actors'),
				])
            >
                Actors
            </a>

            <a
                href="{{ route('starwars-people') }}"
                @class([
					'hover:underline',
					'font-semibold' => request()->routeIs('starwars-people'),
				])
            >
                Star Wars
            </a>
        </nav>
        
        {{ $slot }}
    </flux:main>
</x-layouts.app.sidebar>
