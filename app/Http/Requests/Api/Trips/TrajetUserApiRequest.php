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
			'places' => [
				'required',
				'min:1',
			]
		];
	}

	public static function attributes(): array
	{
		return [
			'trajetId' => __("Le trajet concerné par la réservation"),
			'places' => __("Le nombres de places"),
			'vehiclePlaces' => __("Le nombre de places disponibles")
		];
	}

	public static function passedValidation(Request $request): void
	{
		$trajet = Trajet::query()->firstWhere('slug', $request->input('trajetId'));

		if (!$trajet) {
			abort(422, __("Le trajet concerné par la réservation est invalide"));
		}

		$trajet->load('initiator')->load('activity');

		if ($trajet->getAttribute('places') < $request->input('places')) {
			abort(422, __("Le nombre de place que vous demandez ne peut dépasser") . ' ' . $trajet->getAttribute('places'));
		}

		if ($trajet->getAttribute("user_id") === $request->user()->id)
			abort(422, __("Vous ne pouvez faire de réservation sur votre propre trajet"));

		$request->merge([
			'trajet' => $trajet,
		]);
	}
}
