<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Trajet;
use App\Models\TrajetPosition;
use App\Services\TrajetTrackingService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Http\JsonResponse;

class TrajetPositionApiController extends Controller
{
    /**
     * Enregistrer une nouvelle position pour un trajet
     */
    public function store(Request $request, Trajet $trajet, TrajetTrackingService $trackingService): JsonResponse
    {
        // Vérifier que l'utilisateur est bien le conducteur du trajet
        if ($trajet->user_id !== auth()->id()) {
            return response()->json([
                'success' => false,
                'message' => 'Non autorisé'
            ], 403);
        }

        // Valider les données de position
        $validated = $request->validate([
            'latitude' => 'required|numeric|between:-90,90',
            'longitude' => 'required|numeric|between:-180,180',
            'accuracy' => 'nullable|numeric|min:0',
            'speed' => 'nullable|numeric|min:0',
            'heading' => 'nullable|numeric|between:0,360',
            'altitude' => 'nullable|numeric',
            'timestamp' => 'nullable|integer',
            'battery_level' => 'nullable|numeric|between:0,100',
            'is_moving' => 'nullable|boolean'
        ]);

        try {
            // Traiter la position avec le service de suivi
            $position = $trackingService->processNewPosition($validated);
            
            // Diffuser la mise à jour de position aux passagers
            broadcast(new \App\Events\TrajetPositionUpdated($trajet, $position, $trackingService->calculateEta($position)));

            return response()->json([
                'success' => true,
                'message' => 'Position enregistrée avec succès',
                'data' => $position,
                'eta' => $trackingService->calculateEta($position),
                'next_update_in' => $trackingService->getUpdateInterval()
            ]);

        } catch (\Exception $e) {
            Log::error('Erreur lors de l\'enregistrement de la position: ' . $e->getMessage());
            
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de l\'enregistrement de la position',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Récupérer l'historique des positions d'un trajet
     */
    public function index(Trajet $trajet): JsonResponse
    {
        // Vérifier que l'utilisateur a le droit de voir ce trajet
        if (!in_array(auth()->id(), [$trajet->user_id, ...$trajet->participants->pluck('id')->toArray()])) {
            return response()->json([
                'success' => false,
                'message' => 'Non autorisé'
            ], 403);
        }

        // Récupérer les positions du trajet
        $positions = $trajet->positions()
            ->orderBy('recorded_at', 'asc')
            ->get();

        // Formater les données de réponse
        $formattedPositions = $positions->map(function ($position) {
            $positionData = $position->toArray();
            
            // Gérer la date en fonction de son type
            if (isset($positionData['recorded_at']) && $positionData['recorded_at'] instanceof \MongoDB\BSON\UTCDateTime) {
                $recordedAt = $positionData['recorded_at']->toDateTime();
                $positionData['recorded_at'] = $recordedAt->format('c');
                $positionData['timestamp'] = (int) ($recordedAt->getTimestamp() * 1000);
            } elseif (isset($positionData['recorded_at']) && $positionData['recorded_at'] instanceof \Carbon\Carbon) {
                $positionData['recorded_at'] = $positionData['recorded_at']->toIso8601String();
                $positionData['timestamp'] = $positionData['recorded_at']->getPreciseTimestamp(3);
            }

            return $positionData;
        });

        // Préparer les métadonnées de réponse
        $responseData = [
            'trajet_id' => (string) $trajet->_id,
            'positions' => $formattedPositions,
            'count' => $formattedPositions->count(),
        ];

        // Ajouter les dates de début et de fin si des positions existent
        if ($positions->isNotEmpty()) {
            $firstPosition = $positions->first();
            $lastPosition = $positions->last();
            
            if (isset($firstPosition->recorded_at)) {
                if ($firstPosition->recorded_at instanceof \MongoDB\BSON\UTCDateTime) {
                    $responseData['first_recorded_at'] = $firstPosition->recorded_at->toDateTime()->format('c');
                } elseif ($firstPosition->recorded_at instanceof \Carbon\Carbon) {
                    $responseData['first_recorded_at'] = $firstPosition->recorded_at->toIso8601String();
                }
            }
            
            if (isset($lastPosition->recorded_at)) {
                if ($lastPosition->recorded_at instanceof \MongoDB\BSON\UTCDateTime) {
                    $responseData['last_recorded_at'] = $lastPosition->recorded_at->toDateTime()->format('c');
                } elseif ($lastPosition->recorded_at instanceof \Carbon\Carbon) {
                    $responseData['last_recorded_at'] = $lastPosition->recorded_at->toIso8601String();
                }
            }
        } else {
            $responseData['first_recorded_at'] = null;
            $responseData['last_recorded_at'] = null;
        }

        // Ajouter les informations sur le statut du trajet
        $responseData['status'] = [
            'statut' => $trajet->status instanceof \App\Enums\TripStatutEnum 
                ? $trajet->status->value 
                : $trajet->status,
            'est_en_cours' => $trajet->estEnCours(),
            'est_en_pause' => $trajet->estEnPause(),
            'est_termine' => $trajet->estTermine(),
            'date_derniere_maj' => $trajet->updated_at?->toIso8601String(),
        ];

        return response()->json([
            'success' => true,
            'data' => $responseData
        ]);
    }
}
