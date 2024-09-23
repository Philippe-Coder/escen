<?php

namespace App\Http\Requests\Api\Trips;

use App\Decorators\ApiRequestDecorator;
use App\Models\{Box};
use Illuminate\Http\Request;

class MessageApiRequest extends ApiRequestDecorator
{
	public static function rules(): array
	{
		return [
			'content' => ['required', 'string', 'max:255'],
			'boxId' => ['required', 'exists:' . Box::class . ',uuid'],
			'identifier' => ['required', 'string', 'max:20'],
		];
	}

	public static function attributes(): array
	{
		return [
			'content' => __("Le contenu du message"),
			'boxId' => __("La discussion"),
		];
	}

	public static function passedValidation(Request $request): void
	{
		$request->merge([
			'box' => Box::query()->find($request->input('boxId'))
		]);
	}
}
