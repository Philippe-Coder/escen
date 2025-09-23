<?php

namespace App\Http\Controllers;

use App\Enums\TypeTrajetEnum;
use App\Enums\TypeVehicleEnum;
use App\Enums\VehicleValidationStatutEnum;
use App\Enums\TripStatutEnum;
use App\Enums\UserValidationStatutEnum;
use App\Models\Scopes\UserChurchDataOnly;
use App\Models\Trajet;
use App\Models\Vehicle;
use App\Models\User;
use App\Models\Activity;
use Carbon\Carbon;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use stdClass;
use Throwable;

class DashboardController extends Controller
{
    public function index(): View
    {
        $vehicles = Vehicle::query()
            ->whereRelation("user", "church_id", auth()->user()->church_id)
            ->with('image')
            ->with('user', fn($builder) => $builder->withoutGlobalScope(UserChurchDataOnly::class))
            ->where('status', VehicleValidationStatutEnum::PENDING)
            ->orderByDesc('validated_at')
            ->limit(5)
            ->get(['brand', 'immatriculation', 'validated_at', 'user_id', 'created_at', 'slug', 'id', 'type'])
            ->groupBy('type');

        $stats = [
            'total_users' => User::count(),
            'users_today' => User::whereDate('created_at', today())->count(),
            'pending_users' => User::where('validation_status', UserValidationStatutEnum::PENDING)->count(),
            'active_users' => User::where('validation_status', UserValidationStatutEnum::ACCEPTED)
                ->where('is_active', true)
                ->count(),
            'last_users' => User::latest()->take(5)->get(),
            'total_trips' => Trajet::count(),
            'trips_today' => Trajet::whereDate('created_at', today())->count(),
            'active_trips' => Trajet::whereIn('status', [TripStatutEnum::IN_PROGRESS, TripStatutEnum::PAUSED])->count(),
            'completed_trips' => Trajet::where('status', TripStatutEnum::ENDED)->count(),
            'total_activities' => Activity::count(),
            'activities_today' => Activity::whereDate('created_at', today())->count(),
            'popular_activities' => Activity::withCount('trajets')
                ->orderBy('trajets_count', 'desc')
                ->take(5)
                ->get(),
            'pending_vehicles' => Vehicle::where('status', VehicleValidationStatutEnum::PENDING)->count(),
            'total_vehicles' => Vehicle::count(),
            'active_vehicles' => Vehicle::where('status', VehicleValidationStatutEnum::ACCEPTED)->count(),
        ];

        return view('dashboard.dashboard', compact('vehicles', 'stats'));
    }

    public function trajets(TypeTrajetEnum $type = null): Response
    {
        try {
            $type = $type ?? TypeTrajetEnum::ONEWAY;

            $trajets = Trajet::query()
                ->with(['initiator:id,lastname,firstname', 'activity:id,name', 'activity.image:image_path'])
                ->orderByDesc('created_at')
                ->where('type', $type)
                ->whereDate('departure_time', today())
                ->limit(5)
                ->get();

            $result = [];
            
            foreach ($trajets as $trajet) {
                $status = (object) [
                    'color' => $trajet->status->getColor(),
                    'label' => $trajet->status->translated()
                ];

                $activity = $trajet->activity;
                $imagePath = optional($activity)->image ? $activity->image->image_path : null;

                $result[] = (object) [
                    'image' => $imagePath ? Storage::url($imagePath) : '',
                    'initiator' => optional($trajet->initiator)->getFullName() ?? '',
                    'activityName' => optional($activity)->name ?? '',
                    'date' => formatDatetimeBasedOnLocale($trajet->created_at),
                    'places' => $trajet->places,
                    'url' => route('trips.show', $trajet),
                    'status' => $status
                ];
            }

            return response()->json([
                'success' => true,
                'data' => $result
            ]);
            
        } catch (Throwable $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }

    public function vehiclesRepartition(): Response
    {
        $data = [];
        
        // Voiture
        $voitureCount = Vehicle::query()
            ->where('type', TypeVehicleEnum::VOITURE)
            ->where('status', VehicleValidationStatutEnum::ACCEPTED)
            ->count();
        $data[TypeVehicleEnum::VOITURE->translated()] = $voitureCount;
        
        // Moto
        $motoCount = Vehicle::query()
            ->where('type', TypeVehicleEnum::MOTO)
            ->where('status', VehicleValidationStatutEnum::ACCEPTED)
            ->count();
        $data[TypeVehicleEnum::MOTO->translated()] = $motoCount;
        
        // Bus
        $busCount = Vehicle::query()
            ->where('type', TypeVehicleEnum::BUS)
            ->where('status', VehicleValidationStatutEnum::ACCEPTED)
            ->count();
        $data[TypeVehicleEnum::BUS->translated()] = $busCount;
        
        // Tricycle
        $tricycleCount = Vehicle::query()
            ->where('type', TypeVehicleEnum::TRICYCLE)
            ->where('status', VehicleValidationStatutEnum::ACCEPTED)
            ->count();
        $data[TypeVehicleEnum::TRICYCLE->translated()] = $tricycleCount;

        return response()->json([
            'success' => true,
            'data' => $data
        ]);
    }
}
