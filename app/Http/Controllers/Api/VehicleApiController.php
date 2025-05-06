<?php

namespace App\Http\Controllers\Api;

use App\Enums\{PaperEnum, PaperValidationStatutEnum, TypeImageEnum, TypeVehicleEnum, VehicleValidationStatutEnum};
use App\Http\Controllers\Controller;
use App\Http\Requests\Api\VehicleStoreApiRequest;
use App\Http\Resources\ImageResource;
use App\Http\Resources\VehicleResource;
use App\Models\{Image, InsuranceCompany, Paper, Vehicle};
use App\Notifications\VehicleUpdatedNotification;
use App\Traits\File\FileManagementTrait;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\{Request, Resources\Json\AnonymousResourceCollection, Response};
use Illuminate\Support\Str;
use OpenApi\Attributes as OA;

/**
 * Contrôleur pour la gestion des véhicules via l'API.
 *
 * Ce contrôleur permet de gérer les opérations liées aux véhicules, telles que
 * la création d'un nouveau véhicule et l'ajout d'images associées.
 */
class VehicleApiController extends Controller
{

	use FileManagementTrait;

	private const FOLDER = 'vehicle_papers';

	private const IMAGE_FOLDER = 'vehicles_images';

	#[OA\Post(
		path: '/api/vehicles/store',
		description: 'Cette méthode permet de créer un nouveau véhicule et d\'associer des images.',
		summary: 'Créer un nouveau véhicule',
		requestBody: new OA\RequestBody(
			required: true,
			content: new OA\JsonContent(ref: '#/components/schemas/VehicleResource')
		),
		tags: ['Véhicules'],
		responses: [
			new OA\Response(
				response: 201,
				description: 'Véhicule créé avec succès',
				content: new OA\JsonContent(ref: '#/components/schemas/VehicleResource')
			),
			new OA\Response(
				response: 422,
				description: 'Données de validation incorrectes'
			),
			new OA\Response(
				response: 500,
				description: 'Erreur du serveur'
			)
		]
	)]
	/**
	 * Stocke un nouveau véhicule et ses images associées.
	 *
	 * Cette méthode valide les données de la requête, crée un nouveau véhicule
	 * dans la base de données et associe des images au véhicule.
	 *
	 * @param Request $request La requête contenant les données du véhicule et les images.
	 * @return Response|VehicleResource La réponse HTTP ou une ressource véhicule si la création est réussie.
	 */

	public function store(Request $request): Response|VehicleResource
	{
		// Valide les données de la requête en utilisant VehicleApiRequest
		// Si la validation échoue, retourne une réponse d'erreur 422.
		if (($validator = VehicleStoreApiRequest::validate())->fails()) {
			return __422($validator->errors()->first());
		}

		/**
		 * @var Vehicle $vehicle
		 */
		// Crée un nouveau véhicule dans la base de données avec les données fournies
		$vehicle = Vehicle::query()->create([
			'brand' => $request->input('brand'),
			'model' => $request->input('model'),
			'immatriculation' => $request->input('immatriculation'),
			'color' => $request->input('color'),
			'user_id' => $request->user()->id,
			'type' => $request->enum('type', TypeVehicleEnum::class),
			'places' => $request->input('places'),
			'status' => VehicleValidationStatutEnum::PENDING,
			'insurance_company_id' => $request->input('assuranceCompany') ? InsuranceCompany::firstOrCreate($request->input('assuranceCompany'))->id : null,
		]);

		if (($processResult = $this->handleDataStorage($vehicle, $request)) !== false) {
			return $processResult;
		}

		// Retourne une ressource VehicleResource contenant le véhicule avec ses images chargées
		return new VehicleResource($vehicle->load('image', 'papers.images'));
	}

	private function handleDataStorage(Vehicle $vehicle, Request $request): Response|bool
	{
		/**
		 * @var Vehicle $vehicle
		 * @var Paper $tvm
		 */
		$user = $request->user();
		$fullName = Str::slug($user->getFullName(), '_');

		if ($request->hasFile('image')) {
			$vehicle->image()->create([
				'image_path' => $this->storeFile(
					$request,
					'image',
					'vehicles_images',
					$fullName . '_image'
				),
				'type' => TypeImageEnum::IMAGE
			]);
		}

		if ($request->input("tvmYear")) {
			$data = [
				'type' => PaperEnum::TVM,
				'expiration_date' => Carbon::create(
					year: $request->input('tvmYear'),
					month: 12,
					day: 31,
					hour: 23,
					minute: 59,
					second: 59
				),
				'reference' => $request->input('tvmReference'),
			];
			// À refaire manuellement
			if ($vehicle->tvm()->exists()) {
				$vehicle->tvm()->update($data);
			} else {
				$vehicle->tvm()->create($data);
			}

			$tvm = $vehicle->tvm()->first();
//		$tvm->expiration_date;

			$this->storePaperImage($tvm, $request, $fullName);
		}


		PaperEnum::only([0, 1, 5])->each(function (PaperEnum $paperType) use ($vehicle, $request, $fullName) {
			if ($paper = $this->storePaper($vehicle, $paperType, $request)) {
				$this->storePaperImage($paper, $request, $fullName);
			}
		});

		return false;
	}

	public function update(Request $request, $slug): Response|VehicleResource
	{
		/**
		 * @var Vehicle $vehicle
		 */
		if (!$vehicle = $request->user()->vehicles()->firstWhere('slug', $slug)) {
			return __404();
		}

		if (($validator = VehicleStoreApiRequest::validate())->fails()) {
			return __422($validator->errors()->first());
		}

		if (($processResult = $this->handleDataStorage($vehicle, $request)) !== false) {
			return $processResult;
		}

		$insuranceCompanyId = null;

		if ($request->input('assuranceCompany', $vehicle->insuranceCompany?->name)) {
			$insuranceCompanyId = InsuranceCompany::firstOrCreate($request->input('assuranceCompany', $vehicle->insuranceCompany->name))->id;
		}

		$vehicle->update([
			'brand' => $request->input('brand', $vehicle->getAttribute('brand')),
			'model' => $request->input('brand', $vehicle->getAttribute('brand')),
			'immatriculation' => $request->input('immatriculation', $vehicle->getAttribute('immatriculation')),
			'color' => $request->input('color', $vehicle->getAttribute('color')),
			'user_id' => auth()->id(),
			'type' => $request->enum('type', TypeVehicleEnum::class) ?? $vehicle->type,
			'places' => $request->input('places', $vehicle->getAttribute('places')),
			'status' => VehicleValidationStatutEnum::PENDING,
			'insurance_company_id' => $insuranceCompanyId,
			'validated_at' => null,
			'admin_id' => null,
		]);

		$vehicle->user->notify(new VehicleUpdatedNotification(
			$vehicle->fullInformations,
			$vehicle->user->locale
		));

		return new VehicleResource($vehicle->load('image', 'papers.images'));
	}

	/**
	 * @param Paper $paper
	 * @param Request $request
	 * @param string $fullName
	 * @return void
	 */
	private function storePaperImage(Paper $paper, Request $request, string $fullName): void
	{
		if ($request->hasFile($fileName = $paper->type->camelLowerName())) {
			$paper->images()->delete();
			$paper->images()->create([
				'image_path' => $this->storeFile(
					request: $request,
					fileKey: $fileName,
					folderName: self::FOLDER,
					fileName: $fullName . '_' . $paper->type->slugged()
				),
				'type' => TypeImageEnum::IMAGE,
			]);
		}
	}

	/**
	 * Enregistre ou met à jour un document administratif (papier) associé à un véhicule donné.
	 *
	 * @param Vehicle $vehicle Le véhicule concerné.
	 * @param PaperEnum $enum Le type de document (ex: assurance, carte grise, etc.).
	 * @param Request $request La requête contenant les données du document.
	 * @return Model|Paper|bool Le document créé ou mis à jour, ou false si aucun changement n'est détecté.
	 */
	private function storePaper(Vehicle $vehicle, PaperEnum $enum, Request $request): Model|Paper|bool
	{
		// Génère dynamiquement le nom de la relation en camelCase (ex: visiteTechnique, assurance)
		$relationName = $enum->camelLowerName();

		// Vérifie si le champ "has[RelationName]Changed" est à true dans la requête
		if ($request->boolean('has' . str($relationName)->ucfirst() . 'Changed')) {

			// Si un document existe déjà pour cette relation, on le met à jour
			if ($vehicle->{$relationName}()->exists()) {

				$vehicle->{$relationName}()->update([
					'type' => $enum,
					'issue_date' => $request->date($relationName . 'IssueDate'),
					'expiration_date' => $request->date($relationName . 'ExpirationDate'),
					'reference' => $request->input($relationName . 'Reference'),
					'is_valide' => false, // On invalide le document après mise à jour,
					'is_fresh' => true,
					'status' => PaperValidationStatutEnum::PENDING
				]);

				// Retourne le document mis à jour
				return $vehicle->{$relationName}()->first();
			} else {
				// Sinon, on crée un nouveau document pour cette relation
				return $vehicle->{$relationName}()->create([
					'type' => $enum,
					'issue_date' => $request->date($relationName . 'IssueDate'),
					'expiration_date' => $request->date($relationName . 'ExpirationDate'),
					'reference' => $request->input($relationName . 'Reference'),
				]);
			}
		}

		// Aucun changement détecté : on retourne false
		return false;
	}

	#[OA\Get(
		path: '/api/vehicles/index',
		description: 'Retourne la liste des véhicules associés à l\'utilisateur authentifié.',
		summary: 'Obtenir la liste des véhicules de l\'utilisateur',
		tags: ['Véhicules'],
		responses: [
			new OA\Response(
				response: 200,
				description: 'Liste des véhicules récupérée avec succès',
				content: new OA\JsonContent(
					type: 'array',
					items: new OA\Items(ref: '#/components/schemas/VehicleResource')
				)
			)
		]
	)]
	public function index(): AnonymousResourceCollection|Response
	{
		return VehicleResource::collection(
			request()->user()->vehicles()
				->whereNull('deleted_at')
				->with('image', 'papers.images')->get()
		);
	}

	#[OA\Get(
		path: '/api/vehicles/{slug}',
		description: 'Récupère un véhicule spécifique à partir de son slug.',
		summary: 'Obtenir un véhicule spécifique',
		tags: ['Véhicules'],
		parameters: [
			new OA\Parameter(
				name: 'slug',
				description: 'Slug du véhicule',
				in: 'path',
				required: true,
				schema: new OA\Schema(type: 'string', example: 'vehicule-abc123')
			)
		],
		responses: [
			new OA\Response(
				response: 200,
				description: 'Véhicule récupéré avec succès',
				content: new OA\JsonContent(ref: '#/components/schemas/VehicleResource')
			),
			new OA\Response(
				response: 404,
				description: 'Véhicule non trouvé'
			),
			new OA\Response(
				response: 500,
				description: 'Erreur interne du serveur'
			)
		]
	)]
	public function get(string $slug): Response|VehicleResource
	{
		if (!$vehicle = Vehicle::query()->firstWhere('slug', $slug))
			return __404();
		return new VehicleResource($vehicle->load('image', 'papers.images'));
	}

	public function destroy(string $slug): Response
	{
		/**
		 * @var Vehicle $vehicle
		 */
		if (!$vehicle = Vehicle::query()->firstWhere('slug', $slug)) {
			return __404();
		}

		$vehicle->papers->each(function (Paper $paper) {
			$paper->images->each(function (Image $image) {
				$this->deleteFile($image->getAttribute('image_path'));
				$image->delete();
			});
			$paper->delete();
		});

		$this->deleteFile($vehicle->getImage()->getAttribute('image_path'));
		$vehicle->delete();
		return __200();
	}

	#[OA\Post(
		path: '/vehicles/{slug}/image',
		operationId: 'saveVehicleImage',
		summary: 'Enregistrer une image pour un véhicule',
		requestBody: new OA\RequestBody(
			required: true,
			content: new OA\MediaType(
				mediaType: 'multipart/form-data',
				schema: new OA\Schema(
					required: ['image'],
					properties: [
						new OA\Property(
							property: 'image',
							type: 'string',
							format: 'binary'
						)
					],
					type: 'object'
				)
			)
		),
		parameters: [
			new OA\Parameter(
				name: 'slug',
				in: 'path',
				required: true,
				schema: new OA\Schema(type: 'string')
			)
		],
		responses: [
			new OA\Response(
				response: 200,
				description: 'Image enregistrée avec succès',
				content: new OA\JsonContent(ref: '#/components/schemas/ImageResource')
			),
			new OA\Response(
				response: 404,
				description: 'Véhicule introuvable'
			),
			new OA\Response(
				response: 422,
				description: 'Erreur de validation'
			)
		]
	)]
	public function saveImage(Request $request, string $slug): Response|ImageResource
	{
		$validator = validator($request->all(), [
			'image' => ['nullable', 'image', 'max:5120']
		]);

		/**
		 * @var Vehicle $vehicle
		 */
		if (!$vehicle = Vehicle::query()->firstWhere('slug', $slug)) {
			return __404();
		}

		if ($validator->fails()) {
			return __422($validator->errors()->first());
		}

		if ($vehicle->image()->exists()) {
			$vehicle->image()->update([
				'image_path' => $this->updateFile($request, 'image', self::IMAGE_FOLDER, $vehicle->image->image_path)
			]);
		} else {
			$vehicle->image()->create([
				'image_path' => $this->storeFile($request, "image", self::IMAGE_FOLDER)
			]);
		}

		return new ImageResource($vehicle->image()->first());
	}
}
