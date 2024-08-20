<?php

namespace App\Http\Controllers\Api;

use App\Enums\{TypeImageEnum, TypeVehicleEnum};
use App\Http\Controllers\Controller;
use App\Http\Requests\Api\VehicleApiRequest;
use App\Http\Resources\VehicleResource;
use App\Models\{Image, Vehicle};
use App\Traits\File\FileManagementTrait;
use Illuminate\Http\{Request, Resources\Json\AnonymousResourceCollection, Response};
use Illuminate\Support\Str;
use Throwable;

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
		// Définit la langue de l'application en fonction de la requête
		setAppLocale();

		// Valide les données de la requête en utilisant VehicleApiRequest
		$validator = VehicleApiRequest::validate();

		// Si la validation échoue, retourne une réponse d'erreur 422
		if ($validator->fails()) {
			return __422($validator->errors()->first());
		}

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
				'user_id' => auth()->id(),
				'type' => $request->enum('type', TypeVehicleEnum::class)
			]);

			// Prépare les images à associer au véhicule
			$images = TypeImageEnum::all()->map(function (TypeImageEnum $enum) use ($request) {
				// Crée un préfixe de nom d'image basé sur le nom complet de l'utilisateur et le type d'image
				$namePrefix = Str::slug($request->user()->getFullName() . '_' . $enum->camelLowerName(), '_');

				// Crée une nouvelle instance d'image avec le chemin du fichier et le type d'image
				return new Image([
					'image_path' => $this->storeFile($request, $enum->camelLowerName(), self::FOLDER, $namePrefix),
					'type' => $enum
				]);
			});

			// Associe les images au véhicule dans la base de données
			$vehicle->images()->createMany($images->toArray());

		} catch (Throwable $exception) {
			// En cas d'exception, retourne une réponse d'erreur 500
			return __500($exception->getMessage());
		}

		// Retourne une ressource VehicleResource contenant le véhicule avec ses images chargées
		return new VehicleResource($vehicle->load('images'));
	}

	public function index(): AnonymousResourceCollection
	{
		return VehicleResource::collection(request()->user()->vehicles);
	}

	public function get(string $slug): Response|VehicleResource
	{
		if (!$vehicle = Vehicle::query()->firstWhere('slug', $slug))
			return __404();
		return new VehicleResource($vehicle->load('images'));
	}
}
