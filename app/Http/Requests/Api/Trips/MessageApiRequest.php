<?php

namespace App\Http\Requests\Api\Trips;

use App\Decorators\ApiRequestDecorator;
use App\Models\Trajet;
use Illuminate\Http\Request;

class MessageApiRequest extends ApiRequestDecorator
{
	public static function rules(): array
	{
		return [
			'content' => ['required'],
			'trajetId' => ['required', 'exists:' . Trajet::class . ',slug']
		];
	}

	public static function attributes(): array
	{
		return [
			'content' => __("Le contenu du message"),
			'trajetId' => __("Le trajet"),
		];
	}
}
