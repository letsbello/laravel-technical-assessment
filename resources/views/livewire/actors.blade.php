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
