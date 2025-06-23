<?php

namespace App\Livewire;

use App\Models\Actor;
use App\Models\Movie;
use Livewire\Component;

class Actors extends Component
{
	protected $with = ['movies:id,title'];
	public function render()
	{
		return view('livewire.actors', [
			'actors' => Actor::all(),
		]);
	}
}
