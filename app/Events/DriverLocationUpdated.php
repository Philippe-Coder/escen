<?php

namespace App\Events;

use App\Models\Trajet;
use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PresenceChannel;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Carbon;

class DriverLocationUpdated implements ShouldBroadcast
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    /**
     * Le trajet concerné
     *
     * @var \App\Models\Trajet
     */
    public $trajet;

    /**
     * Les données de position
     *
     * @var array
     */
    public $position;

    /**
     * Create a new event instance.
     *
     * @param \App\Models\Trajet $trajet
     * @param array $position
     * @return void
     */
    public function __construct(Trajet $trajet, array $position)
    {
        $this->trajet = $trajet;
        $this->position = $position;
    }

    /**
     * Get the channels the event should broadcast on.
     *
     * @return Channel|array
     */
    public function broadcastOn()
    {
        return [
            new PrivateChannel('trip.' . $this->trajet->id),
            new PrivateChannel('trip-' . $this->trajet->slug), // Compatibilité frontend Flutter
        ];
    }

    /**
     * The event's broadcast name.
     *
     * @return string
     */
    public function broadcastAs()
    {
        return 'driver.location.updated';
    }

    /**
     * Get the data to broadcast.
     *
     * @return array
     */
    public function broadcastWith()
    {
        return [
            'position' => $this->position,
            'trip_id' => $this->trajet->id,
        ];
    }
}
