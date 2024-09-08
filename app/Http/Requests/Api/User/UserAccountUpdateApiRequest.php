<?php

namespace App\Http\Requests\Api\User;

use App\Enums\{GenderEnum};
use App\Models\{Church, Department, ImpactFamily};
use Illuminate\Validation\Rule;

class UserAccountUpdateApiRequest extends UserRegisterApiRequest
{
	public static function rules(): array
	{
		return [
			'lastName' => ['required'],
			'firstName' => ['required'],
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
}
