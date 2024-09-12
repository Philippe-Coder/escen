<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class DepartmentRequest extends FormRequest
{

	public function authorize(): bool
	{
		return true;
	}

	public function rules(): array
	{
		return [
			'name' => ['required'],
			'responsable' => ['required', 'exists:admins,id']
		];
	}

	public function attributes(): array
	{
		return [
			'name' => __('Le nom du département'),
			'responsable' => __('Le responsable du département')
		];
	}

	protected function passedValidation(): void
	{
		$this->merge(['admin_id' => $this->input('responsable')]);
	}
}
