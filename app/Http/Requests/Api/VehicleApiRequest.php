<?php

namespace App\Http\Requests\Api;

use App\Decorators\ApiRequestDecorator;
use App\Enums\PaperEnum;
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
			'places' => ['required'],
			'image' => ['required', 'image', 'mimes:jpeg,png,jpg', 'max:5120'],
			...PaperEnum::getRules(PaperEnum::except([3, 4])),
			'type' => ['required', Rule::enum(TypeVehicleEnum::class)],

			'tvmYear' => ['required', 'size:4'],
			'tvmReference' => ['required'],

			'carteGriseReference' => ['required'],

			'assuranceIssueDate' => ['required', 'date_format:Y-m-d', 'before_or_equal:' . today()->format('Y-m-d')],
			'assuranceExpirationDate' => ['required', 'date_format:Y-m-d', 'after:' . request()->date('assuranceIssueDate', 'Y-m-d')],
			'assuranceReference' => ['required'],
			'assuranceCompany' => ['required'],

			'visiteTechniqueIssueDate' => ['required', 'date_format:Y-m-d', 'before_or_equal:' . today()->format('Y-m-d')],
			'visiteTechniqueExpirationDate' => ['required', 'date_format:Y-m-d', 'after:' . request()->date('technicalVisitIssueDate', 'Y-m-d')],
			'visiteTechniqueReference' => ['required'],

		];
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

			'assurance' => __("La photo de l'assurance de votre véhicule"),
			'carteGrise' => __("L'image de la carte grise du véhicule"),
			'tvm' => __("L'image de la pièce de la Taxe sur Véhicule Motorisé du véhicule"),

			'tvmYear' => __("L'année de validité de la Taxe sur Véhicule Motorisé"),
			'tvmReference' => __("La référence de la Taxe sur Véhicule Motorisé"),

			'assuranceIssueDate' => __("La date d'émission de l'assurance du véhicule"),
			'assuranceExpirationDate' => __("La date d'expiration de l'assurance"),
			'assuranceReference' => __("La référence de l'assurance"),
			'assuranceCompany' => __("La société d'assurance"),

			'carteGriseReference' => __("La référence de la carte grise"),

			'visiteTechnique' => __("La photo de la visite technique du véhicule"),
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
