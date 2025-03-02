<?php

namespace App\Http\Requests\Api\User;

use App\Decorators\ApiRequestDecorator;

class PapersRegisterApiRequest extends ApiRequestDecorator
{
	public static function rules(): array
	{
		return [
			'cniRecto' => ['nullable', 'image', 'mimes:jpeg,png,jpg', 'max:5120'],
			'cniVerso' => ['nullable', 'image', 'mimes:jpeg,png,jpg', 'max:5120'],
			'cniIssueDate' => ['nullable', 'date_format:Y-m-d', 'before_or_equal:today'],
			'cniExpirationDate' => ['nullable', 'date_format:Y-m-d', 'after:cniIssueDate'],
			'cniReference' => ['nullable'],

			'permisRecto' => ['nullable', 'image', 'mimes:jpeg,png,jpg', 'max:5120'],
			'permisVerso' => ['nullable', 'image', 'mimes:jpeg,png,jpg', 'max:5120'],
			'permisIssueDate' => ['nullable', 'date_format:Y-m-d', 'before_or_equal:today'],
			'permisExpirationDate' => ['nullable', 'date_format:Y-m-d', 'after:permisIssueDate'],
			'permisReference' => ['nullable'],
		];
	}

	public static function messages(): array
	{
		return [
			'date_format' => __(':attribute est mal formatée', ['attribute' => ':attribute']),
			'before_or_equal' => __(':attribute doit être une date antérieure ou égale à :date.', [
				':attribute' => ':attribute',
			])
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
