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
	<div class="overflow-x-auto">
		<table class="min-w-full divide-y divide-zinc-700 bg-zinc-900 text-left text-sm text-zinc-200">
			<thead class="bg-zinc-800 text-zinc-300">
			<tr>
				<th class="px-4 py-2">Name</th>
				<th class="px-4 py-2">Birthdate</th>
				<th class="px-4 py-2">Nationality</th>
				<th class="px-4 py-2">Biography</th>
				<th class="px-4 py-2">Movies</th>
			</tr>
			</thead>
			<tbody class="divide-y divide-zinc-800">
			@foreach ($actors as $actor)
				<tr class="hover:bg-zinc-800">
					<td class="px-4 py-2">{{ $actor->name }}</td>
					<td class="px-4 py-2">{{ $actor->birthdate?->format('F j, Y') }}</td>
					<td class="px-4 py-2">{{ $actor->nationality ?? '—' }}</td>
					<td class="px-4 py-2">{{ Str::words($actor->biography, 10, '...') }}</td>
					<td class="px-4 py-2">
						{{ $actor->movies->pluck('title')->join(', ') }}
					</td>
				</tr>
			@endforeach
			</tbody>
		</table>
	</div>
</div>