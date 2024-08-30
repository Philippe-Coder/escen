<?php

namespace App\Http\Controllers;

use App\Enums\DemandeStatutEnum;
use App\Models\Trajet;
use Illuminate\Http\Response;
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
					->get()
			);
	}

	public function show(Trajet $trajet): View
	{    
		$trajet->loadCount(['reservations as accepted_reservations_count' => function ($query) {
			$query->where('status', DemandeStatutEnum::ACCEPTED);
		}]);



		$passagersAcceptes = $trajet->getParticipants(); 	
        // Passer les passagers acceptés à la vue
        return view('trips.show', [
            'trajet' => $trajet,
            'passagersAcceptes' => $passagersAcceptes,
        ]);

	}
}
