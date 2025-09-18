<?php

namespace App\Broadcasting;

use App\Models\Trajet;
use App\Models\User;

class TrajetChannel
{
    /**
     * Create a new channel instance.
     */
    public function __construct()
    {
        //
    }

    /**
     * Authenticate the user's access to the channel.
     */
    public function join(User $user, Trajet $trajet): array|bool
    {
        // Vérifier si l'utilisateur est le conducteur ou un passager du trajet
        return $user->id === $trajet->user_id || 
               $trajet->users()->where('user_id', $user->id)->exists();
    }
}
