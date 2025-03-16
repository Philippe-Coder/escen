<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ContactMessageAnswerRequest extends FormRequest
{

	public function authorize(): bool
	{
		return true;
	}

	public function rules(): array
	{
		return [
			'subject' => ['required', 'string', 'max:255'],
			'answer' => ['required', 'string', 'max:1024'],
		];
	}

	public function attributes(): array
	{
		return [
			'subject' => __("L'objet de la réponse"),
			'answer' => __("Le contenu de la réponse"),
		];
	}
}
