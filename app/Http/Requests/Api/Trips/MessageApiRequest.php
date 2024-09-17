<?php

namespace App\Http\Requests\Api\Trips;

use App\Decorators\ApiRequestDecorator;
use App\Models\{Box, BoxUser};
use Illuminate\Http\Request;

class MessageApiRequest extends ApiRequestDecorator
{
	public static function rules(): array
	{
		return [
			'content' => ['required', 'string', 'max:255'],
			'boxUserId' => ['required', 'exists:' . BoxUser::class . ',uuid']
		];
	}

	public static function attributes(): array
	{
		return [
			'content' => __("Le contenu du message"),
			'boxUserId' => __("La discussion"),
		];
	}

	public static function passedValidation(Request $request): void
	{
		$request->merge([
			'box' => Box::query()->whereRelation('boxUsers', 'uuid', $request->input('boxUserId'))->first()
		]);
	}
}
