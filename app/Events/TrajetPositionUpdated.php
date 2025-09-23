<?php

namespace App\Events;

use App\Models\Trajet;
use App\Models\TrajetPosition;
use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PresenceChannel;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class TrajetPositionUpdated implements ShouldBroadcast
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public $trajet;
    public $position;

    /**
     * Create a new event instance.
     */
    public function __construct(Trajet $trajet, TrajetPosition $position)
    {
        $this->trajet = $trajet;
        $this->position = $position;
    }

    /**
     * Get the channels the event should broadcast on.
     *
     * @return array<int, \Illuminate\Broadcasting\Channel>
     */
    public function broadcastOn(): array
    {
        return [
            new Channel('trajet.' . $this->trajet->id),
        ];
    }

    /**
     * The event's broadcast name.
     */
    public function broadcastAs(): string
    {
        return 'position.updated';
    }

    /**
     * Get the data to broadcast.
     *
     * @return array<string, mixed>
     */
    public function broadcastWith(): array
    {
        return [
            'position' => [
                'id' => $this->position->id,
                'trajet_id' => $this->position->trajet_id,
                'latitude' => $this->position->latitude,
                'longitude' => $this->position->longitude,
                'accuracy' => $this->position->accuracy,
                'speed' => $this->position->speed,
                'heading' => $this->position->heading,
                'altitude' => $this->position->altitude,
                'timestamp' => $this->position->timestamp,
                'created_at' => $this->position->created_at,
            ]
        ];
    }
}
