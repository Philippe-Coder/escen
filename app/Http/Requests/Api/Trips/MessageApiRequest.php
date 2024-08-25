<?php

namespace App\Http\Requests\Api\Trips;

use App\Decorators\ApiRequestDecorator;
use App\Models\Trajet;

class MessageApiRequest extends ApiRequestDecorator
{
	public static function rules(): array
	{
		return [
			'content' => ['required'],
			'trajetId' => ['required', 'exists:' . Trajet::class . ',slug']
		];
	}

	public static function attributes(): array
	{
		return [
			'content' => __("Le contenu du message"),
			'trajetId' => __("Le trajet"),
		];
	}

	public static function passedValidation($request): void
	{
		$trip = Trajet::query()->firstWhere('slug', $request->input('trajetId'));

		$request->merge([
			'trajet' => $trip
		]);
	}
}
