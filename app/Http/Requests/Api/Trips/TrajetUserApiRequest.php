<?php

namespace App\Http\Requests\Api\Trips;

use App\Decorators\ApiRequestDecorator;
use App\Models\Trajet;
use Illuminate\Http\Request;

class TrajetUserApiRequest extends ApiRequestDecorator
{
	public static function rules(): array
	{
		return [
			'trajetId' => ['required', 'exists:' . Trajet::class . ',slug'],
			'vehiclePlaces' => ['required', 'numeric', 'integer'],
			'places' => ['required', 'integer', 'min:1', 'max:' . request()->integer('vehiclePlaces')]
		];
	}

	public static function attributes(): array
	{
		return [
			'trajetId' => __("le trajet concerné par la réservation"),
			'places' => __("Le nombres de places"),
			'vehiclePlaces' => __("Le nombre de places disponibles")
		];
	}

	public static function passedValidation(Request $request): void
	{
		$request->merge([
			'trajet' => Trajet::query()->firstWhere('slug', $request->input('trajetId'))
		]);
	}
}
