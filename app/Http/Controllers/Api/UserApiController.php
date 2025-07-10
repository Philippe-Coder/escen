<?php

namespace App\Http\Controllers\Api;

use App\Enums\{
	GenderEnum,
	LogActionTypeEnum,
	PaperEnum,
	PaperValidationStatutEnum,
	TypeImageEnum,
	UserValidationStatutEnum
};
use App\Http\Controllers\Controller;
use App\Http\Requests\Api\User\{
	PapersRegisterApiRequest,
	PasswordUpdateApiRequest,
	UserAccountUpdateApiRequest,
	UserAsAdminRegisterApiRequest,
	UserDeviceTokenUpdateApiRequest,
	UserPhoneCheckApiRequest,
	UserRegisterApiRequest
};
use App\Http\Resources\ImageResource;
use App\Http\Resources\PaperResource;
use App\Http\Resources\UserResource;
use App\Jobs\NewConnectionDetectedNotificationJob;
use App\Mail\UserAccountSuccessfullyCreatedMail;
use App\Models\{Admin, Log, Paper, User};
use App\Notifications\Accounts\AccountDeletingCanceledNotification;
use App\Notifications\Accounts\AccountDeletingInitNotification;
use App\Notifications\Accounts\AccountSuccessfullyCreatedNotification;
use App\Notifications\Accounts\PaperSubmittedNotification;
use App\OpenApi\{Parameter\RequiredParameter, Response\Response200, Response\Response422, Response\Response500};
use App\Traits\File\FileManagementTrait;
use Illuminate\Http\{Request, Resources\Json\AnonymousResourceCollection, Response};
use Illuminate\Support\Facades\{Hash, Mail};
use Illuminate\Support\Str;
use OpenApi\Attributes as OA;
use Throwable;

class UserApiController extends Controller
{

	use FileManagementTrait;

	private const FOLDER = 'users_id_cards';

	private const PROFILE_PICS_FOLDER = 'user_profiles';

	private const RELATIONS = ['department', 'church', 'impactFamily', 'papers.images', 'images'];

	/** @noinspection DuplicatedCode */
	#[OA\Post(
		path: "/api/users/register",
		description: "Permet d'enregistrer un nouvel utilisateur avec les informations fournies.",
		summary: "Enregistrer un nouvel utilisateur",
		requestBody: new OA\RequestBody(
			required: true,
			content: new OA\JsonContent(
				properties: array(
					new OA\Property(property: "firstName", type: "string", example: "Jean"),
					new OA\Property(property: "lastName", type: "string", example: "Dupont"),
					new OA\Property(property: "phone", type: "string", example: "1234567890"),
					new OA\Property(property: "email", type: "string", example: "jean.dupont@example.com"),
					new OA\Property(property: "password", type: "string", example: "password123"),
					new OA\Property(property: "departmentId", type: "string", example: "department_id_262484"),
					new OA\Property(property: "impactFamilyId", type: "string", example: "impact_family_id_262484"),
					new OA\Property(property: "churchId", type: "string", example: "church_id_262484"),
					new OA\Property(property: "deviceToken", type: "string", example: "some-device-token"),
					new OA\Property(property: "gender", type: "string", example: "Masculin/Féminin"),
					new OA\Property(property: "publicKey", type: "string", example: "public-key-123"),
					new OA\Property(property: "privateEncryptedKey", type: "string", example: "private-encrypted-key-123")
				),
				type: "object"
			)
		),
		tags: ["Authentication"],
		responses: [
			new OA\Response(
				response: 200,
				description: "Utilisateur enregistré avec succès",
				content: new OA\JsonContent(ref: UserResource::class)
			),
			new OA\Response(
				response: 422,
				description: "Validation échouée",
				content: new OA\JsonContent(
					properties: [
						new OA\Property(property: "error", type: "string", example: "Validation error message")
					]
				)
			),
			new OA\Response(
				response: 500,
				description: "Erreur interne du serveur",
				content: new OA\JsonContent(
					properties: [
						new OA\Property(property: "error", type: "string", example: "Server error message")
					]
				)
			)
		]
	)]
	public function register(Request $request): Response|UserResource
	{
		if (($validator = UserRegisterApiRequest::validate())->fails()) {
			return __422($validator->errors()->first());
		}

		//		try {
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
			'department_id' => $request->get('department')?->id,
			'impact_family_id' => $request->get('impactFamily')?->id,
			'church_id' => $request->get('church')->id,
			'status' => UserValidationStatutEnum::PENDING,
			'gender' => $request->enum('gender', GenderEnum::class),
			'can_update_profile' => false,
			'private_encrypted_key' => $request->get('privateEncryptedKey'),
			'public_key' => $request->get('publicKey'),
			'slug' => $request->input('slug')
		]);

		$this->storeProfilPicAndDeviceToken($request, $user);

		Mail::to($user)->send(new UserAccountSuccessfullyCreatedMail($user));
		$user->notify(new AccountSuccessfullyCreatedNotification($user->load(["department", "impactFamily", "church"])));

		//		} catch (Throwable $exception) {
		//			return __500($exception->getMessage());
		//		}

		return new UserResource($user->load(self::RELATIONS));
	}

	public function storeProfilPicAndDeviceToken(Request $request, User $user): void
	{
		$imagePath = "user_profiles/default.png";
		//		$imagePath = "user_profiles/default-{$user->gender->camelLowerName()}.jpg";

		if ($request->hasFile('profil'))
			$imagePath = $this->storeFile($request, 'profil', self::PROFILE_PICS_FOLDER, $user->getFullName() . '_');

		$user->images()->create([
			'image_path' => $imagePath,
			'type' => TypeImageEnum::IMAGE
		]);

		$user->setAttribute('token', $authToken = $user->createToken('auth-token')->plainTextToken);
		// dd(str($authToken)->before('|')->toString());

		$user->deviceTokens()->create([
			'device_token' => $request->input('deviceToken'),
			'auth_token' => str($authToken)->before('|')->toString()
		]);
	}

	#[OA\Post(
		path: '/api/users/register-as-admin',
		description: 'Authenticates a user with his admin\'s email and password, returns new user data',
		summary: 'User login',
		requestBody: new OA\RequestBody(
			required: true,
			content: new OA\JsonContent(
				required: ['email', 'password'],
				properties: [
					new OA\Property(property: 'email', description: 'User email', type: 'string', example: 'user.admin@example.com'),
					new OA\Property(property: 'password', description: 'User password', type: 'string', example: 'secret123'),
					new OA\Property(property: 'deviceToken', description: 'Device token for notifications', type: 'string', example: 'device-token-123', nullable: true),
					new OA\Property(property: 'publicKey', description: 'User public key', type: 'string', example: 'public-key-123'),
					new OA\Property(property: 'privateEncryptedKey', description: 'User private encrypted key', type: 'string', example: 'private-encrypted-key-123'),
				]
			)
		),
		tags: ['Authentication'],
		responses: [
			new OA\Response(
				response: 200,
				description: 'Register successful',
				content: new OA\JsonContent(ref: '#/components/schemas/UserResource')
			),
			new OA\Response(
				response: 422,
				description: 'Invalid credentials or validation error',
				content: new OA\JsonContent(
					properties: [
						new OA\Property(property: 'message', type: 'string', example: 'Les identifiants fournis sont incorrects')
					]
				)
			),
			new OA\Response(
				response: 500,
				description: 'Server error',
				content: new OA\JsonContent(
					properties: [
						new OA\Property(property: 'message', type: 'string', example: 'Une erreur est survenue')
					]
				)
			)
		]
	)]
	public function registerAsAdmin(Request $request): Response|UserResource
	{
		if (($validator = UserAsAdminRegisterApiRequest::validate())->fails()) {
			return __422($validator->errors()->first());
		}

		if (!$admin = Admin::query()->firstWhere('email', $request->input('email'))) {
			return __404(__("Aucun compte n'a été trouvé avec ces informations d'identification"));
		}

		if (!Hash::check($request->input('password'), $admin->getAttribute('password'))) {
			return __404(__("Aucun compte n'a été trouvé avec ces informations d'identification"));
		}

		if (User::query()->where('admin_account_id', $admin->id)->exists()) {
			return __403(__("Un compte utilisateur avec ces informations d'identification existe déjà"));
		}

		/**
		 * @var User $user
		 * @var Admin $admin
		 */
		$user = User::query()->create([
			'locale' => $admin->getAttribute('locale'),
			'firstname' => $admin->getAttribute('firstname'),
			'lastname' => $admin->getAttribute('lastname'),
			'phone' => $admin->getAttribute('phone'),
			'email' => $admin->getAttribute('email'),
			'password' => $admin->getAttribute('password'),
			'department_id' => $admin->getAttribute('department_id'),
			'impact_family_id' => $admin->getAttribute('impact_family_id'),
			'church_id' => $admin->getAttribute('church_id'),
			'gender' => $admin->gender,
			'device_token' => $request->input('deviceToken'),
			'status' => UserValidationStatutEnum::PENDING,
			'admin_account_id' => $admin->id,
			'can_update_profile' => false,
			'private_encrypted_key' => $request->get('privateEncryptedKey'),
			'public_key' => $request->get('publicKey'),
			'slug' => $request->input('slug')
		]);

		$admin->syncUserLinkedAccountData();

		$admin->update(['linked_user_account_id' => $user->id]);

		$this->storeProfilPicAndDeviceToken($request, $user);

		Mail::to($user)->send(new UserAccountSuccessfullyCreatedMail($user));

		return new UserResource($user->load(self::RELATIONS));
	}

	#[OA\Post(
		path: '/api/users/login',
		description: 'Authenticates a user with phone and password, returns user data with auth token',
		summary: 'User login',
		requestBody: new OA\RequestBody(
			required: true,
			content: new OA\JsonContent(
				required: ['phone', 'password'],
				properties: [
					new OA\Property(property: 'phone', description: 'User phone number', type: 'string', example: '1234567890'),
					new OA\Property(property: 'password', description: 'User password', type: 'string', example: 'secret123'),
					new OA\Property(property: 'deviceToken', description: 'Device token for notifications', type: 'string', example: 'device-token-123', nullable: true)
				]
			)
		),
		tags: ['Authentication'],
		responses: [
			new OA\Response(
				response: 200,
				description: 'Login successful',
				content: new OA\JsonContent(ref: '#/components/schemas/UserResource')
			),
			new OA\Response(
				response: 422,
				description: 'Invalid credentials or validation error',
				content: new OA\JsonContent(
					properties: [
						new OA\Property(property: 'message', type: 'string', example: 'Les identifiants fournis sont incorrects')
					]
				)
			),
			new OA\Response(
				response: 500,
				description: 'Server error',
				content: new OA\JsonContent(
					properties: [
						new OA\Property(property: 'message', type: 'string', example: 'Une erreur est survenue')
					]
				)
			)
		]
	)]
	public function login(Request $request): Response|UserResource
	{
		$validator = validator($request->all(), [
			'phone' => ['required'],
			'password' => ['required'],
			'privateEncryptedKey' => ['nullable', 'string'],
			'publicKey' => ['nullable', 'string'],
			'slug' => ['nullable', 'string'],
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

			if ((!$user->private_encrypted_key or !$user->public_key) && !$request->has('privateEncryptedKey') && !$request->has('publicKey')) {
				return __422(__("auth.missing_account_data"));
			}

			if (!$user->private_encrypted_key or !$user->public_key) {
				$user->update([
					'private_encrypted_key' => $request->input('privateEncryptedKey'),
					'public_key' => $request->input('publicKey'),
					'slug' => $request->input('slug')
				]);
			}

			//			$user->update(['device_token' => $request->input('deviceToken')]);
			$user->setAttribute('token', $authToken = $user->createToken('auth-token')->plainTextToken);

			$user->deviceTokens()->create([
				'device_token' => $request->input('deviceToken'),
				'auth_token' => str($authToken)->before('|')->toString()
			]);

			NewConnectionDetectedNotificationJob::dispatch(
				$user->load("deviceTokens"),
				$request->only(["deviceBrand", "deviceModel"])
			);
		} catch (Throwable $exception) {
			return __500($exception->getMessage());
		}

		return new UserResource($user->load('department', 'church', 'impactFamily', 'papers.images', 'images'));
	}

	#[OA\Post(
		path: '/api/login-as-admin',
		description: 'Authenticates an admin with email and password, links to a user account, and returns user data',
		summary: 'Admin login',
		requestBody: new OA\RequestBody(
			required: true,
			content: new OA\JsonContent(
				required: ['email', 'password'],
				properties: [
					new OA\Property(property: 'email', description: 'Admin email', type: 'string', format: 'email', example: 'admin@example.com'),
					new OA\Property(property: 'password', description: 'Admin password', type: 'string', example: 'secret123')
				]
			)
		),
		tags: ['Authentication'],
		responses: [
			new OA\Response(
				response: 200,
				description: 'Login successful',
				content: new OA\JsonContent(ref: '#/components/schemas/UserResource')
			),
			new OA\Response(
				response: 422,
				description: 'Invalid credentials or validation error',
				content: new OA\JsonContent(
					properties: [
						new OA\Property(property: 'message', type: 'string', example: 'Les identifiants fournis sont incorrects')
					]
				)
			),
			new OA\Response(
				response: 500,
				description: 'Server error',
				content: new OA\JsonContent(
					properties: [
						new OA\Property(property: 'message', type: 'string', example: 'Une erreur est survenue')
					]
				)
			)
		]
	)]
	public function loginAsAdmin(Request $request): Response|UserResource
	{
		$validator = validator($request->all(), [
			'email' => ['required'],
			'password' => ['required'],
		]);

		if ($validator->fails()) {
			return __422(trans('auth.failed'));
		}

		try {
			/**
			 * @var User $user
			 * @var Admin $admin
			 */
			$admin = Admin::query()->firstWhere('email', $request->input('email'));
			if (!$admin or !Hash::check($request->input('password'), $admin->getAttribute('password'))) {
				return __422(trans('auth.failed'));
			}

			$user = auth()->user();

			$user->update([
				'department_id' => $admin->getAttribute('department_id'),
				'impact_family_id' => $admin->getAttribute('impact_family_id'),
				'church_id' => $admin->getAttribute('church_id'),
				'admin_account_id' => $admin->id
			]);

			$admin->update(['linked_user_account_id' => $user->id]);

			$admin->syncUserLinkedAccountData();
		} catch (Throwable $exception) {
			return __500($exception->getMessage());
		}

		Log::create(
			LogActionTypeEnum::OTHERS,
			"Connexion au compte d'administrateur",
			$user->getFullName(),
			$admin
		);
		return new UserResource($user->load('department', 'church', 'impactFamily', 'papers.images', 'images'));
	}

	#[OA\Post(
		path: "/api/users/update-device-token",
		description: "Permet de mettre à jour le token de l'appareil de l'utilisateur.",
		summary: "Mettre à jour le token FCM de l'appareil",
		tags: ['Authentication'],
		parameters: [
			new RequiredParameter("deviceToken", "Le token FCM du téléphone", "dgDSQFfg...SD6458")
		],
		responses: [
			new Response200(),
			new Response500(),
			new Response422("Le token est obligatoire")
		]
	)]
	public function updateDeviceToken(Request $request): Response
	{
		if (UserDeviceTokenUpdateApiRequest::validate()->fails()) {
			return __422("Le token est obligatoire");
		}

		$request->user()->setAttribute('device_token', $request->input('deviceToken'));
		return __200();
	}

	#[OA\Post(
		path: '/api/check-phone-number',
		description: 'Validates if a phone number is available or already exists',
		summary: 'Check phone number availability',
		requestBody: new OA\RequestBody(
			required: true,
			content: new OA\JsonContent(
				required: ['phone'],
				properties: [
					new OA\Property(property: 'phone', description: 'Phone number to check', type: 'string', example: '1234567890')
				]
			)
		),
		tags: ['Authentication'],
		responses: [
			new OA\Response(
				response: 200,
				description: 'Phone number is available',
				content: new OA\JsonContent(
					properties: [
						new OA\Property(property: 'message', type: 'string', example: 'Numéro de téléphone disponible')
					]
				)
			),
			new OA\Response(
				response: 422,
				description: 'Phone number already exists',
				content: new OA\JsonContent(
					properties: [
						new OA\Property(property: 'message', type: 'string', example: 'Ce numéro de téléphone existe déjà')
					]
				)
			)
		]
	)]
	public function checkPhoneNumber(): Response
	{
		if (UserPhoneCheckApiRequest::validate()->fails()) {
			return __200();
		}
		return __422('Ce numéro de téléphone existe déjà');
	}

	#[OA\Post(
		path: "/api/users/update-password",
		summary: "Changer le mot de passe de l'utilisateur",
		tags: ["Authentication"],
		parameters: [
			new RequiredParameter("oldPassword", "L'ancien mot de passe", "#old_pass-word"),
			new RequiredParameter("newPassword", 'Le nouveau mot de passe', '#new_pass-word'),
			new RequiredParameter("newPassword_confirmation", 'La confirmation du nouveau mot de passe', '#new_pass-word'),
		],
		responses: [
			new Response200(),
			new Response500()
		]
	)]
	public function updatePassWord(): Response
	{
		if (($validator = PasswordUpdateApiRequest::validate())->fails()) {
			return __422($validator->errors()->first());
		}

		/**
		 * @var User $user
		 */
		($user = request()->user())->update(['password' => Hash::make(request()->input('newPassword'))]);

		$authTokenId = $this->getAuthTokenId();

		$user->tokens()->whereNot('id', $authTokenId)->delete();
		$user->deviceTokens()->whereNot('auth_token', $authTokenId)->delete();

		return __200(__("Mot de passe mis à jour avec succès"));
	}

	private function getAuthTokenId(): string
	{
		return Str::between(request()->header('Authorization'), ' ', '|');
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

	public function updatePapers(Request $request): Response|AnonymousResourceCollection
	{
		if (($validator = PapersRegisterApiRequest::validate())->fails()) {
			return __422($validator->errors()->first());
		}

		$user = $request->user();

		try {
			/**
			 * @var User $user
			 * @var Paper $cni
			 * @var Paper $permis
			 */

			if ($request->filled(["cniIssueDate", 'cniIssueDate', 'cniReference'])) {
				$cni = $user->papers()->updateOrCreate([
					'type' => PaperEnum::CNI,
				], [
					'issue_date' => $request->input('cniIssueDate'),
					'expiration_date' => $request->input('cniExpirationDate'),
					'reference' => $request->input('cniReference'),
					'status' => PaperValidationStatutEnum::PENDING,
					'is_fresh' => true
				]);
			}

			if ($request->hasFile('cniRecto') and $request->hasFile('cniVerso')) {
				$cni->images()->delete();

				$cni->images()->createMany([
					[
						'image_path' => $this->storeFile(
							$request,
							($type = TypeImageEnum::CNI_RECTO)->camelLowerName(),
							static::FOLDER,
							$user->getFullName() . '_' . $type->slugged()
						),
						'type' => $type
					],
					[
						'image_path' => $this->storeFile(
							$request,
							($type = TypeImageEnum::CNI_VERSO)->camelLowerName(),
							static::FOLDER,
							$user->getFullName() . '_' . $type->slugged()
						),
						'type' => $type
					]
				]);
			}

			if ($request->filled(["permisIssueDate", 'permisExpirationDate', 'permisReference'])) {
				$permis = $user->papers()->updateOrCreate([
					'type' => PaperEnum::DRIVER_LICENSE,
				], [
					'issue_date' => $request->input('permisIssueDate'),
					'expiration_date' => $request->input('permisExpirationDate'),
					'reference' => $request->input('permisReference'),
					'status' => PaperValidationStatutEnum::PENDING,
					'is_fresh' => true
				]);
			}

			// Création du permis de conduire
			if ($request->hasFile('permisRecto') and $request->hasFile('permisVerso')) {
				$permis->images()->delete();

				$permis->images()->createMany([
					[
						'image_path' => $this->storeFile(
							$request,
							($type = TypeImageEnum::PERMIS_RECTO)->camelLowerName(),
							static::FOLDER,
							$user->getFullName() . '_' . $type->slugged()
						),
						'type' => $type
					],
					[
						'image_path' => $this->storeFile(
							$request,
							($type = TypeImageEnum::PERMIS_VERSO)->camelLowerName(),
							static::FOLDER,
							$user->getFullName() . '_' . $type->slugged()
						),
						'type' => $type
					]
				]);
			}

			$user->update([
				'validated_at' => null,
				'status' => UserValidationStatutEnum::PENDING
			]);
		} catch (Throwable $e) {
			return __500($e->getMessage());
		}

		$user->notify(new PaperSubmittedNotification($user));
		return PaperResource::collection($user->papers()->with('images')->get());
	}

	public function checkAccountStatus(): Response
	{
		return __200(data: ['status' => request()->user()->status === UserValidationStatutEnum::ACCEPTED], spread: false);
	}

	public function updateLocale(): Response
	{
		try {
			request()->user()->update(['locale' => getApiUserLocale()]);
		} catch (Throwable $exception) {
			return __500($exception->getMessage());
		}

		return __200(__("Langue mise à jour avec succès"));
	}

	public function getCanUpdateProfile(): Response
	{
		return __200(data: ['data' => request()->user()->can_update_profile]);
	}

	public function updateAccountInformations(Request $request): Response|UserResource
	{
		if (($validator = UserAccountUpdateApiRequest::validate())->fails()) {
			return __422($validator->errors()->first());
		}

		$request->user()->update([
			'locale' => getApiUserLocale(),
			'firstname' => $request->input('firstName'),
			'lastname' => $request->input('lastName'),
			'phone' => $request->input('phone'),
			'email' => $request->input('email'),
			'department_id' => $request->get('department')?->id,
			'impact_family_id' => $request->get('impactFamily')?->id,
			'church_id' => $request->get('church')->id,
			'status' => UserValidationStatutEnum::PENDING,
			'can_update_profile' => false,
		]);

		return new UserResource($request->user()->load('department', 'church', 'impactFamily', 'papers.images', 'images'));
	}

	public function cancelAccountDeleting(): Response
	{
		/**
		 * @var User $user
		 */

		$user = request()->user();

		if (!$user->getAttribute('deleted_at')) {
			$user->update([
				'account_deleting_init_date' => null
			]);
			$user->notify(new AccountDeletingCanceledNotification($user->locale));
			return __200();
		} else {
			return __401();
		}
	}

	public function initAccountDeleting(): Response
	{
		/**
		 * @var User $user
		 */
		($user = request()->user())->update([
			'account_deleting_init_date' => now()
		]);


		$user->notify(new AccountDeletingInitNotification($user->locale->camelLowerName()));

		return $this->logout();
	}

	#[OA\Post(
		path: '/api/users/logout',
		description: "Permet à l'utilisateur de se déconnecter en supprimant tous les tokens.",
		summary: "Déconnecter l'utilisateur",
		tags: ['Authentication'],
		responses: [
			new OA\Response(
				response: 200,
				description: "Déconnexion réussie",
				content: new OA\JsonContent(
					properties: [
						new OA\Property(property: 'message', type: 'string', example: 'Déconnexion réussie')
					]
				)
			),
			new OA\Response(
				response: 500,
				description: "Erreur interne du serveur",
				content: new OA\JsonContent(
					properties: [
						new OA\Property(property: 'error', type: 'string', example: 'Server error message')
					]
				)
			)
		]
	)]
	public function logout(): Response
	{
		/**
		 * @var User $user
		 */
		$user = request()->user();

		$tokenId = $this->getAuthTokenId();

		$user->tokens()->find($tokenId)->delete();

		$user->deviceTokens()->where('auth_token', $tokenId)?->delete();
		return __200();
	}

	public function refreshUserData(): UserResource
	{
		return new UserResource(request()->user()->load(self::RELATIONS));
	}
}
