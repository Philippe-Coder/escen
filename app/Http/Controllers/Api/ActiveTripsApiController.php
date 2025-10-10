<?php

namespace App\Http\Controllers\Api;

use App\Enums\TripStatutEnum;
use App\Http\Controllers\Controller;
use App\Models\Trajet;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

class ActiveTripsApiController extends Controller
{
    /**
     * Récupère tous les trajets actifs avec leurs positions GPS
     * pour l'affichage sur la carte du dashboard
     *
     * @return JsonResponse
     */
    public function index(): JsonResponse
    {
        try {
            $activeTrips = Trajet::whereIn('status', [
                TripStatutEnum::IN_PROGRESS,
                TripStatutEnum::PAUSED
            ])
            ->whereNotNull('driver_latitude')
            ->whereNotNull('driver_longitude')
            ->with([
                'initiator:_id,firstname,lastname,avatar',
                'activity:_id,name',
                'vehicle:_id,brand,model,color,type'
            ])
            ->get()
            ->map(function ($trajet) {
                return [
                    'id' => $trajet->id,
                    'status' => $trajet->status->value,
                    'status_label' => $trajet->status->translated(),
                    'position' => [
                        'lat' => (float) $trajet->driver_latitude,
                        'lng' => (float) $trajet->driver_longitude,
                        'heading' => $trajet->driver_heading ? (float) $trajet->driver_heading : null,
                        'speed' => $trajet->driver_speed ? (float) $trajet->driver_speed : null,
                        'updated_at' => $trajet->driver_location_updated_at ? 
                            $trajet->driver_location_updated_at->toIso8601String() : null,
                    ],
                    'driver' => [
                        'name' => $trajet->initiator ? 
                            $trajet->initiator->firstname . ' ' . $trajet->initiator->lastname : 
                            'Conducteur inconnu',
                        'avatar' => $trajet->initiator && $trajet->initiator->avatar ? 
                            Storage::url($trajet->initiator->avatar) : null,
                    ],
                    'activity' => [
                        'name' => $trajet->activity ? $trajet->activity->name : 'Activité inconnue',
                    ],
                    'vehicle' => $trajet->vehicle ? [
                        'brand' => $trajet->vehicle->brand,
                        'model' => $trajet->vehicle->model,
                        'color' => $trajet->vehicle->color,
                        'type' => $trajet->vehicle->type,
                    ] : null,
                    'started_at' => $trajet->started_at ? $trajet->started_at->toIso8601String() : null,
                    'paused_at' => $trajet->paused_at ? $trajet->paused_at->toIso8601String() : null,
                ];
            });

            return response()->json([
                'success' => true,
                'message' => 'Trajets actifs récupérés avec succès',
                'data' => $activeTrips,
                'count' => $activeTrips->count(),
                'timestamp' => now()->toIso8601String(),
            ]);

        } catch (\Exception $e) {
            Log::error('Erreur lors de la récupération des trajets actifs: ' . $e->getMessage());
            
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la récupération des trajets actifs',
                'error' => config('app.debug') ? $e->getMessage() : null,
            ], 500);
        }
    }

    /**
     * Récupère un trajet actif spécifique avec sa position
     *
     * @param Trajet $trajet
     * @return JsonResponse
     */
    public function show(Trajet $trajet): JsonResponse
    {
        try {
            // Vérifier que le trajet est actif
            if (!in_array($trajet->status, [TripStatutEnum::IN_PROGRESS, TripStatutEnum::PAUSED])) {
                return response()->json([
                    'success' => false,
                    'message' => 'Ce trajet n\'est pas actif',
                ], 404);
            }

            // Vérifier qu'il a une position
            if (!$trajet->driver_latitude || !$trajet->driver_longitude) {
                return response()->json([
                    'success' => false,
                    'message' => 'Aucune position GPS disponible pour ce trajet',
                ], 404);
            }

            $trajet->load([
                'initiator:_id,firstname,lastname,avatar',
                'activity:_id,name',
                'vehicle:_id,brand,model,color,type'
            ]);

            $data = [
                'id' => $trajet->id,
                'status' => $trajet->status->value,
                'status_label' => $trajet->status->translated(),
                'position' => [
                    'lat' => (float) $trajet->driver_latitude,
                    'lng' => (float) $trajet->driver_longitude,
                    'heading' => $trajet->driver_heading ? (float) $trajet->driver_heading : null,
                    'speed' => $trajet->driver_speed ? (float) $trajet->driver_speed : null,
                    'updated_at' => $trajet->driver_location_updated_at ? 
                        $trajet->driver_location_updated_at->toIso8601String() : null,
                ],
                'driver' => [
                    'name' => $trajet->initiator ? 
                        $trajet->initiator->firstname . ' ' . $trajet->initiator->lastname : 
                        'Conducteur inconnu',
                    'avatar' => $trajet->initiator && $trajet->initiator->avatar ? 
                        Storage::url($trajet->initiator->avatar) : null,
                ],
                'activity' => [
                    'name' => $trajet->activity ? $trajet->activity->name : 'Activité inconnue',
                ],
                'vehicle' => $trajet->vehicle ? [
                    'brand' => $trajet->vehicle->brand,
                    'model' => $trajet->vehicle->model,
                    'color' => $trajet->vehicle->color,
                    'type' => $trajet->vehicle->type,
                ] : null,
                'started_at' => $trajet->started_at ? $trajet->started_at->toIso8601String() : null,
                'paused_at' => $trajet->paused_at ? $trajet->paused_at->toIso8601String() : null,
            ];

            return response()->json([
                'success' => true,
                'message' => 'Trajet actif récupéré avec succès',
                'data' => $data,
                'timestamp' => now()->toIso8601String(),
            ]);

        } catch (\Exception $e) {
            Log::error('Erreur lors de la récupération du trajet actif: ' . $e->getMessage());
            
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la récupération du trajet actif',
                'error' => config('app.debug') ? $e->getMessage() : null,
            ], 500);
        }
    }
}
