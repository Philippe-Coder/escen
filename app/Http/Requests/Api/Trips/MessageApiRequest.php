<?php

namespace App\Http\Requests\Api\Trips;

use App\Decorators\ApiRequestDecorator;
use App\Models\Box;
use App\Models\BoxUser;
use Illuminate\Http\Request;

class MessageApiRequest extends ApiRequestDecorator
{
	public static function rules(): array
	{
		return [
			'content' => ['required'],
			'userBoxId' => ['required', 'exists:' . BoxUser::class . ',uuid']
		];
	}

	public static function attributes(): array
	{
		return [
			'content' => __("Le contenu du message"),
			'userBoxId' => __("La discussion"),
		];
	}

	public static function passedValidation(Request $request): void
	{
		$request->merge([
			'box' => Box::query()->whereRelation('boxUsers', 'uuid', $request->input('userBoxId'))->first()
		]);
	}
}
