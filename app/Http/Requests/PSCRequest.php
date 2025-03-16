<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class PSCRequest extends FormRequest
{
	public function authorize(): bool
	{
		return true;
	}

	public function rules(): array
	{
		return [
			'psc' => ["required", "string"]
		];
	}

	public function attributes(): array
	{
		return [
			"psc" => __("La PSC")
		];
	}
}
