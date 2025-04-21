<?php

namespace App\Http\Requests;

use App\Models\Church;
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
			'name' => ['required', Rule::unique('churches')->ignore($this->route()->parameter('church')?->name, 'name')],
			'responsable' => ['required', 'exists:admins,id'],
			'email' => ['required', 'email', 'unique:' . Church::class],
			'phone' => ['required', 'email', 'unique:' . Church::class]
		];
	}

	public function attributes(): array
	{
		return [
			'name' => __("Le nom de l'église"),
			'responsable' => __("Le responsable de l'église"),
			'email' => __("Le mail de l'église"),
			'phone' => __("Le numéro de téléphone de l'église")
		];
	}

	protected function passedValidation(): void
	{
		$this->merge(['admin_id' => $this->input('responsable')]);
	}
}
