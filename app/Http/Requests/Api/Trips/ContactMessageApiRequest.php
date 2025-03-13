<?php

namespace App\Http\Requests\Api\Trips;

use App\Decorators\ApiRequestDecorator;

class ContactMessageApiRequest extends ApiRequestDecorator
{
	public static function rules(): array
	{
		return [
			'name' => ['required', 'string', 'max:255'],
			'email' => ['nullable', 'email', 'max:255', 'required_without:phone'],
			'phone' => ['nullable', 'max:255', 'required_without:email'],
			'subject' => ['required', 'string', 'max:255'],
			'message' => ['required', 'string'],
		];
	}

	public static function attributes(): array
	{
		return [
			'name' => __('Votre nom'),
			'email' => __('Votre adresse e-mail'),
			'phone' => __('Votre numéro de téléphone'),
			'subject' => __('Le sujet'),
			'message' => __('Le message'),
		];
	}

	public static function messages(): array
	{
		return [
			'email.required_without' => __('Vous devez fournir une adresse e-mail si le numéro de téléphone n’est pas renseigné.'),
			'phone.required_without' => __('Vous devez fournir un numéro de téléphone si l’adresse e-mail n’est pas renseignée.'),
		];
	}
}
