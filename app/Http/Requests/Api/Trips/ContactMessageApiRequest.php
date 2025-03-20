<?php

namespace App\Http\Requests\Api\Trips;

use App\Decorators\ApiRequestDecorator;
use App\Models\Church;
use App\Models\Department;
use App\Models\ImpactFamily;
use Illuminate\Http\Request;

class ContactMessageApiRequest extends ApiRequestDecorator
{
	public static function rules(): array
	{
		return [
			'name' => ['required', 'string', 'max:255'],
			'email' => ['nullable', 'email', 'max:255', 'required_without:phone'],
			'phone' => ['nullable', 'max:255', 'required_without:email'],
			'subject' => ['required', 'string', 'max:255'],
			'message' => ['required', 'string'],
			'department_id' => ['nullable', 'exists:' . Department::class . ',slug'],
			'impact_family_id' => ['nullable', 'exists:' . ImpactFamily::class . ',slug'],
			'church_id' => ['nullable', 'exists:' . Church::class . ',slug'],
		];
	}

	public static function attributes(): array
	{
		return [
			'name' => __('Votre nom'),
			'email' => __('Votre adresse e-mail'),
			'phone' => __('Votre numéro de téléphone'),
			'subject' => __('Le sujet'),
			'message' => __('Le message'),
			'department_id' => __("Le département choisi"),
			'impact_family_id' => __("La famille d'impact"),
			'church_id' => __("La famille d'impact"),
		];
	}

	public static function messages(): array
	{
		return [
			'email.required_without' => __('Vous devez fournir une adresse e-mail si le numéro de téléphone n’est pas renseigné.'),
			'phone.required_without' => __('Vous devez fournir un numéro de téléphone si l’adresse e-mail n’est pas renseignée.'),
		];
	}

	public static function passedValidation(Request $request): void
	{
		$request->merge([
			'department_id' => Department::query()->firstWhere("slug", $request->input("department_id"))?->id,
			'impact_family_id' => Department::query()->firstWhere("slug", $request->input("impact_family_id"))?->id,
			'church_id' => Department::query()->firstWhere("slug", $request->input("church_id"))?->id,
		]);
	}
}
