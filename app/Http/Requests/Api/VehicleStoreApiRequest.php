<?php

namespace App\Http\Requests\Api;

use App\Decorators\ApiRequestDecorator;
use App\Enums\PaperEnum;
use App\Enums\TypeVehicleEnum;
use Illuminate\Validation\Rule;

class VehicleStoreApiRequest extends ApiRequestDecorator
{
	public static function rules(): array
	{
//		dd(request()->all());
		$isRequired = request()->routeIs('api.vehicles.store') ? 'required' : 'nullable';

		$alwaysRequiredFields = [
			'brand' => [$isRequired],
			'model' => [$isRequired],
			'immatriculation' => [$isRequired],
			'color' => [$isRequired],
			'places' => [$isRequired],
			'image' => [$isRequired, 'image', 'mimes:jpeg,png,jpg', 'max:5120'],
			...PaperEnum::getRules(PaperEnum::only(5), $isRequired),
			'type' => [$isRequired, Rule::enum(TypeVehicleEnum::class)],
			'visiteTechniqueIssueDate' => [$isRequired, 'date_format:Y-m-d', 'before_or_equal:' . today()->format('Y-m-d')],
			'visiteTechniqueExpirationDate' => [$isRequired, 'date_format:Y-m-d', 'after:' . request()->date('visiteTechniqueIssueDate', 'Y-m-d')],
			'visiteTechniqueReference' => [$isRequired],
		];

		$isRequired = 'nullable';

		$sometimesRequiredFields = [
			...PaperEnum::getRules(PaperEnum::only([0, 1, 2]), $isRequired),
			'tvmYear' => [$isRequired, 'size:4'],
			'tvmReference' => [$isRequired],

			'carteGriseReference' => [$isRequired],

			'assuranceIssueDate' => [$isRequired, 'date_format:Y-m-d', 'before_or_equal:' . today()->format('Y-m-d')],
			'assuranceExpirationDate' => [$isRequired, 'date_format:Y-m-d', 'after:' . request()->date('assuranceIssueDate', 'Y-m-d')],
			'assuranceReference' => [$isRequired],
			'assuranceCompany' => [$isRequired],
		];

		return [
			... $alwaysRequiredFields,
			...$sometimesRequiredFields
		];

		/*return [
			'brand' => [$isRequired],
			'model' => [$isRequired],
			'immatriculation' => [$isRequired],
			'color' => [$isRequired],
			'places' => [$isRequired],
			'image' => [$isRequired, 'image', 'mimes:jpeg,png,jpg', 'max:5120'],
			...PaperEnum::getRules(PaperEnum::only([0, 1, 2, 5]), $isRequired),
			'type' => [$isRequired, Rule::enum(TypeVehicleEnum::class)],

			'visiteTechniqueIssueDate' => [$isRequired, 'date_format:Y-m-d', 'before_or_equal:' . today()->format('Y-m-d')],
			'visiteTechniqueExpirationDate' => [$isRequired, 'date_format:Y-m-d', 'after:' . request()->date('visiteTechniqueIssueDate', 'Y-m-d')],
			'visiteTechniqueReference' => [$isRequired],

			'tvmYear' => [$isRequired, 'size:4'],
			'tvmReference' => [$isRequired],

			'carteGriseReference' => [$isRequired],

			'assuranceIssueDate' => [$isRequired, 'date_format:Y-m-d', 'before_or_equal:' . today()->format('Y-m-d')],
			'assuranceExpirationDate' => [$isRequired, 'date_format:Y-m-d', 'after:' . request()->date('assuranceIssueDate', 'Y-m-d')],
			'assuranceReference' => [$isRequired],
			'assuranceCompany' => [$isRequired],
		];*/
	}

	public static function attributes(): array
	{
		return [
			'brand' => __("La marque du véhicule"),
			'model' => __("Le modèle du véhicule"),
			'immatriculation' => __("L'immatriculation du véhicule"),
			'color' => __("La couleur du véhicule"),
			'image' => __("La photo de votre véhicule"),
			'type' => __('Le type du véhicule'),
			'places' => __('Le nombre de places du véhicule'),

			'assurance' => __("La photo de l'assurance de votre véhicule"),
			'carteGrise' => __("L'image de la carte grise du véhicule"),
			'tvm' => __("L'image de la pièce de la Taxe sur Véhicule Motorisé du véhicule"),
			'visiteTechnique' => __("La photo de la visite technique du véhicule"),

			'tvmYear' => __("L'année de validité de la Taxe sur Véhicule Motorisé"),
			'tvmReference' => __("La référence de la Taxe sur Véhicule Motorisé"),

			'assuranceIssueDate' => __("La date d'émission de l'assurance du véhicule"),
			'assuranceExpirationDate' => __("La date d'expiration de l'assurance"),
			'assuranceReference' => __("La référence de l'assurance"),
			'assuranceCompany' => __("La société d'assurance"),

			'carteGriseReference' => __("La référence de la carte grise"),

			'visiteTechniqueReference' => __("La référence de la visite technique du véhicule"),
			'visiteTechniqueIssueDate' => __("La date d'émission de la visite technique du véhicule"),
			'visiteTechniqueExpirationDate' => __("La d'expiration de la visite technique du véhicule"),
		];
	}

	public static function messages(): array
	{
		return [
			'date_format' => __(":attribute est mal formatée"),
//			'after_or_equal' => __("")//TODO mettre un message adapté pour le français
		];
	}
}
