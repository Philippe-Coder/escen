<?php

namespace App\Notifications;

use App\Models\Trajet;
use App\Models\TrajetPosition;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use Illuminate\Support\Carbon;

class UnexpectedStopNotification extends Notification implements ShouldQueue
{
    use Queueable;

    protected $trajet;
    protected $position;
    protected $duration;

    public function __construct(Trajet $trajet, TrajetPosition $position, int $duration)
    {
        $this->trajet = $trajet;
        $this->position = $position;
        $this->duration = $duration;
    }

    public function via($notifiable)
    {
        return ['database', 'broadcast', 'mail'];
    }

    public function toMail($notifiable)
    {
        $duration = gmdate('i\m s\s', $this->duration);
        
        return (new MailMessage)
                    ->subject('Arrêt non prévu détecté')
                    ->line("Un arrêt non prévu a été détecté pendant votre trajet.")
                    ->line("Durée de l'arrêt : {$duration}")
                    ->action('Voir le trajet', route('trajets.show', $this->trajet->id))
                    ->line('Si cet arrêt est prévu, vous pouvez ignorer cette notification.');
    }

    public function toArray($notifiable)
    {
        $duration = gmdate('i\m s\s', $this->duration);
        
        return [
            'trajet_id' => $this->trajet->id,
            'position' => [
                'latitude' => $this->position->latitude,
                'longitude' => $this->position->longitude,
                'timestamp' => $this->position->timestamp,
            ],
            'duration' => $this->duration,
            'message' => "Arrêt non prévu détecté pendant {$duration}",
            'url' => route('trajets.show', $this->trajet->id),
            'type' => 'unexpected_stop',
        ];
    }
}
