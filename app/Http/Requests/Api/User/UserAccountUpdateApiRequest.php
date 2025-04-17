<?php

namespace App\Http\Requests\Api\User;

use App\Enums\{GenderEnum};
use App\Models\{Church, Department, ImpactFamily, User};
use Illuminate\Validation\Rule;

class UserAccountUpdateApiRequest extends UserRegisterApiRequest
{
	public static function rules(): array
	{
		return [
			'lastName' => ['required'],
			'firstName' => ['required'],
			'email' => ['nullable', 'email', Rule::unique(User::class)->ignore(auth()->id())],
			'phone' => ['required', Rule::unique(User::class)->ignore(auth()->id())],

			'departmentId' => ['required_without:impactFamilyId', 'nullable', 'exists:' . Department::class . ',slug'],
			'impactFamilyId' => ['required_without:departmentId', 'nullable', 'exists:' . ImpactFamily::class . ',slug'],
			'churchId' => ['required', 'exists:' . Church::class . ',slug'],

			'profil' => ['nullable', 'image', 'mimes:jpeg,png,jpg', 'max:5120'],
		];
	}
}
