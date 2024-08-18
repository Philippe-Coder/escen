<?php

namespace App\Http\Requests\Api;

use App\Decorators\ApiRequestDecorator;
use App\Enums\TypeImageEnum;

class VehicleApiRequest extends ApiRequestDecorator
{
	public static function rules(): array
	{
		return [
			'brand' => ['required'],
			'model' => ['required'],
			'immatriculation' => ['required'],
			'color' => ['required'],
			...TypeImageEnum::getRules()
		];
	}

	public static function attributes(): array
	{
		return [
			'brand' => __("La marque du véhicule"),
			'model' => __("Le modèle du véhicule"),
			'immatriculation' => __("L'immatriculation du véhicule"),
			'color' => __("La couleur du véhicule"),
			'images.*' => __("Les pièces de votre véhicule sont obligatoires")
		];
	}
}
