<?php

namespace App\Http\Requests\Api\User;

use App\Decorators\ApiRequestDecorator;

class UserDeviceTokenUpdateApiRequest extends ApiRequestDecorator
{

	/**
	 * @inheritDoc
	 */
	public static function rules(): array
	{
		return [
			'deviceToken' => ['required']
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
