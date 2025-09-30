<?php

namespace App\Http\Controllers\Api;

use App\Events\DriverLocationUpdated;
use App\Http\Controllers\Controller;
use App\Models\Trajet;
use App\Models\TrajetPosition;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class TripTrackingController extends Controller
{
    /**
     * Mettre à jour la position du conducteur pour un trajet
     *
     * @param Request $request
     * @param Trajet $trajet
     * @return \Illuminate\Http\JsonResponse
     */
    public function updateDriverPosition(Request $request, Trajet $trajet)
    {
        $request->validate([
            'latitude' => 'required|numeric|between:-90,90',
            'longitude' => 'required|numeric|between:-180,180',
            'heading' => 'nullable|numeric|between:0,360',
            'speed' => 'nullable|numeric|min:0',
            'accuracy' => 'nullable|numeric|min:0',
            'timestamp' => 'nullable|integer',
        ]);

        try {
            DB::beginTransaction();

            // Mettre à jour la position du conducteur
            $trajet->update([
                'driver_latitude' => $request->latitude,
                'driver_longitude' => $request->longitude,
                'driver_heading' => $request->heading ?? $trajet->driver_heading,
                'driver_speed' => $request->speed ?? $trajet->driver_speed,
                'driver_location_updated_at' => now(),
            ]);

            // Enregistrer l'historique des positions
            $trajet->positions()->create([
                'latitude' => $request->latitude,
                'longitude' => $request->longitude,
                'heading' => $request->heading,
                'speed' => $request->speed,
                'accuracy' => $request->accuracy,
                'recorded_at' => $request->timestamp ? now()->setTimestamp($request->timestamp / 1000) : now(),
            ]);

            // Diffuser la mise à jour de position en temps réel
            broadcast(new DriverLocationUpdated($trajet, [
                'lat' => (float) $request->latitude,
                'lng' => (float) $request->longitude,
                'heading' => $request->heading ? (float) $request->heading : null,
                'speed' => $request->speed ? (float) $request->speed : null,
                'accuracy' => $request->accuracy ? (float) $request->accuracy : null,
                'timestamp' => $request->timestamp ?? now()->getTimestamp() * 1000,
            ]))->toOthers();

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Position du conducteur mise à jour avec succès',
                'data' => [
                    'position' => [
                        'lat' => (float) $request->latitude,
                        'lng' => (float) $request->longitude,
                        'heading' => $request->heading ? (float) $request->heading : null,
                        'speed' => $request->speed ? (float) $request->speed : null,
                        'accuracy' => $request->accuracy ? (float) $request->accuracy : null,
                        'timestamp' => $request->timestamp ?? now()->getTimestamp() * 1000,
                    ]
                ]
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Erreur lors de la mise à jour de la position du conducteur: ' . $e->getMessage());
            
            return response()->json([
                'success' => false,
                'message' => 'Une erreur est survenue lors de la mise à jour de la position',
                'error' => config('app.debug') ? $e->getMessage() : null,
            ], 500);
        }
    }

    /**
     * Obtenir la position actuelle du conducteur pour un trajet
     *
     * @param Trajet $trajet
     * @return \Illuminate\Http\JsonResponse
     */
    public function getDriverPosition(Trajet $trajet)
    {
        if (!$trajet->driver_latitude || !$trajet->driver_longitude) {
            return response()->json([
                'success' => false,
                'message' => 'Aucune position enregistrée pour ce trajet',
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => [
                'position' => [
                    'lat' => (float) $trajet->driver_latitude,
                    'lng' => (float) $trajet->driver_longitude,
                    'heading' => $trajet->driver_heading ? (float) $trajet->driver_heading : null,
                    'speed' => $trajet->driver_speed ? (float) $trajet->driver_speed : null,
                    'updated_at' => $trajet->driver_location_updated_at ? $trajet->driver_location_updated_at->toIso8601String() : null,
                ],
                'trip' => [
                    'id' => $trajet->id,
                    'status' => $trajet->status->value,
                    'started_at' => $trajet->started_at ? $trajet->started_at->toIso8601String() : null,
                    'paused_at' => $trajet->paused_at ? $trajet->paused_at->toIso8601String() : null,
                    'resumed_at' => $trajet->resumed_at ? $trajet->resumed_at->toIso8601String() : null,
                    'ended_at' => $trajet->ended_at ? $trajet->ended_at->toIso8601String() : null,
                ]
            ],
        ]);
    }
    
    /**
     * Obtenir l'historique des positions pour un trajet
     *
     * @param Trajet $trajet
     * @return \Illuminate\Http\JsonResponse
     */
    public function getPositionHistory(Trajet $trajet)
    {
        $positions = $trajet->positions()
            ->select(['latitude', 'longitude', 'heading', 'speed', 'accuracy', 'recorded_at'])
            ->orderBy('recorded_at', 'asc')
            ->get()
            ->map(function ($position) {
                return [
                    'lat' => (float) $position->latitude,
                    'lng' => (float) $position->longitude,
                    'heading' => $position->heading ? (float) $position->heading : null,
                    'speed' => $position->speed ? (float) $position->speed : null,
                    'accuracy' => $position->accuracy ? (float) $position->accuracy : null,
                    'timestamp' => $position->recorded_at->getTimestamp() * 1000,
                    'recorded_at' => $position->recorded_at->toIso8601String(),
                ];
            });

        return response()->json([
            'success' => true,
            'data' => [
                'trip_id' => $trajet->id,
                'positions' => $positions,
                'count' => $positions->count(),
            ],
        ]);
    }
}