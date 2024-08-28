<?php

namespace App\Http\Controllers\Api;

use App\Http\Resources\ImageResource;
use App\Enums\{GenderEnum, TypeImageEnum, UserValidationStatutEnum};
use App\Http\Controllers\Controller;
use App\Http\Requests\Api\User\{PasswordUpdateApiRequest,
	UserDeviceTokenUpdateApiRequest,
	UserPhoneCheckApiRequest,
	UserRegisterApiRequest
};
use App\Http\Resources\UserResource;
use App\Models\{User};
use App\Notifications\FcmNotification;
use App\Traits\File\FileManagementTrait;
use Illuminate\Http\{Request, Response};
use Illuminate\Support\Facades\{Hash};
use Illuminate\Support\Str;
use OpenApi\Annotations as OA;
use Throwable;

class UserApiController extends Controller
{

	/**
	 * @OA\Post(
	 *     path="/api/users/register",
	 *     tags={"Authentification"},
	 *     summary="Enregistrer un nouvel utilisateur",
	 *     description="Permet d'enregistrer un nouvel utilisateur avec les informations fournies.",
	 *     @OA\RequestBody(
	 *         required=true,
	 *         @OA\JsonContent(
	 *             type="object",
	 *             @OA\Property(property="firstName", type="string", example="Jean"),
	 *             @OA\Property(property="lastName", type="string", example="Dupont"),
	 *             @OA\Property(property="phone", type="string", example="1234567890"),
	 *             @OA\Property(property="email", type="string", example="jean.dupont@example.com"),
	 *             @OA\Property(property="password", type="string", example="password123"),
	 *             @OA\Property(property="departmentId", type="integer", example=1),
	 *             @OA\Property(property="deviceToken", type="string", example="some-device-token"),
	 *             @OA\Property(property="gender", type="string", example="MALE")
	 *         )
	 *     ),
	 *     @OA\Response(
	 *         response=200,
	 *         description="Utilisateur enregistré avec succès",
	 *         @OA\JsonContent(ref="#/components/schemas/UserResource")
	 *     ),
	 *     @OA\Response(
	 *         response=422,
	 *         description="Validation échouée",
	 *         @OA\JsonContent(
	 *             @OA\Property(property="error", type="string", example="Validation error message")
	 *         )
	 *     ),
	 *     @OA\Response(
	 *         response=500,
	 *         description="Erreur interne du serveur",
	 *         @OA\JsonContent(
	 *             @OA\Property(property="error", type="string", example="Server error message")
	 *         )
	 *     )
	 * )
	 */

	use FileManagementTrait;

	private const FOLDER = 'users_id_cards';

	public function register(Request $request): Response|UserResource
	{
		if (($validator = UserRegisterApiRequest::validate())->fails()) {
			return __422($validator->errors()->first());
		}

		try {
			/**
			 * @var User $user
			 */
			$user = User::query()->create([
				'locale' => getApiUserLocale(),
				'firstname' => $request->input('firstName'),
				'lastname' => $request->input('lastName'),
				'phone' => $request->input('phone'),
				'email' => $request->input('email'),
				'password' => Hash::make($request->input('password')),
				'department_id' => $request->get('department')->id,
				'church_id' => $request->get('department')->church_id,
				'device_token' => $request->input('deviceToken'),
				'status' => UserValidationStatutEnum::PENDING,
				'gender' => $gender = $request->enum('gender', GenderEnum::class),
				'can_update_profile' => false,
			]);

			$user->images()->create([
				'image_path' => $this->storeFile($request, 'idCard', static::FOLDER),
				'type' => TypeImageEnum::CNI
			]);

			$user->images()->create([
				'image_path' => "user_profiles/default-{$gender->camelLowerName()}.jpg",
				'type' => TypeImageEnum::IMAGE
			]);

			$user->setAttribute('token', $user->createToken('auth-token')->plainTextToken);
		} catch (Throwable $exception) {
			return __500($exception->getMessage());
		}

		return new UserResource($user->load('department', 'church'));
	}

	/**
	 * @OA\Post(
	 *     path="/api/users/login",
	 *     tags={"Authentification"},
	 *     summary="Connecter un utilisateur",
	 *     description="Permet à un utilisateur de se connecter avec un numéro de téléphone et un mot de passe.",
	 *     @OA\RequestBody(
	 *         required=true,
	 *         @OA\JsonContent(
	 *             type="object",
	 *             @OA\Property(property="phone", type="string", example="1234567890"),
	 *             @OA\Property(property="password", type="string", example="password123"),
	 *             @OA\Property(property="deviceToken", type="string", example="some-device-token")
	 *         )
	 *     ),
	 *     @OA\Response(
	 *         response=200,
	 *         description="Connexion réussie",
	 *         @OA\JsonContent(ref="#/components/schemas/UserResource")
	 *     ),
	 *     @OA\Response(
	 *         response=422,
	 *         description="Validation échouée ou informations d'identification incorrectes",
	 *         @OA\JsonContent(
	 *             @OA\Property(property="error", type="string", example="Authentication failed")
	 *         )
	 *     ),
	 *     @OA\Response(
	 *         response=500,
	 *         description="Erreur interne du serveur",
	 *         @OA\JsonContent(
	 *             @OA\Property(property="error", type="string", example="Server error message")
	 *         )
	 *     )
	 * )
	 */


	public function login(Request $request): Response|UserResource
	{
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

//			if ($user->getAttribute('status') === UserValidationStatutEnum::PENDING)
//				return __422(__("Vous ne pouvez accéder à l'application sans que votre compte ne soit validé"));

			$user->update(['device_token' => $request->input('deviceToken')]);
			$user->setAttribute('token', $user->createToken('auth-token')->plainTextToken);
			$user->notify(new FcmNotification(
				'Bonjour',
				"Bon retour parmi nous",
				"C'est un plaisir de vous revoir sur votre plateforme"
			));
		} catch (Throwable $exception) {
			return __500($exception->getMessage());
		}

		return new UserResource($user->load('department', 'church'));
	}

	/**
	 * @OA\Post(
	 *     path="/api/users/logout",
	 *     tags={"Authentification"},
	 *     summary="Déconnecter l'utilisateur",
	 *     description="Permet à l'utilisateur de se déconnecter en supprimant tous les tokens.",
	 *     @OA\Response(
	 *         response=200,
	 *         description="Déconnexion réussie",
	 *         @OA\JsonContent(
	 *             @OA\Property(property="message", type="string", example="Déconnexion réussie")
	 *         )
	 *     ),
	 *     @OA\Response(
	 *         response=500,
	 *         description="Erreur interne du serveur",
	 *         @OA\JsonContent(
	 *             @OA\Property(property="error", type="string", example="Server error message")
	 *         )
	 *     )
	 * )
	 */


	public function logout(): Response
	{
		/**
		 * @var User $user
		 */
		$user = request()->user();
		$tokenId = Str::between(request()->header('Authorization'), ' ', '|');

		$user->tokens()->find($tokenId)->delete();
		return __200();
	}

	/**
	 * @OA\Post(
	 *     path="/api/users/update-device-token",
	 *     tags={"Authentification"},
	 *     summary="Mettre à jour le token FCM de l'appareil",
	 *     description="Permet de mettre à jour le token de l'appareil de l'utilisateur.",
	 *     @OA\RequestBody(
	 *         required=true,
	 *         @OA\JsonContent(
	 *             type="object",
	 *             @OA\Property(property="deviceToken", type="string", example="new-device-token")
	 *         )
	 *     ),
	 *     @OA\Response(
	 *         response=200,
	 *         description="Token de l'appareil mis à jour",
	 *         @OA\JsonContent(
	 *             @OA\Property(property="message", type="string", example="Token mis à jour avec succès")
	 *         )
	 *     ),
	 *     @OA\Response(
	 *         response=422,
	 *         description="Validation échouée",
	 *         @OA\JsonContent(
	 *             @OA\Property(property="error", type="string", example="Validation error message")
	 *         )
	 *     )
	 * )
	 */

	public function updateDeviceToken(Request $request): Response
	{
		if (UserDeviceTokenUpdateApiRequest::validate()->fails()) {
			return __422("Le token est obligatoire");
		}

		$request->user()->setAttribute('device_token', $request->input('deviceToken'));
		return __200();
	}


	/**
	 * @OA\Post(
	 *     path="/api/users/check-phone",
	 *     tags={"Authentification"},
	 *     summary="Vérifier si le numéro de téléphone existe",
	 *     description="Vérifie si le numéro de téléphone existe déjà dans le système.",
	 *     @OA\RequestBody(
	 *         required=true,
	 *         @OA\JsonContent(
	 *             type="object",
	 *             @OA\Property(property="phone", type="string", example="1234567890")
	 *         )
	 *     ),
	 *     @OA\Response(
	 *         response=200,
	 *         description="Numéro de téléphone disponible",
	 *         @OA\JsonContent(
	 *             @OA\Property(property="message", type="string", example="Numéro de téléphone disponible")
	 *         )
	 *     ),
	 *     @OA\Response(
	 *         response=422,
	 *         description="Numéro de téléphone déjà utilisé",
	 *         @OA\JsonContent(
	 *             @OA\Property(property="error", type="string", example="Ce numéro de téléphone existe déjà")
	 *         )
	 *     )
	 * )
	 */
	public function checkPhoneNumber(): Response
	{
		if (UserPhoneCheckApiRequest::validate()->fails()) {
			return __200();
		}
		return __422("Ce numéro de téléphone existe déjà");
	}

	/**
	 * @OA\Post(
	 *     path="/api/users/update-password",
	 *     tags={"Authentification"},
	 *     summary="Mettre à jour le mot de passe de l'utilisateur",
	 *     description="Cette méthode permet de mettre à jour le mot de passe de l'utilisateur authentifié.",
	 *     @OA\RequestBody(
	 *         required=true,
	 *         @OA\JsonContent(
	 *             required={"newPassword"},
	 *             @OA\Property(property="newPassword", type="string", description="Le nouveau mot de passe", example="NewSecurePassword123")
	 *         )
	 *     ),
	 *     @OA\Response(
	 *         response=200,
	 *         description="Mot de passe mis à jour avec succès",
	 *         @OA\JsonContent(
	 *             @OA\Property(property="message", type="string", example="Mot de passe mis à jour avec succès")
	 *         )
	 *     ),
	 *     @OA\Response(
	 *         response=422,
	 *         description="Données de validation incorrectes",
	 *         @OA\JsonContent(
	 *             @OA\Property(property="message", type="string", example="Le mot de passe ne respecte pas les règles de validation.")
	 *         )
	 *     ),
	 *     @OA\Response(
	 *         response=500,
	 *         description="Erreur du serveur",
	 *         @OA\JsonContent(
	 *             @OA\Property(property="message", type="string", example="Erreur lors de la mise à jour du mot de passe.")
	 *         )
	 *     ),
	 *     security={
	 *         {"bearerAuth": {}}
	 *     }
	 * )
	 */


	public function updatePassWord(): Response
	{
		if (($validator = PasswordUpdateApiRequest::validate())->fails()) {
			return __422($validator->errors()->first());
		}

		request()->user()->update(['password' => Hash::make(request()->input('newPassword'))]);
		$this->logout();
		return __200(__("Mot de passe mis à jour avec succès"));
	}

	public function updateProfilePic(Request $request): Response|ImageResource
	{
		$validator = validator($request->all(), [
			'image' => ['nullable', 'image', 'max:5120']
		]);

		if ($validator->fails()) {
			return __422($validator->errors()->first());
		}

		try {
			/**
			 * @var User $user
			 */
			$user = request()->user();

			if (!$request->hasFile('image') and !$user->getHasDefaultProfilePicture()) {
				$this->deleteFile($user->getProfilePicture());
				$user->setDefaultProfilePicture();
			}

			if ($request->hasFile('image')) {
				if (!$user->getHasDefaultProfilePicture()) {
					$this->deleteFile($user->getProfilePicture());
				}
				$user->getProfilePictureInstance()->update([
					'image_path' => $this->storeFile($request, 'image', "user_profiles", $user->getFullName())
				]);
			}

		} catch (Throwable $e) {
			return __500($e->getMessage());
		}

		return new ImageResource($user->getProfilePictureInstance());
	}

	public function checkAccountStatus(): Response
	{
		return __200(data: [
			"data" => ['status' => request()->user()->status === UserValidationStatutEnum::ACCEPTED]
		]);
	}
}
