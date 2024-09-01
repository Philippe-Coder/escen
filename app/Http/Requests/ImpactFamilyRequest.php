<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ImpactFamilyRequest extends FormRequest
{

	public function authorize(): bool
	{
		return true;
	}

	public function rules(): array
	{
		return [
			'name' => 'required',
			'location' => ['required'],
			'leader' => ['nullable', 'exists:admins,id'],
		];
	}

	public function attributes(): array
	{
		return [
			'name' => __("Le nom de la famille d'impact"),
			'location' => __("La lieu de rencontre de la famille d'impact"),
			'leader' => __("Le responsable de la famille d'impact"),
		];
	}
}
