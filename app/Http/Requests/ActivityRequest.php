<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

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
			'maps_location' => ['required', 'url'],
			'images' => ['required']
		];
	}

	public function attributes(): array
	{
		return [
			'name' => "Le nom de l'activité",
			'program' => "Le programme auquel est lié l'activité",
			'content' => "Le contenu de l'activité",
			'location' => "Le lieu de tenu de l'activité",
			'maps_location' => "La géo-localisation de l'activité",
			'images' => "Il faut au moins une image à l'activité"
		];
	}

	protected function passedValidation()
	{
		$this->merge(['program_id' => $this->input('program')]);
	}
}
