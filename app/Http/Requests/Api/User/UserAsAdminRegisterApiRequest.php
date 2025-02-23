<?php

namespace App\Http\Requests\Api\User;

use App\Decorators\ApiRequestDecorator;

class UserAsAdminRegisterApiRequest extends ApiRequestDecorator
{

	public static function rules(): array
	{
		return [
			'email' => ['required', 'string', 'email'],
			'password' => ['required', 'string'],
			'deviceToken' => ['required']
		];
	}

	public static function attributes(): array
	{
		return [
			'email' => __("Votre adresse mail"),
			'password' => __("Votre mot de passe")
		];
	}
}
