<?php

namespace App\Http\Requests;

use App\Enums\ActivityScopesEnum;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ActivityRequest extends FormRequest
{

	public function authorize(): bool
	{
		return true;
	}

	public function rules(): array
	{
		return [
			'name' => ['required'],
			'program' => ['required', 'exists:programs,id'],
			'content' => ['required'],
			'location' => ['required'],
//			'maps_location' => ['required'],
//			'images' => [$this->routeIs('activities.store') ? 'required' : 'nullable'],
			'date' => ['required'],
//			'scope_type' => ['required', Rule::enum(ActivityScopesEnum::class)],
//			'scope_id' => ['nullable'],
		];
	}

	public function attributes(): array
	{
		return [
			'name' => __("Le nom de l'activité"),
			'program' => __("Le programme auquel est lié l'activité"),
			'content' => __("Le contenu de l'activité"),
			'location' => __("Le lieu de tenu de l'activité"),
			'maps_location' => __("Les coordonnées de l'activité"),
			'images' => __("Il faut au moins une image à l'activité"),
			'date' => __("La date de tenue de l'activité")
		];
	}

	protected function passedValidation(): void
	{
		$this->merge(['program_id' => $this->input('program')]);
	}
}
