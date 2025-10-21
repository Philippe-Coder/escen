<?php

namespace App\Http\Controllers\Api;

use App\Events\TrajetStatusUpdated;
use App\Http\Controllers\Controller;
use App\Models\Trajet;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\{Auth, Log};

class TrajetStatusApiController extends Controller
{
    /**
     * DÃ©marrer un trajet
     *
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
                'data' => $trajet->fresh(),
                'instructions' => [
                    'next_step' => 'Veuillez commencer à envoyer votre position GPS via l\'API /api/trajets/{trajet}/status/position',
                    'position_endpoint' => '/api/trajets/' . $trajet->id . '/status/position',
                    'required_fields' => ['latitude', 'longitude', 'heading', 'speed', 'accuracy']
                ]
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
            // VÃ©rifier les autorisations
            $this->authorize('pause', $trajet);
            
            // Valider la requÃªte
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
            
            // Ã‰mettre un Ã©vÃ©nement de mise Ã  jour du statut
            event(new TrajetStatusUpdated($trajet, 'Le trajet est en pause: ' . $data['raison']));
            
            return response()->json([
                'success' => true,
                'message' => 'Trajet mis en pause avec succÃ¨s',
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
     * Reprendre un trajet aprÃ¨s une pause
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
                'message' => 'Trajet repris avec succÃ¨s',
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
            // VÃ©rifier les autorisations
            $this->authorize('terminer', $trajet);
            
            // Terminer le trajet
            $trajet->terminer();
            
            // Ã‰mettre un Ã©vÃ©nement de mise Ã  jour du statut
            event(new TrajetStatusUpdated($trajet, 'Le trajet est terminÃ©'));
            
            return response()->json([
                'success' => true,
                'message' => 'Trajet terminÃ© avec succÃ¨s',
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
     * @param Trajet $trajet
     * @return JsonResponse
     */
    public function etat(Trajet $trajet)
    {
        try {
            $this->authorize('view', $trajet);
            
            // Charger explicitement la relation location
            $trajet->load('location');
            
        $isInitiator = $trajet->user_id === Auth::id();
            
            $response = [
                'statut' => $trajet->status?->value,
                'duree_totale' => $trajet->dureeTotale(),
                'est_en_cours' => $trajet->estEnCours(),
                'est_en_pause' => $trajet->estEnPause(),
                'est_termine' => $trajet->estTermine(),
                'est_annule' => $trajet->status === \App\Enums\TripStatutEnum::CANCELED,
                'date_debut' => $trajet->started_at?->toIso8601String(),
                'date_derniere_maj' => $trajet->updated_at?->toIso8601String(),
                'trajet_slug' => $trajet->slug ?? 'trajet-' . $trajet->id,
                'adresse_depart' => $trajet->location?->start_address ?? 'Adresse non spécifiée',
                'adresse_arrivee' => $trajet->location?->end_address ?? 'Adresse non spécifiée',
                'date_depart' => $trajet->departure_time?->toIso8601String(),
                'date_fin' => $trajet->ended_at?->toIso8601String(),
                'raison_pause' => $trajet->paused_reason ?? null,
                'is_initiator' => $isInitiator,
                'location' => [
                    'start_address' => $trajet->location?->start_address ?? null,
                    'end_address' => $trajet->location?->end_address ?? null,
                ],
            ];
            // Log de débogage
            Log::info('Réponse API - État du trajet:', [
                'trajet_id' => $trajet->id,
                'is_initiator' => $isInitiator,
                'response' => $response
            ]);

            return response()->json($response);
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

    