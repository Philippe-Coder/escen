<?php

namespace App\Models\Tools;

use MongoDB\Laravel\Eloquent\Builder;

class CustomQuery extends Builder
{

	public function newEloquentBuilder($query): CustomBuilder
	{
		return new CustomBuilder($query);
	}
}
