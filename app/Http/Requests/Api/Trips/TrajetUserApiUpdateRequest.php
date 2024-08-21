<?php

namespace App\Http\Requests\Api\Trips;

use App\Decorators\ApiRequestDecorator;
use App\Enums\DemandeStatutEnum;
use App\Models\Trajet;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class TrajetUserApiUpdateRequest extends ApiRequestDecorator
{
	public static function rules(): array
	{
		return [
			'trajetId' => ['required', 'exists:' . Trajet::class . ',slug'],
			'status' => ['required', Rule::enum(DemandeStatutEnum::class)]
		];
	}

	public static function attributes(): array
	{
		return [
			'trajetId' => __("le trajet concerné par la réservation"),
			'places' => __("Le nombres de places")
		];
	}

	public static function passedValidation(Request $request): void
	{
		$request->merge([
			'reservation' => Trajet::query()->firstWhere('slug', $request->input('trajetId')),
			'status' => $request->enum('status', DemandeStatutEnum::class)
		]);
	}
}
