<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class SearchInDateIntervalRequest extends FormRequest
{
	public function authorize(): bool
	{
		return true;
	}

	public function rules(): array
	{
		return [
			'start' => ['nullable', 'date'],
			'end' => ['nullable', 'date'],
			'direction' => ['required']
		];
	}

	public function attributes(): array
	{
		return [
			'start' => __('La date de début'),
			'end' => __('La date de fin'),
			'direction' => __('La direction de classement')
		];
	}
}
