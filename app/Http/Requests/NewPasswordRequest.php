<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\Password;

class NewPasswordRequest extends FormRequest
{

	public function authorize(): bool
	{
		return !auth()->check();
	}

	public function rules(): array
	{
		return [
			'token' => ['required'],
			'email' => ['required', 'email'],
			'password' => ['required', 'confirmed', Password::defaults()],
		];
	}

	public function attributes(): array
	{
		return [
			'token' => __('Le jeton de réinitialisation de votre mot de passe'),
			'email' => __('Votre email'),
			'password' => __('Votre mot de passe'),
		];
	}
}
