<?php

namespace App\Livewire;

use App\Models\Actor;
use Livewire\Component;

class Actors extends Component
{
	public string $search = '';

	protected function applySearch($query)
	{
		return $this->search === ''
			? $query
			: $query
				->where(function ($query) {
					$query->where('name', 'LIKE', "%{$this->search}%")
						->orWhereHas('movies', fn($q) =>
						$q->where('title', 'LIKE', "%{$this->search}%"));
				});
	}

	public function render()
	{
		return view('livewire.actors', [
			'actors' => $this->applySearch(Actor::query())->get()
		]);
	}
}
