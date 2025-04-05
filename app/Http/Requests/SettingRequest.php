<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class SettingRequest extends FormRequest
{

	public function authorize(): bool
	{
		return true;
	}

	public function rules(): array
	{
		return [
			'value' => ['nullable', 'string']
		];
	}

	public function attributes(): array
	{
		return [
			'value' => __("La valeur du paramètre")
		];
	}
}
