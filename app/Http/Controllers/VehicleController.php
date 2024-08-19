<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Vehicle;
use Illuminate\Http\Request;
use Illuminate\View\View;

class VehicleController extends Controller
{
    public function unverified(): View
    {
        return view('vehicules.unverified')->with('users', Vehicle::query()
            ->whereNull('validated_at')
            ->with('images')
            ->get());
    }

    public function verified(): View
	{
		return view('vehicules.verified')
			->with('users', Vehicle::query()
				->whereNotNull('validated_at')
				->with('images')
				->get()
			);
	}
}
