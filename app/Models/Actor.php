<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Actor extends Model
{
	/** @use HasFactory<\Database\Factories\ActorFactory> */
	use HasFactory;

	protected $with = ['movies:id,title'];
	protected $fillable = [
		'name',
		'birthdate',
		'nationality',
		'biography',
	];

	protected function casts(): array
	{
		return [
			'birthdate' => 'date',
		];
	}

	public function movies()
	{
		return $this->belongsToMany(Movie::class);
	}
}
