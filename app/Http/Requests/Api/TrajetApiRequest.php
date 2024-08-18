<?php

namespace App\Http\Requests\Api;

use App\Decorators\ApiRequestDecorator;
use App\Enums\TypeTrajetEnum;
use Illuminate\Validation\Rule;

class TrajetApiRequest extends ApiRequestDecorator
{
	public static function rules(): array
	{
		return [
			'departure' => ['required'],
			'departure_time' => ['required', 'date_format:Y-m-d H:i:s'],
			'places' => ['required', 'integer', 'min:1'],
			'type' => ['required', Rule::enum(TypeTrajetEnum::class)]
		];
	}

	public static function attributes(): array
	{
		return [
			'departure' => __("Le lieu de départ"),
			'departureTime' => __("La date et l'heure de départ"),
			'places' => __("Le nombre de place"),
			'type' => __("Le type de trajet")
		];
	}
}
