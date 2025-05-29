<?php

namespace App\Http\Controllers;

use App\Enums\TypeTrajetEnum;
use App\Enums\TypeVehicleEnum;
use App\Enums\VehicleValidationStatutEnum;
use App\Models\Scopes\UserChurchDataOnly;
use App\Models\Trajet;
use App\Models\Vehicle;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use stdClass;
use Throwable;

/**
 * Contrôleur responsable de la gestion du tableau de bord.
 */
class DashboardController extends Controller
{
	/**
	 * Affiche le tableau de bord avec une liste de véhicules en attente de validation.
	 *
	 * @return View La vue du tableau de bord avec les véhicules.
	 */
	public function index(): View
	{
		// Récupère les véhicules avec leur image et utilisateur, en filtrant ceux dont le statut est 'PENDING'
		$vehicles = Vehicle::query()
			->whereRelation("user", "church_id", auth()->user()->church_id)
			->with('image') // Charge l'image associée à chaque véhicule
//			->with('user') // Charge l'utilisateur associé à chaque véhicule
			->with('user', fn($builder) => $builder->withoutGlobalScope(UserChurchDataOnly::class)) // Charge l'utilisateur associé à chaque véhicule
			->where('status', VehicleValidationStatutEnum::PENDING) // Filtre les véhicules en attente de validation
			->orderByDesc('validated_at') // Trie par date de validation, de la plus récente à la plus ancienne
			->limit(5) // Limite les résultats aux 5 premiers
			->get(['brand', 'immatriculation', 'validated_at', 'user_id', 'created_at', 'slug', 'id', 'type']) // Sélectionne les champs nécessaires
			->groupBy('type'); // Groupe les véhicules par type

//		dd($vehicles->get('Bus'));

		return view('dashboard.dashboard')->with('vehicles', $vehicles); // Retourne la vue du tableau de bord avec les véhicules
	}

	/**
	 * Récupère les trajets en fonction de leur type.
	 *
	 * @param TypeTrajetEnum $type Le type de trajet (par défaut : ONEWAY).
	 * @return Response La réponse avec les trajets récupérés ou une erreur.
	 */
	public function trajets(TypeTrajetEnum $type = TypeTrajetEnum::ONEWAY): Response
	{
		try {
			// Récupère les trajets avec des réservations comptées et les données associées
			$data = Trajet::query()
				->with('initiator:id,lastname,firstname') // Charge l'initiateur du trajet
				->with('activity:id,name', 'activity.image:image_path') // Charge l'activité et son image
				->orderByDesc('created_at') // Trie par date de création, de la plus récente à la plus ancienne
				->where('type', $type) // Filtre par type de trajet
				->whereDate('departure_time', today())
				->limit(5) // Limite les résultats aux 5 premiers
				->get()
				->map(function (Trajet $trajet) { // Pour chaque trajet récupéré
					$data = new stdClass();
					$status = new stdClass();

					$status->color = $trajet->status->getColor(); // Récupère la couleur du statut du trajet
					$status->label = $trajet->status->translated(); // Récupère le libellé du statut du trajet

					// Récupère l'URL de l'image associée à l'activité
					$data->image = $trajet->activity->image?->getAttribute('image_path') ? Storage::url($trajet->activity->image->getAttribute('image_path')) : '';
					$data->initiator = $trajet->initiator->getFullName(); // Récupère le nom complet de l'initiateur
					$data->activityName = $trajet->activity->getAttribute('name'); // Récupère le nom de l'activité
					$data->date = formatDatetimeBasedOnLocale($trajet->getAttribute('created_at')); // Formate la date selon la locale
					$data->places = $trajet->getAttribute('places'); // Récupère le nombre de places disponibles
					$data->url = route('trips.show', $trajet); // Récupère l'URL du trajet
					$data->status = $status; // Récupère le statut du trajet
					return $data; // Retourne les données formatées
				})
				->toArray(); // Convertit la collection en tableau
		} catch (Throwable $e) {
			return __500($e->getMessage()); // Retourne une réponse d'erreur 500 en cas d'exception
		}
		return __200(data: [$data]); // Retourne une réponse 200 avec les données des trajets
	}

	public function vehiclesRepartition(): Response
	{
		return __200(data: [
			TypeVehicleEnum::VOITURE->translated() => Vehicle::query()
				->where('type', TypeVehicleEnum::VOITURE)
				->where('status', VehicleValidationStatutEnum::ACCEPTED)
				->count(),

			TypeVehicleEnum::MOTO->translated() => Vehicle::query()
				->where('type', TypeVehicleEnum::MOTO)
				->where('status', VehicleValidationStatutEnum::ACCEPTED)
				->count(),

			TypeVehicleEnum::BUS->translated() => Vehicle::query()
				->where('type', TypeVehicleEnum::BUS)
				->where('status', VehicleValidationStatutEnum::ACCEPTED)
				->count(),

			TypeVehicleEnum::TRICYCLE->translated() => Vehicle::query()
				->where('type', TypeVehicleEnum::TRICYCLE)
				->where('status', VehicleValidationStatutEnum::ACCEPTED)
				->count(),

		], spread: false);
	}
}
