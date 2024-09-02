<?php

namespace App\Http\Requests\Api\User;

use App\Decorators\ApiRequestDecorator;
use App\Enums\GenderEnum;
use App\Models\{Department, ImpactFamily};
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class UserRegisterApiRequest extends ApiRequestDecorator
{
	public static function rules(): array
	{
		return [
			'lastName' => ['required'],
			'firstName' => ['required'],
			'phone' => ['required', 'unique:users'],
			'email' => ['nullable', 'email'],
			'password' => ['required'],
			'gender' => ['required', Rule::enum(GenderEnum::class)],
			'idCard' => ['required', 'image'],
			'departmentId' => ['nullable', 'required_if:impactFamilyId,null', 'exists:' . Department::class . ',slug'],
			'impactFamilyId' => ['nullable', 'required_if:departmentId,null', 'exists:' . ImpactFamily::class . ',slug']
		];
	}

	public static function messages(): array
	{
		return [
			'email.unique' => 'Cette adresse email est déjà prise',
			'required_if' => __("vous devez choisir soit un département, soit une Famille d'Impact")
		];
	}

	public static function attributes(): array
	{
		return [
			'lastname' => __('Votre nom'),
			'firstname' => __('Votre prénom'),
			'phone' => __('Votre numéro de téléphone'),
			'email' => __('Votre adresse email'),
			'password' => __('Votre mot de passe'),
			'gender' => __('Votre genre'),
			'idCard' => __("Votre photo d'identité"),
			'departmentId' => __('Votre département'),
			'impactFamilyId' => __("Votre Famille d'impact"),
		];
	}

	public static function passedValidation(Request $request): void
	{
		$request->merge(['department' => Department::query()->firstWhere("slug", $request->input('departmentId'))]);
		$request->merge(['impactFamily' => ImpactFamily::query()->firstWhere("slug", $request->input('impactFamilyId'))]);
	}
}
