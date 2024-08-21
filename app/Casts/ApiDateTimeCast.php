<?php

namespace App\Casts;

use Carbon\Carbon;
use Illuminate\Contracts\Database\Eloquent\CastsAttributes;
use Illuminate\Database\Eloquent\Model;

class ApiDateTimeCast implements CastsAttributes
{

	public function get(Model $model, string $key, mixed $value, array $attributes): string
	{
		return formatDateForApi(Carbon::make($value));
	}

	public function set(Model $model, string $key, mixed $value, array $attributes): mixed
	{
		return $value;
	}
}
