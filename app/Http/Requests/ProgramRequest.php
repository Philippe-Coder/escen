<?php

namespace App\Http\Requests;

use App\Enums\DayEnum;
use App\Enums\ProgramTypeEnum;
use Carbon\Carbon;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ProgramRequest extends FormRequest
{

	public function authorize(): bool
	{
		return true;
	}

	public function rules(): array
	{
		return [
			'name' => ['required', Rule::unique('program_types')->ignore($this->route()->parameter('program'))],
			'theme' => ['required'],
			'type' => ['required', Rule::enum(ProgramTypeEnum::class)],
			'day' => ['nullable', Rule::enum(DayEnum::class)],
			'start_hour' => ['nullable', 'date_format:H:i'],
			'end_hour' => ['nullable', 'date_format:H:i'],
			'room' => ['nullable'],
			'types' => ['nullable', 'array']
		];
	}

	public function attributes(): array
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

	protected function passedValidation(): void
	{
		$this->merge(['church_id' => $this->user()->church_id]);
	}
}
