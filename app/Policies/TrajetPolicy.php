<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Trajet;
use App\Enums\TripStatutEnum;
use Illuminate\Auth\Access\Response;

class TrajetPolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        // Tous les utilisateurs authentifiés peuvent voir la liste des trajets
        return true;
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, Trajet $trajet): bool
    {
        // L'utilisateur peut voir le trajet s'il est le conducteur ou un passager
        return $user->id === $trajet->user_id || 
               $trajet->users()->where('user_id', $user->id)->exists();
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        // Tout utilisateur authentifié peut créer un trajet
        return true;
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, Trajet $trajet): bool
    {
        // Seul le conducteur peut mettre à jour le trajet
        return $user->id === $trajet->user_id;
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, Trajet $trajet): bool
    {
        // Seul le conducteur peut supprimer le trajet
        // et seulement s'il n'a pas encore commencé
        return $user->id === $trajet->user_id && 
               $trajet->status === TripStatutEnum::PENDING;
    }
    
    /**
     * Determine whether the user can start the trip.
     */
    public function demarrer(User $user, Trajet $trajet): bool
    {
        // Seul le conducteur peut démarrer le trajet
        // et seulement s'il est en attente
        return $user->id === $trajet->user_id && 
               $trajet->status === TripStatutEnum::PENDING;
    }
    
    /**
     * Determine whether the user can pause the trip.
     */
    public function pause(User $user, Trajet $trajet): bool
    {
        // Seul le conducteur peut mettre en pause le trajet
        // et seulement s'il est en cours
        return $user->id === $trajet->user_id && 
               $trajet->status === TripStatutEnum::IN_PROGRESS;
    }
    
    /**
     * Determine whether the user can resume the trip.
     */
    public function reprendre(User $user, Trajet $trajet): bool
    {
        // Seul le conducteur peut reprendre le trajet
        // et seulement s'il est en pause
        return $user->id === $trajet->user_id && 
               $trajet->status === TripStatutEnum::PAUSED;
    }
    
    /**
     * Determine whether the user can end the trip.
     */
    public function terminer(User $user, Trajet $trajet): bool
    {
        // Seul le conducteur peut terminer le trajet
        // et seulement s'il est en cours ou en pause
        return $user->id === $trajet->user_id && 
               in_array($trajet->status, [
                   TripStatutEnum::IN_PROGRESS, 
                   TripStatutEnum::PAUSED
               ]);
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(Admin $admin, Trajet $trajet): bool
    {
        return false;
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(Admin $admin, Trajet $trajet): bool
    {
        return false;
    }
}
