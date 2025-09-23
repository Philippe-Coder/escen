<?php

namespace App\Http\Controllers\Api;

use App\Events\TrajetStatusUpdated;
use App\Http\Controllers\Controller;
use App\Models\Trajet;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class TrajetStatusApiController extends Controller
{
    /**
     * Démarrer un trajet
     *
     * @param Trajet $trajet
     * @return JsonResponse
     */
    public function demarrer(Trajet $trajet)
    {
        try {
            // Vérifier les autorisations
            $this->authorize('demarrer', $trajet);
            
            // Démarrer le trajet
            $trajet->demarrer();
            
            // Émettre un événement de mise à jour du statut
            event(new TrajetStatusUpdated($trajet, 'Le trajet a démarré'));
            
            return response()->json([
                'success' => true,
                'message' => 'Trajet démarré avec succès',
                'data' => $trajet->fresh()
            ]);
            
        } catch (\Exception $e) {
            Log::error('Erreur lors du démarrage du trajet: ' . $e->getMessage());
            
            return response()->json([
                'success' => false,
                'message' => 'Impossible de démarrer le trajet',
                'error' => $e->getMessage()
            ], 400);
        }
    }
    
    /**
     * Mettre un trajet en pause
     *
     * @param Request $request
     * @param Trajet $trajet
     * @return JsonResponse
     */
    public function pause(Request $request, Trajet $trajet)
    {
        try {
            // Vérifier les autorisations
            $this->authorize('pause', $trajet);
            
            // Valider la requête
            $data = $request->validate([
                'raison' => 'required|string|max:255',
                'passagers_ids' => 'nullable|array',
                'passagers_ids.*' => 'exists:users,_id'
            ]);
            
            // Mettre le trajet en pause
            $trajet->mettreEnPause(
                $data['raison'],
                $data['passagers_ids'] ?? null
            );
            
            // Émettre un événement de mise à jour du statut
            event(new TrajetStatusUpdated($trajet, 'Le trajet est en pause: ' . $data['raison']));
            
            return response()->json([
                'success' => true,
                'message' => 'Trajet mis en pause avec succès',
                'data' => $trajet->fresh()
            ]);
            
        } catch (\Exception $e) {
            Log::error('Erreur lors de la mise en pause du trajet: ' . $e->getMessage());
            
            return response()->json([
                'success' => false,
                'message' => 'Impossible de mettre le trajet en pause',
                'error' => $e->getMessage()
            ], 400);
        }
    }
    
    /**
     * Reprendre un trajet après une pause
     *
     * @param Trajet $trajet
     * @return JsonResponse
     */
    public function reprendre(Request $request, Trajet $trajet)
    {
        try {
            $this->authorize('reprendre', $trajet);

            $data = $request->validate([
                'resumed_at' => 'nullable|date',
                'pause_duration' => 'nullable|integer|min:0'
            ]);

            $trajet->reprendre(
                $data['resumed_at'] ?? null,
                $data['pause_duration'] ?? null
            );

            event(new TrajetStatusUpdated($trajet, 'Le trajet a repris'));

            return response()->json([
                'success' => true,
                'message' => 'Trajet repris avec succès',
                'data' => $trajet->fresh()
            ]);
        } catch (\Exception $e) {
            Log::error('Erreur lors de la reprise du trajet: ' . $e->getMessage());

            return response()->json([
                'success' => false,
                'message' => 'Impossible de reprendre le trajet',
                'error' => $e->getMessage()
            ], 400);
        }
    }
    
    /**
     * Terminer un trajet
     *
     * @param Trajet $trajet
     * @return JsonResponse
     */
    public function terminer(Trajet $trajet)
    {
        try {
            // Vérifier les autorisations
            $this->authorize('terminer', $trajet);
            
            // Terminer le trajet
            $trajet->terminer();
            
            // Émettre un événement de mise à jour du statut
            event(new TrajetStatusUpdated($trajet, 'Le trajet est terminé'));
            
            return response()->json([
                'success' => true,
                'message' => 'Trajet terminé avec succès',
                'data' => $trajet->fresh()
            ]);
            
        } catch (\Exception $e) {
            Log::error('Erreur lors de la fin du trajet: ' . $e->getMessage());
            
            return response()->json([
                'success' => false,
                'message' => 'Impossible de terminer le trajet',
                'error' => $e->getMessage()
            ], 400);
        }
    }
    
    /**
     * Obtenir l'état actuel d'un trajet
     *
     * @param Trajet $trajet
     * @return JsonResponse
     */
    public function etat(Trajet $trajet)
    {
        try {
            $this->authorize('view', $trajet);

            // Charger les relations nécessaires
            $trajet->loadMissing(['initiator', 'driver']);

            // INITIATOR
            $initiator = $trajet->initiator ? [
                'id' => $trajet->initiator->id,
                'name' => $trajet->initiator->full_name ?? ($trajet->initiator->firstname . ' ' . $trajet->initiator->lastname),
                'avatar' => $trajet->initiator->avatar_url ?? null
            ] : null;

            // DRIVER
            $driver = $trajet->driver ? [
                'id' => $trajet->driver->id,
                'name' => $trajet->driver->full_name ?? ($trajet->driver->firstname . ' ' . $trajet->driver->lastname),
                'avatar' => $trajet->driver->avatar_url ?? null
            ] : null;

            // PAUSED_BY
            $pausedBy = null;
            if (is_array($trajet->paused_by) && isset($trajet->paused_by['user_id'])) {
                $pausedUser = \App\Models\User::find($trajet->paused_by['user_id']);
                $pausedBy = [
                    'id' => $trajet->paused_by['user_id'],
                    'name' => $trajet->paused_by['user_name'] ?? ($pausedUser ? ($pausedUser->full_name ?? ($pausedUser->firstname . ' ' . $pausedUser->lastname)) : null),
                    'avatar' => $pausedUser ? $pausedUser->avatar_url : null
                ];
            }

            // PAUSED_PASSENGERS
            $pausedPassengers = [];
            if (is_array($trajet->paused_passengers) && count($trajet->paused_passengers) > 0) {
                $users = \App\Models\User::whereIn('_id', $trajet->paused_passengers)->get();
                foreach ($users as $u) {
                    $pausedPassengers[] = [
                        'id' => $u->id,
                        'name' => $u->full_name ?? ($u->firstname . ' ' . $u->lastname),
                        'avatar' => $u->avatar_url
                    ];
                }
            }

            return response()->json([
                'success' => true,
                'data' => [
                    'id' => $trajet->id,
                    'status' => $trajet->status->value,
                    'status_label' => $trajet->status->label(),
                    'started_at' => $trajet->started_at?->toIso8601String(),
                    'paused_at' => $trajet->paused_at?->toIso8601String(),
                    'resumed_at' => $trajet->resumed_at?->toIso8601String(),
                    'ended_at' => $trajet->ended_at?->toIso8601String(),
                    'total_pause_duration' => $trajet->total_pause_duration ?? 0,
                    'duree_totale' => $trajet->dureeTotale(),
                    'paused_reason' => $trajet->paused_reason,
                    'paused_by' => $pausedBy,
                    'paused_passengers' => $pausedPassengers,
                    'can_start' => auth()->user()->can('demarrer', $trajet),
                    'can_pause' => auth()->user()->can('pause', $trajet),
                    'can_resume' => auth()->user()->can('reprendre', $trajet),
                    'can_end' => auth()->user()->can('terminer', $trajet),
                    'initiator' => $initiator,
                    'driver' => $driver
                ]
            ]);
        } catch (\Exception $e) {
            Log::error('Erreur lors de la récupération de l\'état du trajet: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Impossible de récupérer l\'état du trajet',
                'error' => $e->getMessage()
            ], 400);
        }
    }
}
