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
			'responsable_id' => ['required', 'exists:admins,id']
		];
	}

	public function attributes(): array
	{
		return [
			'name' => __('Le nom du département'),
			'responsable_id' => __('Le responsable du département')
		];
	}

	protected function passedValidation()
	{
		$this->merge(['admin_id' => $this->input('responsable_id')]);
	}
}
