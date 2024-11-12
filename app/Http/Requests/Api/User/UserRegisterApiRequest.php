<?php

namespace App\Http\Requests\Api\User;

use App\Decorators\ApiRequestDecorator;
use App\Enums\{GenderEnum};
use App\Models\{Church, Department, ImpactFamily};
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class UserRegisterApiRequest extends ApiRequestDecorator
{
	public static function rules(): array
	{
		return [
			'lastName' => ['required'],
			'firstName' => ['required'],
			'phone' => [
				'required',
//				Rule::unique('users')->ignore('')
			],
			'email' => ['nullable', 'email', 'unique:users'],
			'password' => ['required'],
			'gender' => ['required', Rule::enum(GenderEnum::class)],

			'cniRecto' => ['required', 'image', 'mimes:jpeg,png,jpg', 'max:5120'],
			'cniVerso' => ['required', 'image', 'mimes:jpeg,png,jpg', 'max:5120'],
			'cniIssueDate' => ['required', 'date_format:Y-m-d', 'before_or_equal:today'],
			'cniExpirationDate' => ['required', 'date_format:Y-m-d', 'after:cniIssueDate'],
			'cniReference' => ['required'],

			'permisRecto' => ['nullable', 'image', 'mimes:jpeg,png,jpg', 'max:5120'],
			'permisVerso' => ['nullable', 'image', 'mimes:jpeg,png,jpg', 'max:5120'],
			'permisIssueDate' => ['nullable', 'date_format:Y-m-d', 'before_or_equal:today'],
			'permisExpirationDate' => ['nullable', 'date_format:Y-m-d', 'after:permisIssueDate'],
			'permisReference' => ['nullable'],

			'departmentId' => ['required_without:impactFamilyId', 'nullable', 'exists:' . Department::class . ',slug'],
			'impactFamilyId' => ['required_without:departmentId', 'nullable', 'exists:' . ImpactFamily::class . ',slug'],
			'churchId' => ['required', 'exists:' . Church::class . ',slug'],

			'profil' => ['nullable', 'image', 'mimes:jpeg,png,jpg', 'max:5120'],
		];
	}

	public static function messages(): array
	{
		return [
			'email.unique' => 'Cette adresse email est déjà prise',
			'required_if' => __("vous devez choisir soit un département, soit une Famille d'Impact"),
			'date_format' => __(':attribute est mal formatée', ['attribute' => ':attribute']),
			'before_or_equal' => __(':attribute doit être une date antérieure ou égale à :date.', [
				':attribute' => ':attribute',
//				':today' => __("Aujourd'hui"),
			]),
			'required_without' => __("Vous devez choisir soit une Famille d'Impact ou un département")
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

			'cniRecto' => __("La photo recto de votre pièce d'identité"),
			'cniVerso' => __("La photo verso de votre pièce d'identité"),
			'cniReference' => __("La référence de votre pièce d'identité"),
			'cniIssueDate' => __("La date d'émission de votre pièce d'identité"),
			'cniExpirationDate' => __("La date d'expiration de votre pièce d'identité"),

			'permisRecto' => __("La photo recto de votre permis de conduire"),
			'permisVerso' => __("La photo verso de votre permis de conduire"),
			'permisReference' => __("La référence de votre permis de conduire"),
			'permisIssueDate' => __("La date d'émission de votre permis de conduire"),
			'permisExpirationDate' => __("La date d'expiration de votre permis de conduire"),

			'departmentId' => __('Votre département'),
			'impactFamilyId' => __("Votre Famille d'impact"),
			'profil' => __("Votre photo de profil"),
			"churchId" => __("Le campus de provenance")
		];
	}

	public static function passedValidation(Request $request): void
	{
		$request->merge(['department' => Department::query()->firstWhere("slug", $request->input('departmentId'))]);
		$request->merge(['impactFamily' => ImpactFamily::query()->firstWhere("slug", $request->input('impactFamilyId'))]);
		$request->merge(['church' => Church::query()->firstWhere('slug', $request->input('churchId'))]);
	}

	public static function beforeValidation(Request $request): void
	{
		$request->merge(['departmentId' => $request->input('departmentId') !== "" ? $request->input('departmentId') : null]);
		$request->merge(['impactFamilyId' => $request->input('departmentId') !== "" ? $request->input('impactFamilyId') : null]);
	}
}
