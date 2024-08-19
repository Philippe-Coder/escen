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
        return view('vehicules.unverified')->with('vehicle', Vehicle::query()
            ->whereNull('validated_at')
            ->with('images:type,imageable_id,imageable_type,image_path', 'user')
            ->get());
    }

    public function verified(): View
    {
        return view('vehicules.verified')
            ->with(
                'vehicle',
                Vehicle::query()
                    ->whereNotNull('validated_at')
                    ->with('images:type,imageable_id,imageable_type,image_path', 'user')
                    ->get()
            );
    }
}
