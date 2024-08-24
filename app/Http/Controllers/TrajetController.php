<?php

namespace App\Http\Controllers;

use App\Models\Trajet;
use Illuminate\View\View;

class TrajetController extends Controller
{

	public function index(): View
	{
		return view('trajets.index')->with('trajets', Trajet::query()->whereDate('created_at', today())->get());
	}
}
