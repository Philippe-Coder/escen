<?php

namespace App\Http\Requests\Api;

use App\Decorators\ApiRequestDecorator;
use App\Enums\TypeVehicleEnum;
use App\Enums\PaperEnum;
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
			'image' => ['required', 'image', 'mimes:jpeg,png,jpg', 'max:5120'],
			...PaperEnum::getRules(),
			'type' => ['required', Rule::enum(TypeVehicleEnum::class)],
			'tvmIssueDate' => ['required', 'date_format:Y-m-d', 'before_or_equal:today'],
			'tvmExpirationDate' => ['required', 'date_format:Y-m-d'],
			'tvmReference' => ['required'],
			'assuranceIssueDate' => ['required', 'date_format:Y-m-d', 'before_or_equal:today'],
			'assuranceExpirationDate' => ['required', 'date_format:Y-m-d'],
			'assuranceReference' => ['required'],
			'carteGriseReference' => ['required'],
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
			'tvmRecto' => __("L'image recto de la pièce de la Taxe sur Véhicule Motorisé du véhicule"),
			'tvmVerso' => __("L'image verso de la pièce de la Taxe sur Véhicule Motorisé du véhicule"),
			'assuranceRecto' => __("L'image recto de l'assurance du véhicule"),
			'assuranceVerso' => __("L'image verso de l'assurance du véhicule"),
			'carteGriseRecto' => __("L'image recto de la carte grise du véhicule"),
			'carteGriseVerso' => __("L'image verso de la carte grise du véhicule"),
			'tvmIssueDate' => __("La date d'émission de la Taxe sur Véhicule Motorisé"),
			'tvmExpirationDate' => __("La date d'expiration de la Taxe sur Véhicule Motorisé"),
			'tvmReference' => __("La référence de la Taxe sur Véhicule Motorisé"),
			'assuranceIssueDate' => __("La date d'émission de l'assurance du véhicule"),
			'assuranceExpirationDate' => __("La date d'expiration de l'assurance"),
			'assuranceReference' => __("La référence de l'assurance"),
//			'carteGriseIssueDate' => __("La date d'émission de la carte grise du véhicule"),
//			'carteGriseExpirationDate' => __("La date d'expiration de la carte grise"),
			'carteGriseReference' => __("La référence de la carte grise"),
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
