<?php

namespace App\Http\Controllers\Api;

use App\Enums\{GenderEnum, TypeImageEnum, UserValidationStatutEnum};
use App\Http\Controllers\Controller;
use App\Http\Requests\Api\UserApiRequest;
use App\Http\Requests\Api\UserDeviceTokenUpdateRequest;
use App\Http\Requests\Api\UserPhoneCheckRequest;
use App\Http\Resources\UserResource;
use App\Models\{Department, User};
use App\Traits\File\FileManagementTrait;
use Illuminate\Http\{Request, Response};
use Illuminate\Support\Facades\{Hash};
use Throwable;

class UserApiController extends Controller
{

	use FileManagementTrait;

	private const FOLDER = 'users_id_cards';

	public function register(Request $request): Response|UserResource
	{
		setAppLocale();

		if (($validator = UserApiRequest::validate())->fails()) {
			return __422($validator->errors()->first());
		}

		try {
			$churchId = Department::query()->find($request->input('departmentId'))->getAttribute('church_id');

			/**
			 * @var User $user
			 */
			$user = User::query()->create([
				'locale' => getLocale(),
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
		setAppLocale();

		$validator = validator($request->all(), [
			'phone' => ['required'],
			'password' => ['required'],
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

	public function logout(Request $request): Response
	{
		/**
		 * @var User $user
		 */
		$user = $request->user();

		$user->tokens()->delete();
		return __200();
	}

	public function updateDeviceToken(Request $request): Response
	{
		if (UserDeviceTokenUpdateRequest::validate()->fails()) {
			return __422("Le token est obligatoire");
		}

		$request->user()->setAttribute('device_token', $request->input('deviceToken'));
		return __200();
	}

	public function checkPhoneNumber(): Response
	{
		setAppLocale();

		if (UserPhoneCheckRequest::validate()->fails()) {
			return __200();
		}
		return __422("Ce numéro de téléphone existe déjà");
	}
}
