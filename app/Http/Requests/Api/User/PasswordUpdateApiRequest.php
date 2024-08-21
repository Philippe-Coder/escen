<?php

namespace App\Http\Requests\Api\User;

use App\Decorators\ApiRequestDecorator;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;
use Illuminate\Validation\Validator;

class PasswordUpdateApiRequest extends ApiRequestDecorator
{

	/**
	 * @inheritDoc
	 */
	public static function rules(): array
	{
		return [
			'oldPassword' => ['required'],
			'newPassword' => ['required', 'confirmed']
		];
	}

	/**
	 * @inheritDoc
	 */
	public static function attributes(): array
	{
		return [
			'oldPassword' => __("Votre ancien mot de passe"),
			'newPassword' => __("Votre nouveau mot de passe")
		];
	}

	public static function validate(?Request $request = null): Validator
	{
		$validator = parent::validate($request);

		if (!Hash::check(request()->input('oldPassword'), request()->user()->password)) {
			abort(422, __("Votre ancien mot de passe n'est pas correcte"));
		}

		return $validator;
	}
}