<?php

namespace App\Livewire;

use App\Models\Actor;
use Livewire\Component;

class Actors extends Component
{
	public function render()
	{
		return view('livewire.actors', [
			'actors' => Actor::all(),
		]);
	}
}
