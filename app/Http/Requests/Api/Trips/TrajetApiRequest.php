<?php

namespace App\Http\Requests\Api\Trips;

use App\Decorators\ApiRequestDecorator;
use App\Enums\TypeTrajetEnum;
use App\Models\Activity;
use App\Models\Vehicle;
use Carbon\Carbon;
use Illuminate\Validation\Rule;

class TrajetApiRequest extends ApiRequestDecorator
{
	public static function rules(): array
	{
		return [
			'departure' => ['required'],
			'activityId' => ['required', 'exists:' . Activity::class . ',slug'],
			'departureTime' => ['required', 'date_format:H:i'],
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

	public static function messages(): array
	{
		return [
			'departureTime.required' => __("La date et l'heure de départ sont obligatoires"),
			'departureTime.date_format' => __("La date et l'heure de départ sont mal formatés"),
			'places.min' => __("Le nombre de place doit être supérieur ou égale à 1"),
		];
	}

	public static function passedValidation($request): void
	{
		$activity = Activity::query()->firstWhere('slug', $request->input('activityId'));
		$time = Carbon::createFromFormat('H:i', $request->input('departureTime'));

		$date = $activity->getAttribute('date');
		$date->setTime($time->hour, $time->minute);

		$request->merge([
			'departureTime' => $date,
			'activity' => $activity
		]);
	}
}
