<?php

namespace App\Http\Requests;

use App\Enums\LogActionTypeEnum;
use App\Enums\TypeRoleEnum;
use App\Models\Log;
use Illuminate\Foundation\Http\FormRequest;

class ImpactFamilyRequest extends FormRequest
{

	public function authorize(): bool
	{
		if (!$can = $this->user()->role->isAbove(TypeRoleEnum::ADMIN)) {
			Log::create(LogActionTypeEnum::UNAUTHORIZED_ACTION, "Tentative non-autorisée de mise à jour d'une famille d'impact");
		}
		return $can;
	}

	public function rules(): array
	{
//		dd($this->all());
		return [
			'name' => 'required',
			'code' => ['required'],
			'location' => ['nullable'],
			'leader' => ['nullable', 'exists:admins,id'],
			'host_name' => ['nullable', 'string', 'max:255'],
			'host_phone' => ['nullable', 'string', 'max:255'],
			'host_email' => ['nullable', 'email', 'max:255'],
			'coordinates' => ['required_with:location'],
			'co_pilots' => ['nullable', 'array']
		];
	}

	public function attributes(): array
	{
		return [
			'name' => __("Le nom de la famille d'impact"),
			'code' => __("Le code de la famille d'impact"),
			'location' => __("Le lieu de rencontre de la famille d'impact"),
			'leader' => __("Le responsable de la famille d'impact"),
			'host_name' => __("Le nom de l'hôte de la famille d'impact"),
			'host_phone' => __("Le numéro de téléphone de l'hôte de la famille d'impact"),
			'host_email' => __("L'adresse mail de l'hôte de la famille d'impact"),
			'coordinates' => __("Les coordonnées du lieu de rencontre de la famille d'impact")
		];
	}
}
