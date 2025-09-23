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

/**
 * Contrôleur responsable de la gestion du tableau de bord.
 */
class DashboardController extends Controller
{
    /**
     * Affiche le tableau de bord avec les statistiques et les listes récentes.
     *
     * @return View La vue du tableau de bord avec les statistiques et les listes.
     */
    public function index(): View
    {
        // Récupère les véhicules en attente de validation
        $vehicles = Vehicle::query()
            ->whereRelation("user", "church_id", auth()->user()->church_id)
            ->with('image')
            ->with('user', fn($builder) => $builder->withoutGlobalScope(UserChurchDataOnly::class))
            ->where('status', VehicleValidationStatutEnum::PENDING)
            ->orderByDesc('validated_at')
            ->limit(5)
            ->get(['brand', 'immatriculation', 'validated_at', 'user_id', 'created_at', 'slug', 'id', 'type'])
            ->groupBy('type');

        // Statistiques générales
        $stats = [
            // Utilisateurs
            'total_users' => User::count(),
            'users_today' => User::whereDate('created_at', today())->count(),
            'pending_users' => User::where('validation_status', UserValidationStatutEnum::PENDING)->count(),
            'active_users' => User::where('validation_status', UserValidationStatutEnum::ACCEPTED)
                ->where('is_active', true)
                ->count(),
            'last_users' => User::latest()->take(5)->get(),
            
            // Trajets
            'total_trips' => Trajet::count(),
            'trips_today' => Trajet::whereDate('created_at', today())->count(),
            'active_trips' => Trajet::whereIn('status', [TripStatutEnum::IN_PROGRESS, TripStatutEnum::PAUSED])->count(),
            'completed_trips' => Trajet::where('status', TripStatutEnum::ENDED)->count(),
            
            // Activités
            'total_activities' => Activity::count(),
            'activities_today' => Activity::whereDate('created_at', today())->count(),
            'popular_activities' => Activity::withCount('trajets')
                ->orderBy('trajets_count', 'desc')
                ->take(5)
                ->get(),
                
            // Véhicules
            'pending_vehicles' => Vehicle::where('status', VehicleValidationStatutEnum::PENDING)->count(),
            'total_vehicles' => Vehicle::count(),
            'active_vehicles' => Vehicle::where('status', VehicleValidationStatutEnum::ACCEPTED)->count(),
        ];

        return view('dashboard.dashboard', compact('vehicles', 'stats'));
    }

    /**
     * Récupère les trajets en fonction de leur type.
     *
     * @param TypeTrajetEnum|null $type Le type de trajet (par défaut : ONEWAY).
     * @return Response La réponse avec les trajets récupérés ou une erreur.
     */
    public function trajets(TypeTrajetEnum $type = null): Response
    {
        try {
            // Définit le type par défaut si non spécifié
            $type = $type ?? TypeTrajetEnum::ONEWAY;

            // Requête pour récupérer les trajets
            $query = Trajet::query()
                ->with([
                    'initiator:id,lastname,firstname',
                    'activity:id,name',
                    'activity.image:image_path'
                ])
                ->orderByDesc('created_at')
                ->where('type', $type)
                ->whereDate('departure_time', today())
                ->limit(5);

            $result = [];
            
            // Parcours des trajets pour formater les données
            foreach ($query->get() as $trajet) {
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

    /**
     * Récupère la répartition des véhicules par type.
     *
     * @return Response La réponse JSON contenant le nombre de véhicules par type.
     */
    public function vehiclesRepartition(): Response
    {
        $data = [
            TypeVehicleEnum::VOITURE->translated() => Vehicle::query()
                ->where('type', TypeVehicleEnum::VOITURE)
                ->where('status', VehicleValidationStatutEnum::ACCEPTED)
                ->count(),

            TypeVehicleEnum::MOTO->translated() => Vehicle::query()
                ->where('type', TypeVehicleEnum::MOTO)
                ->where('status', VehicleValidationStatutEnum::ACCEPTED)
                ->count(),

            TypeVehicleEnum::BUS->translated() => Vehicle::query()
                ->where('type', TypeVehicleEnum::BUS)
                ->where('status', VehicleValidationStatutEnum::ACCEPTED)
                ->count(),

            TypeVehicleEnum::TRICYCLE->translated() => Vehicle::query()
                ->where('type', TypeVehicleEnum::TRICYCLE)
                ->where('status', VehicleValidationStatutEnum::ACCEPTED)
                ->count(),
        ];

        return response()->json([
            'success' => true,
            'data' => $data
        ]);
    }
}
