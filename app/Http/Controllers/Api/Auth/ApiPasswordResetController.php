<?php

namespace App\Http\Controllers\Api\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Password;
use Illuminate\Http\{Request, Response};

class ApiPasswordResetController extends Controller
{
	public function __invoke(Request $request): Response
	{
		$validator = validator($request->only('email'), [
			'email' => ['required', 'email']
		], [
			'email.required' => __("Votre adresse email est obligatoire"),
			'email.email' => __("Votre adresse email doit être valide"),
		]);

		if ($validator->fails()) {
			return __422($validator->errors()->first());
		}

		Password::setDefaultDriver('api');

		if (($status = Password::sendResetLink($request->only('email'))) !== Password::RESET_LINK_SENT) {
			return __404(__($status));
		}

		return __200(__($status), data: ["message" => __($status)]);
	}
}
