<?php

namespace App\Notifications;

use App\Models\Trajet;
use App\Models\TrajetPosition;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class TrajetPositionUpdatedNotification extends Notification implements ShouldQueue
{
    use Queueable;

    protected $trajet;
    protected $position;
    protected $eta;
    protected $notificationType;

    public function __construct(Trajet $trajet, TrajetPosition $position, $eta = null, $type = 'position_update')
    {
        $this->trajet = $trajet;
        $this->position = $position;
        $this->eta = $eta;
        $this->notificationType = $type;
    }

    public function via($notifiable)
    {
        return ['database', 'broadcast'];
    }

    public function toArray($notifiable)
    {
        $message = $this->getMessage();
        
        return [
            'trajet_id' => $this->trajet->id,
            'position' => [
                'latitude' => $this->position->latitude,
                'longitude' => $this->position->longitude,
                'speed' => $this->position->speed,
                'timestamp' => $this->position->timestamp,
                'accuracy' => $this->position->accuracy,
                'altitude' => $this->position->altitude,
                'heading' => $this->position->heading,
            ],
            'eta' => $this->eta,
            'message' => $message,
            'notification_type' => $this->notificationType,
            'url' => route('trajets.show', $this->trajet->id),
            'time' => now()->toDateTimeString(),
        ];
    }
    
    /**
     * Génère le message de notification en fonction du type
     */
    protected function getMessage(): string
    {
        switch ($this->notificationType) {
            case 'arrival_soon':
                return 'Vous approchez de votre destination ! Arrivée imminente.';
                
            case 'unexpected_stop':
                return 'Le trajet semble être à l\'arrêt de manière inattendue.';
                
            case 'resumed_movement':
                return 'Le trajet a repris sa progression.';
                
            case 'position_update':
            default:
                $message = 'Mise à jour de position du trajet';
                if ($this->eta !== null) {
                    $message .= ' - ETA: ' . $this->eta . ' min';
                }
                return $message;
        }
    }
}
