<?php

namespace App\Events;

use App\Models\Trajet;
use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class TrajetStatusUpdated implements ShouldBroadcast
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public $trajet;
    public $message;
    public $timestamp;

    /**
     * Create a new event instance.
     *
     * @param Trajet $trajet
     * @param string $message
     */
    public function __construct(Trajet $trajet, string $message)
    {
        $this->trajet = $trajet;
        $this->message = $message;
        $this->timestamp = now();
        
        // Ne pas diffuser les données sensibles
        $this->trajet->makeHidden(['paused_by', 'paused_passengers']);
    }

    /**
     * Get the channels the event should broadcast on.
     *
     * @return Channel|array
     */
    public function broadcastOn()
    {
        // Diffusion sur un canal privé pour le conducteur
        // et sur un canal public pour les passagers
        return [
            new PrivateChannel('trajet.' . $this->trajet->id . '.driver'),
            new Channel('trajet.' . $this->trajet->id . '.passengers')
        ];
    }

    /**
     * The event's broadcast name.
     *
     * @return string
     */
    public function broadcastAs()
    {
        return 'trajet.status.updated';
    }

    /**
     * Get the data to broadcast.
     *
     * @return array
     */
    public function broadcastWith()
    {
        return [
            'trajet_id' => $this->trajet->id,
            'status' => $this->trajet->status->value,
            'message' => $this->message,
            'timestamp' => $this->timestamp->toDateTimeString(),
            'duree_totale' => $this->trajet->dureeTotale(),
            'est_en_pause' => $this->trajet->estEnPause(),
            'est_termine' => $this->trajet->estTermine(),
        ];
    }
}
