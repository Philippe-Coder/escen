<?php

namespace App\Http\Requests\Api;

use App\Decorators\ApiRequestDecorator;
use App\Models\Trajet;

class TrajetUserApiRequest extends ApiRequestDecorator
{
	public static function rules(): array
	{
		return [
			'trajetId' => ['required', 'exists:' . Trajet::class . ',id'],
			'places' => ['required', 'integer', 'min:1']
		];
	}

	public static function attributes(): array
	{
		return [
			'trajetId' => __("le trajet concerné par la réservation"),
			'places' => __("Le nombres de places")
		];
	}
}
