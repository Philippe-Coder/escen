<?php

namespace App\Http\Controllers;

use App\Models\Trajet;
use App\Models\Vehicle;
use Illuminate\View\View;

class DashboardController extends Controller
{
    //
    public function __invoke(): View
    {
        $trajets = Trajet::query()
            ->withCount('reservations')
            ->with('initiator:id,lastname,firstname')
            ->with('activity:id,name')
            ->orderByDesc('created_at')
            ->limit(5)
            ->get();

        $vehicles = Vehicle::query()
            ->whereNotNull('validated_at')
            ->with('images:imageable_id,imageable_type,image_path', 'user:name')
            ->orderByDesc('validated_at')
            ->limit(5)
            ->get(['id', 'brand', 'immatriculation', 'validated_at']);


        return view('dashboard.dashboard')
            ->with('trajets', $trajets)
            ->with('vehicles', $vehicles); // Ajoutez les véhicules validés à la vue

    }
}
