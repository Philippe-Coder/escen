<?php

namespace App\Http\Controllers;

use App\Models\Trajet;
use Illuminate\Http\Response;
use Illuminate\View\View;

class TrajetController extends Controller
{

	public function index(): View
	{
		return view('trips.index')
			->with('trajets', Trajet::query()
				->with('initiator:id,lastname,firstname')
				->with('activity:id,name,date')
				->with('vehicle:id,type,brand,model')
				->withCount('reservations')
//				->whereDate('created_at', today())
				->get()
			);
	}

	public function show(Trajet $trajet): View
	{
		return view('trips.show', compact('trajet'));
	}
}
