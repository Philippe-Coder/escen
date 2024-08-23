<?php

namespace App\Http\Controllers;

use App\Models\Trajet;
use Illuminate\View\View;

class DashboardController extends Controller
{
	//
	public function __invoke(): View
	{
		return view('dashboard.dashboard')
			->with('trajets', Trajet::query()
				->withCount('reservations')
				->with('initiator:id,lastname,firstname')
				->with('activity:id,name')
				->orderByDesc('created_at')
//				->whereDate('created_at', today())
				->limit(5)
				->get()
			);
	}
}
