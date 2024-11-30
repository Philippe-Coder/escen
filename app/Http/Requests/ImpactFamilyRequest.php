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
			'location' => ['nullable'],
			'leader' => ['nullable', 'exists:admins,id'],
			'host_name' => ['nullable', 'string', 'max:255'],
			'host_phone' => ['nullable', 'string', 'max:255'],
			'host_email' => ['nullable', 'email', 'max:255'],
			'coordonates' => ['required_with:location']
		];
	}

	public function attributes(): array
	{
		return [
			'name' => __("Le nom de la famille d'impact"),
			'location' => __("Le lieu de rencontre de la famille d'impact"),
			'leader' => __("Le responsable de la famille d'impact"),
			'host_name' => __("Le nom de l'hôte de la famille d'impact"),
			'host_phone' => __("Le numéro de téléphone de l'hôte de la famille d'impact"),
			'host_email' => __("L'adresse mail de l'hôte de la famille d'impact"),
			'coordonates' => __("Les coordonnées du lieu de rencontre de la famille d'impact")
		];
	}
}
