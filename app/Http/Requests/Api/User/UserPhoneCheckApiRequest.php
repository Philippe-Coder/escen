<?php

namespace App\Http\Requests\Api\User;

use App\Decorators\ApiRequestDecorator;
use App\Models\User;

class UserPhoneCheckApiRequest extends ApiRequestDecorator
{

	/**
	 * @inheritDoc
	 */
	public static function rules(): array
	{
		return [
			'phone' => ['exists:' . User::class]
		];
	}

	/**
	 * @inheritDoc
	 */
	public static function attributes(): array
	{
		return [];
	}
}