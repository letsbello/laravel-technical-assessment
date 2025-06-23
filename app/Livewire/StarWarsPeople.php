<?php

namespace App\Livewire;

use App\Contracts\SwapiClientInterface;
use App\Dtos\SwapiPerson;
use Livewire\Attributes\Computed;
use Livewire\Component;

class StarWarsPeople extends Component
{

	public array $selectedCharacter = [];
	public bool $showModal = false;
	public string $search = '';
	protected $client;

	public function boot(SwapiClientInterface $client)
	{
		$this->client = $client;
	}

	public function render()
	{
		$filtered = collect($this->allPeople)
			->filter(fn(SwapiPerson $person) => str_contains(
				strtolower($person->name),
				strtolower($this->search)
			));

		return view('livewire.star-wars-people', [
			'people' => $filtered
		]);
	}
	
	public function openModal($character)
	{

		$resolve = fn($url) => $this->client->fetchResource($url)['name'] ?? $this->client->fetchResource($url)['title'] ?? 'N/A';

		$character['homeworld'] = $resolve($character['homeworld']);
		$character['films'] = array_map($resolve, $character['films']);
		$character['vehicles'] = array_map($resolve, $character['vehicles']);
		$character['starships'] = array_map($resolve, $character['starships']);

		$this->selectedCharacter = $character;
		$this->showModal = true;
	}
	
	public function closeModal()
	{
		$this->selectedCharacter = [];
		$this->showModal = false;
	}
	#[Computed]
	public function allPeople()
	{
		return $this->client->getAllPeople();
	}
}
