<?php

namespace App\Http\Requests\Api\User;

use App\Decorators\ApiRequestDecorator;
use App\Enums\GenderEnum;
use App\Models\Department;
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
			'departmentId' => ['required', 'exists:departments,slug'],
			// 'deviceToken' => ['required']
		];
	}

	public static function messages(): array
	{
		return [
			'email.unique' => 'Cette adresse email est déjà prise'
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
		];
	}

	public static function passedValidation(Request $request): void
	{
		$request->merge(['department' => Department::query()->firstWhere("slug", $request->input('departmentId'))]);
	}
}
