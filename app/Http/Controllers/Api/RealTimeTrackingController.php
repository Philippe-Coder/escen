<?php

namespace App\Http\Controllers\Api;

use App\Events\DriverLocationUpdated;
use App\Http\Controllers\Controller;
use App\Models\Trajet;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;

class RealTimeTrackingController extends Controller
{
    /**
     * Authentifier l'utilisateur pour les canaux de diffusion en temps réel
     *
     * @param Request $request
     * @param Trajet $trajet
     * @return \Illuminate\Http\JsonResponse
     */
    public function authenticateChannel(Request $request, Trajet $trajet)
    {
        // Vérifier si l'utilisateur est autorisé à suivre ce trajet
        $user = $request->user();
        
        if (!$this->userCanTrackTrip($user, $trajet)) {
            return response()->json([
                'success' => false,
                'message' => 'Non autorisé à suivre ce trajet',
            ], 403);
        }

        // Si l'utilisateur est autorisé, générer un jeton d'authentification
        // pour le canal privé
        $socketId = $request->input('socket_id');
        $channelName = 'private-trip.' . $trajet->id;
        
        // Utiliser le système de diffusion configuré (Pusher, Laravel WebSockets, etc.)
        $broadcastDriver = config('broadcasting.default');
        
        // Générer le jeton d'authentification selon le driver de diffusion
        if ($broadcastDriver === 'pusher') {
            $pusher = new \Pusher\Pusher(
                config('broadcasting.connections.pusher.key'),
                config('broadcasting.connections.pusher.secret'),
                config('broadcasting.connections.pusher.app_id'),
                [
                    'cluster' => config('broadcasting.connections.pusher.options.cluster'),
                    'useTLS' => true
                ]
            );
            
            $auth = $pusher->authorizeChannel($channelName, $socketId);
            return response()->json(json_decode($auth, true));
        } else {
            // Pour Laravel WebSockets
            $broadcastManager = app('Illuminate\Broadcasting\BroadcastManager');
            $broadcaster = $broadcastManager->connection();
            
            return $broadcaster->validAuthenticationResponse($request, []);
        }
    }
    
    /**
     * Vérifier si un utilisateur peut suivre un trajet
     * 
     * @param \App\Models\User $user
     * @param \App\Models\Trajet $trajet
     * @return bool
     */
    protected function userCanTrackTrip($user, $trajet)
    {
        // L'initiateur du trajet peut suivre
        if ($user->id === $trajet->user_id) {
            return true;
        }
        
        // Les passagers du trajet peuvent suivre
        if ($trajet->passengers()->where('user_id', $user->id)->exists()) {
            return true;
        }
        
        // Les administrateurs peuvent suivre tous les trajets
        return $user->hasRole('admin');
    }
}
