<?php

namespace App\Http\Requests\Api;

use App\Decorators\ApiRequestDecorator;

class UserApiRequest extends ApiRequestDecorator
{
	public static function rules(): array
	{
		return [
			'lastName' => ['required'],
			'firstName' => ['required'],
			'phone' => ['required', 'unique:users'],
			'email' => ['nullable', 'email'],
			'password' => ['required'],
			// 'gender' => ['required', Rule::enum(GenderEnum::class)],
			'idCard' => ['required', 'image'],
			'departmentId' => ['required', 'exists:departments,id'],
			// 'deviceToken' => ['required']
		];
	}

	public static function messages(): array
	{
		return [
			'email.unique' => 'Cette adresse email est déjà prise'
		];
	}

	public static function attributes(): array
	{
		return [
			'last_name' => __('Votre nom'),
			'first_name' => __('Votre prénom'),
			'phone' => __('Votre numero de téléphone'),
			'email' => __('Votre adresse mail'),
			'password' => __('Votre mot de passe'),
			'gender' => __('Votre genre'),
			'id_card' => __("Votre photo d'identité"),
			'department_id' => __('Votre département'),
		];
	}
}
