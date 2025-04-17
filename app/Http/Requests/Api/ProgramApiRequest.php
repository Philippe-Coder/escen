<?php

namespace App\Http\Requests\Api;

use App\Decorators\ApiRequestDecorator;
use App\Enums\DayEnum;
use App\Enums\ProgramTypeEnum;
use Illuminate\Validation\Rule;

class ProgramApiRequest extends ApiRequestDecorator
{

	public static function rules(): array
	{
		return [
			'name' => ['required'],
			'theme' => ['required'],
			'type' => ['required', Rule::enum(ProgramTypeEnum::class)],
			'day' => ['nullable', Rule::enum(DayEnum::class)],
			'start_hour' => ['nullable', 'date_format:H:i'],
			'end_hour' => ['nullable', 'date_format:H:i'],
			'room' => ['nullable'],
			'types' => ['nullable', 'array']
		];
	}

	public static function attributes(): array
	{
		return [
			'name' => __("Le nom du type du programme"),
			'theme' => __("Le thème du programme"),
			'type' => __("Le type du programme"),
			'day' => __("Le jour habituel de tenu du programme"),
			'start_hour' => __("L'heure de début du programme"),
      'end_hour' => __("L'heure de fin du programme"),
      'room' => __("La salle de réunion du programme"),
		];
	}
}
