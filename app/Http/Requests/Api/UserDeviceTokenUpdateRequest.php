<?php

namespace App\Http\Requests\Api;

use App\Decorators\ApiRequestDecorator;

class UserDeviceTokenUpdateRequest extends ApiRequestDecorator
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