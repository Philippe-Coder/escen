<?php

namespace App\Http\Requests;

use App\Models\ImpactFamily;
use Illuminate\Foundation\Http\FormRequest;

class AdminRequest extends FormRequest
{

	public function authorize(): bool
	{
		return true;
	}

	public function rules(): array
	{
		return [
			'lastname' => ['required'],
			'firstname' => ['required'],
			'email' => ['required', 'email', 'unique:users'],
			'phone' => ['nullable'],
			'department_id' => ['nullable', 'exists:departments,id'],
			'impact_family_id' => ['nullable', 'exists:' . ImpactFamily::class . ',id'],
			'titles' => ['required']
		];
	}

	public function attributes(): array
	{
		return [
			'last_name' => __('Le prénom du star'),
			'first_name' => __('Le prénom du star'),
			'phone' => __('Le numéro de téléphone du star'),
			'email' => __("L'adresse mail du star"),
			'password' => __('Le mot de passe du star'),
			'department_id' => __('Le département du star'),
			'impact_family_id' => __("La Famille d'Impact du star"),
			'titles' => __("Les titres de l'utilisateur")
		];
	}
}
