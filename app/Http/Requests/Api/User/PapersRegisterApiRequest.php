<?php

namespace App\Http\Requests\Api\User;

use App\Decorators\ApiRequestDecorator;
use App\Enums\LocaleEnum;

class PapersRegisterApiRequest extends ApiRequestDecorator
{
	public static function rules(): array
	{
		return [
			'cniRecto' => ['nullable', 'image', 'mimes:jpeg,png,jpg', 'max:5120', 'required_with:cniVerso'],
			'cniVerso' => ['nullable', 'image', 'mimes:jpeg,png,jpg', 'max:5120', 'required_with:cniRecto'],
			'cniIssueDate' => ['nullable', 'date_format:Y-m-d', 'before_or_equal:today', 'required_with:cniRecto,cniVerso'],
			'cniExpirationDate' => ['nullable', 'date_format:Y-m-d', 'after:cniIssueDate', 'required_with:cniRecto,cniVerso'],
			'cniReference' => ['nullable', 'required_with:cniRecto,cniVerso'],

			'permisRecto' => ['nullable', 'image', 'mimes:jpeg,png,jpg', 'max:5120', 'required_with:permisVerso'],
			'permisVerso' => ['nullable', 'image', 'mimes:jpeg,png,jpg', 'max:5120', 'required_with:permisRecto'],
			'permisIssueDate' => ['nullable', 'date_format:Y-m-d', 'before_or_equal:today', 'required_with:permisRecto,permisVerso'],
			'permisExpirationDate' => ['nullable', 'date_format:Y-m-d', 'after:permisIssueDate', 'required_with:permisRecto,permisVerso'],
			'permisReference' => ['nullable', 'required_with:permisRecto,permisVerso']
		];
	}

	public static function messages(): array
	{
		$rule = __(':attribute est obligatoire lorsque :values :state.', [
			'state' => request()->getLocale() === LocaleEnum::FR->camelLowerName() ? 'est présent' : 'is present'
		]);

		return [
			'date_format' => __(':attribute est mal formatée', ['attribute' => ':attribute']),
			'before_or_equal' => __(':attribute doit être une date antérieure ou égale à :date.', [
				':attribute' => ':attribute',
			]),
			'cniRecto.required_with' => $rule,
			'cniVerso.required_with' => $rule,
			'permisRecto.required_with' => $rule,
			'permisVerso.required_with' => $rule,
			'required_with' => __(":attribute est obligatoire lorsque :values :state.", [
				'state' => request()->getLocale() === LocaleEnum::FR->camelLowerName() ? "sont présents" : "are present"
			]),
		];
	}

	public static function attributes(): array
	{
		return [
			'cniRecto' => __("La photo recto de votre pièce d'identité"),
			'cniVerso' => __("La photo verso de votre pièce d'identité"),
			'cniReference' => __("La référence de votre pièce d'identité"),
			'cniIssueDate' => __("La date d'émission de votre pièce d'identité"),
			'cniExpirationDate' => __("La date d'expiration de votre pièce d'identité"),

			'permisRecto' => __("La photo recto de votre permis de conduire"),
			'permisVerso' => __("La photo verso de votre permis de conduire"),
			'permisReference' => __("La référence de votre permis de conduire"),
			'permisIssueDate' => __("La date d'émission de votre permis de conduire"),
			'permisExpirationDate' => __("La date d'expiration de votre permis de conduire"),
		];
	}
}
