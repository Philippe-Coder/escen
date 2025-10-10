<?php

namespace App\Http\Controllers;

use App\Models\Trajet;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Events\TrajetStatusUpdated;

class TrajetStatusController extends Controller
{
    /**
     * Démarrer un trajet
     *
     * @param  \App\Models\Trajet  $trajet
     * @return \Illuminate\Http\Response
     */
    public function demarrer(Trajet $trajet)
    {
        // Vérifier que l'utilisateur est le conducteur
        $this->authorize('update', $trajet);

        try {
            $trajet->demarrer();
            
            // Émettre un événement de mise à jour du statut
            event(new TrajetStatusUpdated($trajet, 'Le trajet a démarré'));
            
            return response()->json([
                'message' => 'Trajet démarré avec succès',
                'trajet' => $trajet->fresh()
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Impossible de démarrer le trajet',
                'error' => $e->getMessage()
            ], 400);
        }
    }

    /**
     * Mettre un trajet en pause
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Trajet  $trajet
     * @return \Illuminate\Http\Response
     */
    public function pause(Request $request, Trajet $trajet)
    {
        $this->authorize('update', $trajet);

        $request->validate([
            'raison' => 'required|string|max:255',
            'passagers_ids' => 'nullable|array',
            'passagers_ids.*' => 'exists:users,id'
        ]);

        try {
            $trajet->mettreEnPause(
                $request->raison,
                $request->passagers_ids
            );
            
            // Émettre un événement de mise à jour du statut
            event(new TrajetStatusUpdated($trajet, 'Le trajet est en pause: ' . $request->raison));
            
            return response()->json([
                'message' => 'Trajet mis en pause',
                'trajet' => $trajet->fresh()
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Impossible de mettre le trajet en pause',
                'error' => $e->getMessage()
            ], 400);
        }
    }

    /**
     * Reprendre un trajet après une pause
     *
     * @param  \App\Models\Trajet  $trajet
     * @return \Illuminate\Http\Response
     */
    public function reprendre(Trajet $trajet)
    {
        $this->authorize('update', $trajet);

        try {
            $trajet->reprendre();
            
            // Émettre un événement de mise à jour du statut
            event(new TrajetStatusUpdated($trajet, 'Le trajet a repris'));
            
            return response()->json([
                'message' => 'Trajet repris avec succès',
                'trajet' => $trajet->fresh()
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Impossible de reprendre le trajet',
                'error' => $e->getMessage()
            ], 400);
        }
    }

    /**
     * Terminer un trajet
     *
     * @param  \App\Models\Trajet  $trajet
     * @return \Illuminate\Http\Response
     */
    public function terminer(Trajet $trajet)
    {
        $this->authorize('update', $trajet);

        try {
            $trajet->terminer();
            
            // Émettre un événement de mise à jour du statut
            event(new TrajetStatusUpdated($trajet, 'Le trajet est terminé'));
            
            return response()->json([
                'message' => 'Trajet terminé avec succès',
                'trajet' => $trajet->fresh()
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Impossible de terminer le trajet',
                'error' => $e->getMessage()
            ], 400);
        }
    }

    /**
     * Obtenir l'état actuel du trajet
     *
     * @param  \App\Models\Trajet  $trajet
     * @return \Illuminate\Http\Response
     */
    public function etat(Trajet $trajet)
    {
        $this->authorize('view', $trajet);

        // Vérifier si le statut est déjà un objet enum, sinon le convertir
        $statut = $trajet->status;
        if (!($statut instanceof \App\Enums\TripStatutEnum)) {
            try {
                $statut = \App\Enums\TripStatutEnum::from($statut);
            } catch (\ValueError $e) {
                // En cas d'échec de conversion, utiliser une valeur par défaut
                $statut = \App\Enums\TripStatutEnum::PENDING;
            }
        }

        $donnees = [
            'statut' => $statut->value,
            'duree_totale' => $trajet->dureeTotale(),
            'est_en_cours' => $trajet->estEnCours(),
            'est_en_pause' => $trajet->estEnPause(),
            'est_termine' => $trajet->estTermine(),
            'date_debut' => $trajet->started_at,
            'date_derniere_maj' => $trajet->updated_at,
        ];

        if ($trajet->estEnPause()) {
            $donnees['raison_pause'] = $trajet->paused_reason;
            $donnees['depuis'] = $trajet->paused_at->diffForHumans();
        }

        return response()->json($donnees);
    }
}
