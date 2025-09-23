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

        $positions = $trajet->positions()
            ->orderBy('timestamp', 'asc')
            ->get();

        return response()->json([
            'success' => true,
            'data' => $positions
        ]);
    }
}
