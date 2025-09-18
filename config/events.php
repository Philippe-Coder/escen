<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Event Broadcasting
    |--------------------------------------------------------------------------
    |
    | Here you may register all of the event broadcasting channels that your
    | application supports. The given channel authorization callbacks are
    | used to check if an authenticated user can listen to the channel.
    |
    */

    'channels' => [
        // Canal privé pour le conducteur du trajet
        'trajet.{trajet}.driver' => [
            'driver' => 'trajet',
            'middleware' => ['auth:sanctum'],
            'controller' => [App\Http\Controllers\TrajetBroadcastController::class, 'joinDriverChannel'],
        ],
        
        // Canal public pour les passagers du trajet
        'trajet.{trajet}.passengers' => [
            'driver' => 'trajet',
            'middleware' => ['auth:sanctum'],
            'controller' => [App\Http\Controllers\TrajetBroadcastController::class, 'joinPassengerChannel'],
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Event Listeners
    |--------------------------------------------------------------------------
    |
    | Here you may register all of the event listeners for your application.
    |
    */

    'listeners' => [
        // Écouteurs pour les événements de trajet
        App\Events\TrajetStatusUpdated::class => [
            // Ajoutez ici les écouteurs pour l'événement de mise à jour du statut du trajet
            // Par exemple :
            // App\Listeners\NotifyTrajetStatusUpdated::class,
        ],
    ],
];
