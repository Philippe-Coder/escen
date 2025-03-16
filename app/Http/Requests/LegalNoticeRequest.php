<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class LegalNoticeRequest extends FormRequest
{
	public function authorize(): bool
	{
		return true;
	}

	public function rules(): array
	{
		return [
			'legal_notices' => ["required", "string"]
		];
	}

	public function attributes(): array
	{
		return [
			"legal_notices" => __("Les mentions légales")
		];
	}
}
