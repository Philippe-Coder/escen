<?php

namespace App\Http\Controllers;

use App\Enums\DemandeStatutEnum;
use App\Http\Requests\SearchInDateIntervalRequest;
use App\Models\Scopes\UserChurchDataOnly;
use App\Models\Trajet;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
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

		$query = Trajet::query()
			->with('initiator:id,lastname,firstname')  // Charger les informations de l'initiateur du trajet
			->with('activity:id,name,date')  // Charger les informations de l'activité associée
			->with('activity.image:imageable_type,imageable_id,image_path')  // Charger les informations de l'activité associée
			->with('vehicle:id,type,brand,model,immatriculation')  // Charger les informations du véhicule associé
			->orderByDesc('created_at') // Trier les trajets par date de création décroissante
			->paginate(15);

		return view('trips.index')
			->with(
				'trajets',
				$query
			)
			->with('start', today())  // Date de début par défaut pour la recherche
			->with('end', today())  // Date de fin par défaut pour la recherche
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
		$trajet->setAttribute('accepted_reservations', $trajet->reservations()->where('status', DemandeStatutEnum::ACCEPTED)->count());

		// Récupérer la liste des passagers acceptés pour le trajet
		$passagersAcceptes = $trajet->participants()->with(['appliquant' => fn($builder) => $builder->withoutGlobalScope(UserChurchDataOnly::class)])->get();

		// Passer les informations du trajet et des passagers acceptés à la vue
		return view('trips.show', [
			'trajet' => $trajet,
			'passagersAcceptes' => $passagersAcceptes,
		]);
	}
	
	/**
	 * Affiche la page de suivi en temps réel d'un trajet.
	 *
	 * @param Trajet $trajet Le trajet à suivre.
	 * @return View La vue de suivi en temps réel.
	 */
	public function tracking(Trajet $trajet): View
	{
		// Vérifier que l'utilisateur est autorisé à voir ce trajet
		$user = Auth::user();
		$isDriver = $user->id === $trajet->user_id;
		$isPassenger = $trajet->passengers()->where('user_id', $user->id)->exists();
		
		if (!$isDriver && !$isPassenger && !$user->hasRole('admin')) {
			abort(403, 'Vous n\'êtes pas autorisé à suivre ce trajet.');
		}
		
		// Charger les relations nécessaires
		$trajet->load([
			'initiator:id,firstname,lastname,phone,email,avatar_url',
			'vehicle:id,brand,model,color,license_plate,seats',
			'passengers' => function($query) {
				$query->select(['users.id', 'firstname', 'lastname', 'phone', 'avatar_url']);
			},
			'passengers.pivot' => function($query) {
				$query->select(['trajet_user.id', 'trajet_id', 'user_id', 'pickup_location', 'status']);
			},
			'waypoints' => function($query) {
				$query->orderBy('order');
			},
			'waypoints.location',
			'startLocation',
			'endLocation'
		]);
		
		// Ajouter l'URL de l'avatar par défaut si nécessaire
		if ($trajet->initiator && !$trajet->initiator->avatar_url) {
			$trajet->initiator->avatar_url = asset('images/default-avatar.png');
		}
		
		$trajet->passengers->each(function($passenger) {
			if (!$passenger->avatar_url) {
				$passenger->avatar_url = asset('images/default-avatar.png');
			}
		});
		
		return view('trips.tracking', compact('trajet', 'isDriver'));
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
			->with('activity.image:imageable_type,imageable_id,image_path')  // Charger les informations de l'activité associée
			->with('vehicle:id,type,brand,model,immatriculation');

		// Appliquer les filtres de date
		$query->when($request->input('start'), fn(Builder $builder) => $builder->whereDate($dateColumn, '>=', $request->date('start')));
		$query->when($request->input("end"), fn(Builder $builder) => $builder->whereDate($dateColumn, '<=', $request->date('end')));

		// Appliquer l'ordre de tri en fonction de la direction choisie
		$query->when(
			$request->input('direction') === 'asc',
			fn(Builder $builder) => $builder->orderBy($dateColumn),
			fn(Builder $builder) => $builder->orderByDesc($dateColumn)
		);

		// Retourner la vue avec les résultats de recherche
		return view('trips.index')->with('trajets', $query->paginate(15))
			->with('start', $request->date('start'))  // Passer la date de début à la vue
			->with('end', $request->date('end'))  // Passer la date de début à la vue
			->with('direction', $request->input('direction'));  // Passer la direction de tri à la vue
	}
}
