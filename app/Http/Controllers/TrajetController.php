<?php

namespace App\Http\Controllers;

use App\Enums\DemandeStatutEnum;
use App\Http\Requests\SearchInDateIntervalRequest;
use App\Models\Trajet;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\View\View;

class TrajetController extends Controller
{

	public function index(): View
	{
		return view('trips.index')
			->with(
				'trajets',
				Trajet::query()
					->with('initiator:id,lastname,firstname')
					->with('activity:id,name,date')
					->with('vehicle:id,type,brand,model')
					->withCount('reservations')
					->withCount(['reservations as accepted_reservations_count' => function ($query) {
						$query->where('status', DemandeStatutEnum::ACCEPTED);
					}])
					//				->whereDate('created_at', today())
					->orderByDesc('created_at')
					->get()
			)
			->with('start', now())
			->with('end', now())
			->with('direction', 'asc');
	}

	public function show(Trajet $trajet): View
	{
		$trajet->loadCount(['reservations as accepted_reservations_count' => function ($query) {
			$query->where('status', DemandeStatutEnum::ACCEPTED);
		}]);

		$passagersAcceptes = $trajet->participants()->with('appliquant')->get();

		// Passer les passagers acceptés à la vue
		return view('trips.show', [
			'trajet' => $trajet,
			'passagersAcceptes' => $passagersAcceptes,
		]);
	}

	public function search(SearchInDateIntervalRequest $request): View
	{
		$dateColumn = "departure_time";

		$query = Trajet::query()
			->with('initiator:id,lastname,firstname')
			->with('activity:id,name,date')
			->with('vehicle:id,type,brand,model')
			->withCount('reservations')
			->withCount(['reservations as accepted_reservations_count' => function ($query) {
				$query->where('status', DemandeStatutEnum::ACCEPTED);
			}]);

		$query->whereDate($dateColumn, '>=', $request->date('start'));
		$query->whereDate($dateColumn, '<=', $request->date('end'));

		$query->when($request->input('direction') === 'asc', fn(Builder $builder) => $builder->orderBy($dateColumn));
		$query->when($request->input('direction') === 'desc', fn(Builder $builder) => $builder->orderByDesc($dateColumn));

		return view('trips.index')->with('trajets', $query->get())
			->with('start', $request->date('start'))
			->with('start', $request->date('start'))
			->with('direction', $request->input('direction'));
	}
}
