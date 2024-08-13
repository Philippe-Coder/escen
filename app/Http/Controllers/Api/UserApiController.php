<?php

namespace App\Http\Controllers\Api;

use App\Enums\LocaleEnum;
use App\Http\Controllers\Controller;
use App\Models\User;
use App\Traits\File\FileManagementTrait;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Hash;
use Throwable;

class UserApiController extends Controller
{

	use FileManagementTrait;

	private const FOLDER = 'users_id_cards';

	public function register(Request $request): Response
	{

		App::setLocale($locale = $request->input('locale', 'fr'));
		$locale = LocaleEnum::tryFrom("Français");

		$attributes = [
			'last_name' => __('Votre nom'),
			'first_name' => __('Votre prénom'),
			'phone' => __('Votre numero de téléphone'),
			'email' => __('Votre adresse mail'),
			'password' => __('Votre mot de passe'),
			'gender' => __('Votre genre'),
			'id_card' => __("Votre photo d'identité"),
			'department_id' => __('Votre département')
		];

		$messages = [
			'email.unique' => 'Cette adresse email est déjà prise'
		];

		$validator = validator($request->all(), [
			'last_name' => ['required'],
			'first_name' => ['required'],
			'phone' => ['required'],
			'email' => ['nullable', 'email', 'unique:users'],
			'password' => ['required'],
			'gender' => ['required', 'in:M,F'],
			'id_card' => ['required', 'image'],
			'department_id' => ['required', 'exists:departments,id']
		], $messages, $attributes);


		if ($validator->fails()) {
			return __422($validator->errors()->first());
		}

		try {

			/**
			 * @var User $user
			 */
			$user = User::query()->create([
				'locale' => $locale,
				'firstname' => $request->input('first_name'),
				'lastname' => $request->input('last_name'),
				'phone' => $request->input('phone'),
				'email' => $request->input('email'),
				'password' => Hash::make($request->input('password')),
//				'' => $request->input('firs_name'),
			]);


			$user->images()->create(['']);

		} catch (Throwable $exception) {
			return __500($exception->getMessage());
		}

		return __200();
	}
}
