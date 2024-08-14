<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ChurchRequest extends FormRequest
{

	public function authorize(): bool
	{
		return true;
	}

	public function rules(): array
	{
		return [
			'name' => ['required', Rule::unique('churches')->ignore(($church = $this->route()->parameter('church'))?->name, 'name')],
			'responsable' => ['required', 'exists:admins,id']
		];
	}

	public function attributes(): array
	{
		return [
			'name' => "Le nom de l'église",
			'responsable' => "Le responsable de l'église"
		];
	}

	protected function passedValidation()
	{
		$this->merge(['admin_id' => $this->input('responsable')]);
	}
}
