<?php

namespace App\Http\Requests\Api\Trips;

use App\Decorators\ApiRequestDecorator;
use App\Enums\TypeTrajetEnum;
use App\Models\{Activity, Vehicle};
use Illuminate\Validation\Rule;

class TrajetApiRequest extends ApiRequestDecorator
{
	public static function rules(): array
	{
		return [
			'coordinates' => ['required'],
			'activityId' => ['required', 'exists:' . Activity::class . ',slug'],
			'departureDate' => ['required', 'date'],
			'places' => ['required', 'integer', 'min:1'],
			'type' => ['required', Rule::enum(TypeTrajetEnum::class)],
			'vehicleId' => ['required', 'exists:' . Vehicle::class . ',slug'],
			'address' => ['required'],
			'boxSlug' => ['required', 'string'],
			'boxPrivateEncryptedKey' => ['required', 'string'],
			'boxPublicKey' => ['required', 'string'],
//			'encryptedPrivateKeyByUser' => ['required', 'string'],
		];
	}

	public static function attributes(): array
	{
		return [
			'coordinates' => __("Le lieu de départ"),
			'departureDate' => __("La date et l'heure de départ"),
			'places' => __("Le nombre de place"),
			'type' => __("Le type de trajet"),
			'activityId' => __("L'activité concernée par le trajet"),
			'vehicleId' => __("Le véhicule mis à disposition"),
			'address' => __("L'adresse du lieu de départ"),
		];
	}

	public static function messages(): array
	{
		return [
			'departureDate.required' => __("La date et l'heure de départ sont obligatoires"),
			'departureDate.date_format' => __("La date et/ou l'heure de départ sont mal formatées"),
			'places.min' => __("Le nombre de place doit être supérieur ou égale à 1"),
			'boxPrivateEncryptedKey' => __("Certaines données pour la sécurisation de vos données sont manquantes"),
			'boxPublicKey' => __("Certaines données pour la sécurisation de vos données sont manquantes"),
			'encryptedPrivateKeyByUser' => __("Certaines données pour la sécurisation de vos données sont manquantes"),
			'boxSlug' => __("Certaines données pour la sécurisation de vos données sont manquantes"),
		];
	}

	public static function passedValidation($request): void
	{
		$request->merge([
			'activity' => Activity::query()->firstWhere('slug', $request->input('activityId')),
			'vehicle' => Vehicle::query()->firstWhere('slug', $request->input('vehicleId')),
		]);
	}
}
