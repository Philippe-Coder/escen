<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\NewPasswordRequest;
use App\Models\User;
use App\Notifications\Validations\Users\PasswordResetNotification;
use Illuminate\Http\{RedirectResponse, Request, Response};
use Illuminate\Support\Facades\{Hash, Password};
use Illuminate\Support\Str;
use Illuminate\View\View;

class NewPasswordController extends Controller
{

	public function create(Request $request): View
	{
		return view('auth.reset-password', ['request' => $request]);
	}

	public function store(NewPasswordRequest $request): RedirectResponse|Response
	{

		Password::setDefaultDriver($driver = $request->whenFilled('source', fn() => 'api', fn() => 'users'));

		$status = Password::reset(
			$request->only('email', 'password', 'password_confirmation', 'token'),
			function ($user) use ($request) {
				$rememberToken = ['remember_token' => Str::random(60)];

				if (($request->filled('source'))) {
					$rememberToken = [];
				}

				$user->forceFill([
					'password' => Hash::make($request->input('password')),
					...$rememberToken,
				])->save();
			}
		);

		if ($driver === 'api') {
			if ($status == Password::PASSWORD_RESET) {
				/**
				 * @var User $user
				 */
				$user = Password::getUser($request->only('email'));
				$user->tokens()->delete();
				$user->notify(new PasswordResetNotification($user->locale));
			}
			//TODO rediriger sur le lien de l'application mobile
		}

		return $status == Password::PASSWORD_RESET
			? redirect()->route('login')->with('status', __($status))
			: back()->withInput($request->only('email'))
				->withErrors(['email' => __($status)]);
	}
}
