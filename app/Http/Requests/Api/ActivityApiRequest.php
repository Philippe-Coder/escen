<?php

namespace App\Http\Requests\Api;

use App\Decorators\ApiRequestDecorator;
use Illuminate\Foundation\Http\FormRequest;

class ActivityApiRequest extends ApiRequestDecorator
{

	public static function rules(): array
	{
		return [
			'name' => ['required'],
			'program' => ['required', 'exists:programs,id'],
			'content' => ['required'],
			'location' => ['required'],
//			'maps_location' => ['required'],
//			'images' => [$this->routeIs('activities.store') ? 'required' : 'nullable'],
			'start_datetime' => ['required', 'date'],
			'end_datetime' => ['required', 'date'],
			'room' => ['nullable'],
		];
	}

	public static function attributes(): array
	{
		return [
			'name' => __("Le nom de l'activité"),
			'program' => __("Le programme auquel est lié l'activité"),
			'content' => __("Le contenu de l'activité"),
			'location' => __("Le lieu de tenu de l'activité"),
			'maps_location' => __("Les coordonnées de l'activité"),
			'images' => __("Il faut au moins une image à l'activité"),
			'date' => __("La date de tenue de l'activité"),
			'end_datetime' => __("L'heure de fin de l'activité")
		];
	}
}
