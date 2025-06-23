<?php

namespace App\Contracts;

interface SwapiClientInterface
{
	public function getAllPeople(): array;
}