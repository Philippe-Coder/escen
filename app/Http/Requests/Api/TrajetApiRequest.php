<?php

namespace App\Http\Requests\Api;

use App\Decorators\ApiRequestDecorator;
use App\Enums\TypeTrajetEnum;
use App\Models\Activity;
use App\Models\Vehicle;
use Illuminate\Validation\Rule;

class TrajetApiRequest extends ApiRequestDecorator
{
	public static function rules(): array
	{
		return [
			'departure' => ['required'],
			'activityId' => ['required', 'exists:' . Activity::class . ',id'],
			'departureTime' => ['required', 'date_format:Y-m-d H:i:s'],
			'places' => ['required', 'integer', 'min:1'],
			'type' => ['required', Rule::enum(TypeTrajetEnum::class)],
			'vehicleId' => ['required', 'exists:' . Vehicle::class . ',id']
		];
	}

	public static function attributes(): array
	{
		return [
			'departure' => __("Le lieu de départ"),
			'departureTime' => __("La date et l'heure de départ"),
			'places' => __("Le nombre de place"),
			'type' => __("Le type de trajet"),
			'activityId' => __("L'activité concernée par le trajet"),
			'vehicleId' => __("Le vehicule mis à disposition")
		];
	}
}
