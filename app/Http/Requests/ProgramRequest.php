<?php

namespace App\Http\Requests;

use App\Enums\ProgramTypeEnum;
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
			'church' => ['required', 'exists:churches,id']
		];
	}

	public function attributes(): array
	{
		return [
			'name' => 'Le nom du type du programme',
			'theme' => 'Le thème du programme',
			'type' => 'Le type du programme',
		];
	}

	protected function passedValidation()
	{
		$this->merge(['program_type_id' => $this->input('type')]);
		$this->merge(['church_id' => $this->input('church')]);
	}
}
