<?php

namespace App\Http\Requests;

use Illuminate\Validation\Rule;
use App\Enums\{GenderEnum, LogActionTypeEnum, TypeRoleEnum};
use App\Models\{Church, ImpactFamily, Log};
use Illuminate\Foundation\Http\FormRequest;

class AdminRequest extends FormRequest
{

	public function authorize(): bool
	{
		if (!$can = $this->user()->role->isAbove(TypeRoleEnum::SUPER_ADMIN)) {
			if ($star = $this->route('star')) {
				Log::create(
					LogActionTypeEnum::UNAUTHORIZED_ACTION,
					'Tentative non-autorisée de modification du STAR',
					$star->getFullName()
				);
			} else {
				Log::create(
					LogActionTypeEnum::UNAUTHORIZED_ACTION,
					"Tentative non-autorisée d'enregistrement d'un STAR"
				);
			}
		}

		return $can;
	}

	public function rules(): array
	{
		return [
			'lastname' => ['required'],
			'firstname' => ['required'],
			'email' => ['required', 'email', 'unique:users'],
			'phone' => ['nullable'],
			'department_id' => ['nullable', 'exists:departments,id'],
			'church_id' => ['nullable', 'exists:' . Church::class . ',id'],
			'impact_family_id' => ['nullable', 'exists:' . ImpactFamily::class . ',id'],
			'titles' => ['required'],
			'gender' => ['required', Rule::enum(GenderEnum::class)],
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
			'titles' => __("Les titres de l'utilisateur"),
			'gender' => __('Le gender du STAR'),
		];
	}

	protected function passedValidation()
	{
	}
}
