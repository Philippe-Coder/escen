<?php

namespace App\Http\Controllers;

use App\Models\Trajet;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class TrajetBroadcastController extends Controller
{
    /**
     * Authentifier l'utilisateur pour le canal privé du conducteur
     * 
     * @param Trajet $trajet
     * @param User $user
     * @return bool
     */
    public function joinDriverChannel(Trajet $trajet, User $user)
    {
        // Vérifier si l'utilisateur est bien le conducteur du trajet
        return $user->id === $trajet->user_id;
    }
    
    /**
     * Authentifier l'utilisateur pour le canal public des passagers
     * 
     * @param Trajet $trajet
     * @param User $user
     * @return bool
     */
    public function joinPassengerChannel(Trajet $trajet, User $user)
    {
        // Vérifier si l'utilisateur est un passager du trajet
        return $trajet->users()->where('user_id', $user->id)->exists();
    }
}
