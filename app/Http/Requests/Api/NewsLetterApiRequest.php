<?php

namespace App\Http\Requests\Api;

use App\Decorators\ApiRequestDecorator;
use App\Models\NewsLetterSubscription;

class NewsLetterApiRequest extends ApiRequestDecorator
{

	/**
	 * @inheritDoc
	 */
	public static function rules(): array
	{
		return [
			'email' => ['required', 'email', 'unique:' . NewsLetterSubscription::class]
		];
	}

	/**
	 * @inheritDoc
	 */
	public static function attributes(): array
	{
		return [
			'email' => __("Votre adresse mail")
		];
	}
}
