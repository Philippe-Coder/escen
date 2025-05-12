<?php

namespace App\Http\Requests\Api\User;

use App\Decorators\ApiRequestDecorator;
use App\Enums\LocaleEnum;

class UserAsAdminRegisterApiRequest extends ApiRequestDecorator
{

	public static function rules(): array
	{
		return [
			'email' => ['required', 'string', 'email'],
			'password' => ['required', 'string'],
			'deviceToken' => ['required'],
			'publicKey' => ['required', 'string'],
			'privateEncryptedKey' => ['required', 'string'],
			'slug' => ['required', 'string'],
		];
	}

	public static function attributes(): array
	{
		return [
			'email' => __("Votre adresse mail"),
			'password' => __("Votre mot de passe")
		];
	}

	public static function messages(): array
	{
		$missingAccountData = getSentence("missing-account-data", LocaleEnum::tryFromAppLocale(app()->getLocale()));
		
		return [
			'privateEncryptedKey' => $missingAccountData,
			'publicKey' => $missingAccountData,
			'slug' => $missingAccountData,
		];
	}
}
