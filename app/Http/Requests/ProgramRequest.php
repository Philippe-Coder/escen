<?php

namespace App\Http\Requests;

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
			'name' => ['required', Rule::unique('program_types')->ignore($this->route()->parameter('programType'))],
			'theme' => ['required'],
			'type' => ['required']
		];
	}

	public function attributes(): array
	{
		return [
			'name' => 'Le nom du type de problème'
		];
	}
}
