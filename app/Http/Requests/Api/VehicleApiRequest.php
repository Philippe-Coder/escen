<?php

namespace App\Http\Requests\Api;

use App\Decorators\ApiRequestDecorator;
use App\Enums\TypeImageEnum;
use App\Enums\TypeVehicleEnum;
use Illuminate\Validation\Rule;

class VehicleApiRequest extends ApiRequestDecorator
{
	public static function rules(): array
	{
		return [
			'brand' => ['required'],
			'model' => ['required'],
			'immatriculation' => ['required'],
			'color' => ['required'],
			...TypeImageEnum::getRules(),
			'type' => ['required', Rule::enum(TypeVehicleEnum::class)]
		];
	}

	public static function attributes(): array
	{
		return [
			'brand' => __("La marque du véhicule"),
			'model' => __("Le modèle du véhicule"),
			'immatriculation' => __("L'immatriculation du véhicule"),
			'color' => __("La couleur du véhicule"),
			'images.*' => __("Les pièces de votre véhicule sont obligatoires"),
			'type' => __('Le type du véhicule'),
//			...TypeImageEnum::all()->map(fn())->toArray()
		];
	}
}
