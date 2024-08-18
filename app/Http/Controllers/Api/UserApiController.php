<?php

namespace App\Http\Controllers\Api;

use App\Enums\{GenderEnum, LocaleEnum, TypeImageEnum, UserValidationStatutEnum};
use App\Http\Controllers\Controller;
use App\Http\Resources\UserResource;
use App\Models\{Department, User};
use App\Traits\File\FileManagementTrait;
use Illuminate\Http\{Request, Response};
use Illuminate\Support\Facades\{App, Hash};
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Throwable;

class UserApiController extends Controller
{

	use FileManagementTrait;

	private const FOLDER = 'users_id_cards';

	public function register(Request $request): Response|UserResource
	{
		$locale = $request->enum('locale', LocaleEnum::class) ?? LocaleEnum::FR;

		App::setLocale(Str::lower($locale->name)); // fr/en

		$locale = LocaleEnum::tryFrom("Français");

		$attributes = [
			'last_name' => __('Votre nom'),
			'first_name' => __('Votre prénom'),
			'phone' => __('Votre numero de téléphone'),
			'email' => __('Votre adresse mail'),
			'password' => __('Votre mot de passe'),
			'gender' => __('Votre genre'),
			'id_card' => __("Votre photo d'identité"),
			'department_id' => __('Votre département'),
		];

		$messages = [
			'email.unique' => 'Cette adresse email est déjà prise'
		];

		$validator = validator($request->all(), [
			'lastName' => ['required'],
			'firstName' => ['required'],
			'phone' => ['required'],
			'email' => ['nullable', 'email', 'unique:users'],
			'password' => ['required'],
			// 'gender' => ['required', Rule::enum(GenderEnum::class)],
			'idCard' => ['required', 'image'],
			'departmentId' => ['required', 'exists:departments,id'],
			// 'deviceToken' => ['required']
		], $messages, $attributes);


		if ($validator->fails()) {
			return __422($validator->errors()->first());
		}

		try {

			$churchId = Department::query()->find($request->input('departmentId'))->getAttribute('church_id');

			/**
			 * @var User $user
			 */
			$user = User::query()->create([
				'locale' => $locale,
				'firstname' => $request->input('firstName'),
				'lastname' => $request->input('lastName'),
				'phone' => $request->input('phone'),
				'email' => $request->input('email'),
				'password' => Hash::make($request->input('password')),
				'department_id' => $request->input('departmentId'),
				'church_id' => $churchId,
				'device_token' => $request->input('deviceToken'),
				'status' => UserValidationStatutEnum::PENDING,
				'gender' => GenderEnum::MALE,
				//				'gender' => $request->enum('gender', GenderEnum::class),
				'can_update_profile' => false,
			]);

			$user->images()->create([
				'image_path' => $this->storeFile($request, 'idCard', static::FOLDER),
				'type' => TypeImageEnum::CNI
			]);

			$user->setAttribute('token', $user->createToken('auth-token')->plainTextToken);
		} catch (Throwable $exception) {
			return __500($exception->getMessage());
		}

		return new UserResource($user->load('department', 'church'));
	}

	public function login(Request $request): Response|UserResource
	{
		$locale = $request->enum('locale', LocaleEnum::class) ?? LocaleEnum::FR;

		App::setLocale(Str::lower($locale->name)); // fr/en

		$validator = validator($request->all(), [
			'phone' => ['required'],
			'password' => ['required'],
			// 'deviceToken' => ['required']
		]);

		if ($validator->fails()) {
			return __422(trans('auth.failed'));
		}

		try {
			/**
			 * @var User $user
			 */
			$user = User::query()->firstWhere('phone', $request->input('phone'));
			if (!$user or !Hash::check($request->input('password'), $user->getAttribute('password'))) {
				return __422(trans('auth.failed'));
			}

			$user->update(['device_token' => $request->input('deviceToken')]);
			$user->setAttribute('token', $user->createToken('auth-token')->plainTextToken);
		} catch (Throwable $exception) {
			return __500($exception->getMessage());
		}

		return new UserResource($user->load('department', 'church'));
	}
}
