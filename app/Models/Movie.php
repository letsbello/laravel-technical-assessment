<?php

namespace App\Models;

use App\Enums\Genre;
use Illuminate\Database\Eloquent\Casts\AsEnumCollection;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Movie extends Model
{
	/** @use HasFactory<\Database\Factories\MovieFactory> */
	use HasFactory;
	protected $fillable = [
		'title',
		'release_year',
		'genre',
		'synopsis',
	];

	protected function casts(): array
	{
		return [
			'genres' => AsEnumCollection::of(Genre::class)
		];
	}
	public function actors()
	{
		return $this->belongsToMany(Actor::class);
	}
}
