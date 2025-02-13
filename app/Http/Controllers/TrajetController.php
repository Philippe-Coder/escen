<?php

namespace App\Http\Controllers;

use App\Enums\DemandeStatutEnum;
use App\Http\Requests\SearchInDateIntervalRequest;
use App\Models\Trajet;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\View\View;

/**
 * Contrôleur pour la gestion des trajets.
 */
class TrajetController extends Controller
{
	/**
	 * Affiche la liste des trajets avec leurs détails associés.
	 *
	 * @return View La vue de la liste des trajets.
	 */
	public function index(): View
	{
		$trajets = Trajet::query()
			->with('initiator:id,lastname,firstname')  // Charger les informations de l'initiateur du trajet
			->with('activity:id,name,date')  // Charger les informations de l'activité associée
			->with('vehicle:id,type,brand,model')  // Charger les informations du véhicule associé
			->orderByDesc('created_at');

		$trajets = addWithClause($trajets, "reservations", ["status", DemandeStatutEnum::ACCEPTED]);

		// Todo Rétablir les relations
		return view('trips.index')
			->with(
				'trajets',
				$trajets->get()
			/*Trajet::query()
				->with('initiator:id,lastname,firstname')  // Charger les informations de l'initiateur du trajet
				->with('activity:id,name,date')  // Charger les informations de l'activité associée
				->with('vehicle:id,type,brand,model')  // Charger les informations du véhicule associé
				->with(["reservation" => function ($query) {
					$query->raw(function ($collection) {
						return $collection->aggregate([
							['$match' => ['status' => DemandeStatutEnum::ACCEPTED]],
							['$count' => 'accepted_reservations_count']
						]);
					});
				}])
//					->withCount('reservations')  // Compter le nombre total de réservations
//					->withCount(['reservations as accepted_reservations_count' => fn ($query) => $query->where('status', DemandeStatutEnum::ACCEPTED)])
				->orderByDesc('created_at')  // Trier les trajets par date de création décroissante
				->get()*/
			)
			->with('start', now())  // Date de début par défaut pour la recherche
			->with('end', now())  // Date de fin par défaut pour la recherche
			->with('direction', 'asc');  // Direction de tri par défaut
	}

	/**
	 * Affiche les détails d'un trajet spécifique, y compris les passagers acceptés.
	 *
	 * @param Trajet $trajet Le trajet à afficher.
	 * @return View La vue des détails du trajet.
	 */
	public function show(Trajet $trajet): View
	{
		// Charger le nombre de réservations acceptées pour ce trajet
		$trajet->loadCount(['reservations as accepted_reservations_count' => function ($query) {
			$query->where('status', DemandeStatutEnum::ACCEPTED);
		}]);

		// Récupérer la liste des passagers acceptés pour le trajet
		$passagersAcceptes = $trajet->participants()->with('appliquant')->get();

		// Passer les informations du trajet et des passagers acceptés à la vue
		return view('trips.show', [
			'trajet' => $trajet,
			'passagersAcceptes' => $passagersAcceptes,
		]);
	}

	/**
	 * Recherche les trajets dans un intervalle de dates donné avec des critères optionnels.
	 *
	 * @param SearchInDateIntervalRequest $request La requête de recherche avec les filtres.
	 * @return View La vue des résultats de recherche des trajets.
	 */
	public function search(SearchInDateIntervalRequest $request): View
	{
		$dateColumn = 'departure_time';  // La colonne de date utilisée pour filtrer

		$query = Trajet::query()
			->with('initiator:id,lastname,firstname')  // Charger les informations de l'initiateur du trajet
			->with('activity:id,name,date')  // Charger les informations de l'activité associée
			->with('vehicle:id,type,brand,model')  // Charger les informations du véhicule associé
			->withCount('reservations')  // Compter le nombre total de réservations
			->withCount(['reservations as accepted_reservations_count' => function ($query) {
				// Compter uniquement les réservations acceptées
				$query->where('status', DemandeStatutEnum::ACCEPTED);
			}]);

		// Appliquer les filtres de date
		$query->whereDate($dateColumn, '>=', $request->date('start'));
		$query->whereDate($dateColumn, '<=', $request->date('end'));

		// Appliquer l'ordre de tri en fonction de la direction choisie
		$query->when($request->input('direction') === 'asc', fn(Builder $builder) => $builder->orderBy($dateColumn));
		$query->when($request->input('direction') === 'desc', fn(Builder $builder) => $builder->orderByDesc($dateColumn));

		// Retourner la vue avec les résultats de recherche
		return view('trips.index')->with('trajets', $query->get())
			->with('start', $request->date('start'))  // Passer la date de début à la vue
			->with('direction', $request->input('direction'));  // Passer la direction de tri à la vue
	}
}
