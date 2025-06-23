<?php

namespace App\Enums;

enum Genre: string
{
	case Action = 'Action';
	case Adventure = 'Adventure';
	case Comedy = 'Comedy';
	case Drama = 'Drama';
	case Horror = 'Horror';
	case ScienceFiction = 'Science Fiction';
	case Romance = 'Romance';
	case Thriller = 'Thriller';
	case Fantasy = 'Fantasy';
	case Crime = 'Crime';

	public static function values(): array
	{
		return array_column(self::cases(), 'value');
	}
}
