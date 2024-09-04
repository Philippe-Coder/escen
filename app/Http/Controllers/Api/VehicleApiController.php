<?php

namespace App\Http\Controllers\Api;

use App\Enums\{PaperEnum, TypeImageEnum, TypeVehicleEnum, VehicleValidationStatutEnum};
use App\Http\Controllers\Controller;
use App\Http\Requests\Api\VehicleApiRequest;
use App\Http\Resources\VehicleResource;
use App\Jobs\NewVehicleToValidateNotificationJob;
use App\Models\{Paper, Vehicle};
use App\Traits\File\FileManagementTrait;
use Illuminate\Http\{Request, Resources\Json\AnonymousResourceCollection, Response};
use Illuminate\Support\Str;
use Throwable;

/**
 * @OA\Schema(
 *     schema="Vehicle",
 *     type="object",
 *     title="Véhicule",
 *     description="Schéma représentant un véhicule",
 *     @OA\Property(property="id", type="integer", description="Identifiant unique du véhicule", example=1),
 *     @OA\Property(property="brand", type="string", description="Marque du véhicule", example="Toyota"),
 *     @OA\Property(property="model", type="string", description="Modèle du véhicule", example="Corolla"),
 *     @OA\Property(property="immatriculation", type="string", description="Numéro d'immatriculation du véhicule", example="AB-123-CD"),
 *     @OA\Property(property="color", type="string", description="Couleur du véhicule", example="Noir"),
 *     @OA\Property(property="user_id", type="integer", description="Identifiant de l'utilisateur associé", example=2),
 *     @OA\Property(property="type", type="string", description="Type du véhicule", example="SUV"),
 *     @OA\Property(
 *         property="images",
 *         type="array",
 *         description="Liste des images associées au véhicule",
 *         @OA\Items(ref="#/components/schemas/Image")
 *     ),
 *     @OA\Property(property="created_at", type="string", format="date-time", description="Date de création du véhicule", example="2024-08-21T14:30:00Z")
 * )
 */

/**
 * Contrôleur pour la gestion des véhicules via l'API.
 *
 * Ce contrôleur permet de gérer les opérations liées aux véhicules, telles que
 * la création d'un nouveau véhicule et l'ajout d'images associées.
 */
class VehicleApiController extends Controller
{

	use FileManagementTrait;

	// Constante définissant le dossier où les papiers des véhicules seront stockés
	private const FOLDER = 'vehicle_papers';

	/**
	 * @OA\Post(
	 *     path="/api/vehicles/store",
	 *     tags={"Véhicules"},
	 *     summary="Créer un nouveau véhicule",
	 *     description="Cette méthode permet de créer un nouveau véhicule et d'associer des images.",
	 *     @OA\RequestBody(
	 *         required=true,
	 *         @OA\JsonContent(ref="#/components/schemas/VehicleResource")
	 *     ),
	 *     @OA\Response(
	 *         response=201,
	 *         description="Véhicule créé avec succès",
	 *         @OA\JsonContent(ref="#/components/schemas/VehicleResource")
	 *     ),
	 *     @OA\Response(
	 *         response=422,
	 *         description="Données de validation incorrectes"
	 *     ),
	 *     @OA\Response(
	 *         response=500,
	 *         description="Erreur du serveur"
	 *     )
	 * )
	 */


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
		$validator = VehicleApiRequest::validate();
		// Si la validation échoue, retourne une réponse d'erreur 422
		if ($validator->fails()) {
			return __422($validator->errors()->first());
		}
//			dd($request->all('tvmIssueDate'));
		try {
			/**
			 * @var Vehicle $vehicle
			 */
			// Crée un nouveau véhicule dans la base de données avec les données fournies
			$vehicle = Vehicle::query()->create([
				'brand' => $request->input('brand'),
				'model' => $request->input('model'),
				'immatriculation' => $request->input('immatriculation'),
				'color' => $request->input('color'),
				'user_id' => ($user = $request->user())->id,
				'type' => $request->enum('type', TypeVehicleEnum::class),
				'places' => $request->input('places'),
				'status' => VehicleValidationStatutEnum::PENDING
			]);

			$fullName = Str::slug($request->user()->getFullName(), '_');

			$vehicle->image()->create([
				'image_path' => $this->storeFile(
					$request,
					'image',
					self::FOLDER,
					$fullName . '_image'
				)
			]);

			/**
			 * @var Paper $tvm
			 */
			$tvm = $vehicle->tvm()->create([
				'type' => PaperEnum::TVM,
				'issue_date' => $request->date('tvmIssueDate'),
				'expiration_date' => $request->date('tvmExpirationDate'),
				'reference' => $request->input('tvmReference'),
			]);

			$tvm->images()->createMany([
				[
					'image_path' => $this->storeFile(
						$request,
						($type = TypeImageEnum::TVM_RECTO)->camelLowerName(),
						self::FOLDER,
						$fullName . '_' . $type->slugged()
					),
					'image_type' => $type,
				],
				[
					'image_path' => $this->storeFile(
						$request,
						($type = TypeImageEnum::TVM_VERSO)->camelLowerName(),
						self::FOLDER,
						$fullName . '_' . $type->slugged()
					),
					'image_type' => $type,
				]
			]);

			/**
			 * @var Paper $assurance
			 */
			$assurance = $vehicle->assurance()->create([
				'type' => PaperEnum::ASSURANCE,
				'issue_date' => $request->date('assuranceIssueDate'),
				'expiration_date' => $request->date('assuranceExpirationDate'),
				'reference' => $request->input('assuranceReference'),
			]);

			$assurance->images()->createMany([
				[
					'image_path' => $this->storeFile(
						$request,
						($type = TypeImageEnum::ASSURANCE_RECTO)->camelLowerName(),
						self::FOLDER,
						$fullName . '_' . $type->slugged()
					),
					'image_type' => $type,
				], [
					'image_path' => $this->storeFile(
						$request,
						($type = TypeImageEnum::ASSURANCE_VERSO)->camelLowerName(),
						self::FOLDER,
						$fullName . '_' . $type->slugged()
					),
					'image_type' => $type,
				]
			]);

			/**
			 * @var Paper $carteGrise
			 */
			$carteGrise = $vehicle->carteGrise()->create([
				'type' => PaperEnum::CARTE_GRISE,
//				'issue_date' => $request->date('carteGriseIssueDate'),
//				'expiration_date' => $request->date('carteGriseExpirationDate'),
				'reference' => $request->input('carteGriseReference'),
			]);

			$carteGrise->images()->createMany([
				[
					'image_path' => $this->storeFile(
						$request,
						($type = TypeImageEnum::CARTE_GRISE_RECTO)->camelLowerName(),
						self::FOLDER,
						$fullName . '_' . $type->slugged()
					),
					'image_type' => $type,
				],
				[
					'image_path' => $this->storeFile(
						$request,
						($type = TypeImageEnum::CARTE_GRISE_VERSO)->camelLowerName(),
						self::FOLDER,
						$fullName . '_' . $type->slugged()
					),
					'image_type' => $type,
				]
			]);

		} catch (Throwable $exception) {
			// En cas d'exception, retourne une réponse d'erreur 500
			return __500($exception->getMessage());
		}

		NewVehicleToValidateNotificationJob::dispatchAfterResponse(
			$user,
			$vehicle->getAttribute('slug'),
			$user->church_id
		);
		// Retourne une ressource VehicleResource contenant le véhicule avec ses images chargées
		return new VehicleResource($vehicle->load('image', 'papers.image'));
	}

	/**
	 * @OA\Get(
	 *     path="/api/vehicles/index",
	 *     tags={"Véhicules"},
	 *     summary="Obtenir la liste des véhicules de l'utilisateur",
	 *     description="Retourne la liste des véhicules associés à l'utilisateur authentifié.",
	 *     @OA\Response(
	 *         response=200,
	 *         description="Liste des véhicules récupérée avec succès",
	 *         @OA\JsonContent(
	 *             type="array",
	 *             @OA\Items(ref="#/components/schemas/VehicleResource")
	 *         )
	 *     )
	 * )
	 */


	public function index(): AnonymousResourceCollection
	{
		return VehicleResource::collection(request()->user()->vehicles()->with('image', 'papers.image')->get());
	}

	/**
	 * @OA\Get(
	 *     path="/api/vehicles/{slug}",
	 *     tags={"Véhicules"},
	 *     summary="Obtenir un véhicule spécifique",
	 *     description="Récupère un véhicule spécifique à partir de son slug.",
	 *     @OA\Parameter(
	 *         name="slug",
	 *         in="path",
	 *         required=true,
	 *         description="Slug du véhicule",
	 *         @OA\Schema(type="string")
	 *     ),
	 *     @OA\Response(
	 *         response=200,
	 *         description="Véhicule récupéré avec succès",
	 *         @OA\JsonContent(ref="#/components/schemas/VehicleResource")
	 *     ),
	 *     @OA\Response(
	 *         response=404,
	 *         description="Véhicule non trouvé"
	 *     )
	 * )
	 */

	public function get(string $slug): Response|VehicleResource
	{
		if (!$vehicle = Vehicle::query()->firstWhere('slug', $slug))
			return __404();
		return new VehicleResource($vehicle->load('image', 'papers.image'));
	}

	public function destroy(string $slug): Response
	{
		/**
		 * @var Vehicle $vehicle
		 */
		if (!$vehicle = Vehicle::query()->firstWhere('slug', $slug)) {
			return __404();
		}
		if ($vehicle->trajets->isNotEmpty())
			return __422(getSentence('non-deletable-resource'));

		foreach ($vehicle->papers as $paper) {
			$this->deleteFile(($image = $paper->image)->getAttribute('image_path'));
			$image->delete();
			$paper->delete();
		}

		$this->deleteFile(($image = $vehicle->getImage())->getAttribute('image_path'));

//		$vehicle->papers()->delete();
		$image->delete();
		$vehicle->delete();
		return __200();
	}
}
