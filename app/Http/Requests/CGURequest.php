<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CGURequest extends FormRequest
{
	public function authorize(): bool
	{
		return true;
	}

	public function rules(): array
	{
		return [
			'cgu' => ["required", "string"]
		];
	}

	public function attributes(): array
	{
		return [
			"cgu" => __("Les CGU")
		];
	}
}
