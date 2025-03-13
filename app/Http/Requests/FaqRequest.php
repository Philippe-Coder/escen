<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class FaqRequest extends FormRequest
{
	public function authorize(): bool
	{
		return true;
	}

	public function rules(): array
	{
		return [
			'question' => ['required', 'string', 'max:255'],
			'answer' => ['required', 'string'],
			'is_active' => ['boolean'],
			'category' => ['required'],
			'order' => ['nullable', 'integer'],
		];
	}

	public function attributes(): array
	{
		return [
			'question' => __("La question"),
			'answer' => __("La réponse"),
			'is_active' => __("Le statut"),
			'category' => __("La catégorie"),
			'order' => __("L'ordre"),
		];
	}
}
