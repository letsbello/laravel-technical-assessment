<div class="space-y-4">
	<div class="relative">
		<span class="absolute inset-y-0 left-0 flex items-center pl-3">
			<svg class="h-5 w-5 text-zinc-400" xmlns="http://www.w3.org/2000/svg" fill="none"
				 viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
				<path stroke-linecap="round" stroke-linejoin="round"
					  d="M21 21l-4.35-4.35M16.65 16.65A7.5 7.5 0 1110.5 3a7.5 7.5 0 016.15 13.65z"/>
			</svg>
		</span>

		<input
			type="text"
			wire:model.live="search"
			placeholder="Search actors by name or movie title"
			class="w-full rounded-md border border-zinc-700 bg-zinc-800 px-4 py-2 pl-10 text-zinc-100 placeholder-zinc-400 focus:border-accent focus:ring-2 focus:ring-accent outline-none"
		/>
	</div>

	<div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4">
		@forelse ($people as $character)
			<div class="rounded-lg bg-zinc-900 text-zinc-100 p-4 shadow hover:bg-zinc-800">
				<h2 class="text-lg font-semibold mb-2">{{ $character->name }}</h2>
				<button
					wire:click="openModal({{ $character->toJson() }})"
					class="mt-2 inline-block text-accent-400 hover:text-accent-300 hover:cursor-pointer text-sm font-medium underline"
				>
					View Details
				</button>
			</div>
		@empty
			<div class="p-4 text-center text-lg text-zinc-100">
				No results to show
			</div>
		@endforelse
	</div>

	@if($showModal)
		<div class="fixed inset-0 z-50 flex items-center justify-center bg-black/50">
			<div class="bg-white dark:bg-zinc-900 p-6 rounded-2xl shadow-2xl max-w-md w-full space-y-4 border border-zinc-800">
				<h2 class="text-2xl font-semibold text-zinc-100">{{ $selectedCharacter['name'] }}</h2>
				<ul class="space-y-2 text-md text-zinc-300">
					<li><strong>Height:</strong> {{ $selectedCharacter['height'] }} cm</li>
					<li><strong>Mass:</strong> {{ $selectedCharacter['mass'] }} kg</li>
					<li><strong>Hair Color:</strong> {{ $selectedCharacter['hairColor'] }}</li>
					<li><strong>Skin Color:</strong> {{ $selectedCharacter['skinColor'] }}</li>
					<li><strong>Eye Color:</strong> {{ $selectedCharacter['eyeColor'] }}</li>
					<li><strong>Birth Year:</strong> {{ $selectedCharacter['birthYear'] }}</li>
					<li><strong>Gender:</strong> {{ $selectedCharacter['gender'] ?? 'N/A' }}</li>
					<li><strong>Homeworld:</strong> {{ $selectedCharacter['homeworld'] ?? 'N/A' }}</li>
					<li><strong>Films:</strong> {{ !empty($selectedCharacter['films']) ? collect($selectedCharacter['films'])->join(', ') : 'N/A' }}</li>
					<li><strong>Vehicles:</strong> {{ !empty($selectedCharacter['vehicles']) ? collect($selectedCharacter['vehicles'])->join(', ') : 'N/A' }}</li>
					<li><strong>Starships:</strong> {{ !empty($selectedCharacter['starships']) ? collect($selectedCharacter['starships'])->join(', ') : 'N/A' }}</li>
				</ul>
				<div class="pt-4 text-right">
					<button
						wire:click="closeModal()"
						class="px-4 py-2 bg-zinc-700 hover:bg-zinc-600 text-sm text-white rounded-md shadow-md transition"
					>
						Close
					</button>
				</div>
			</div>
		</div>
	@endif
</div>
