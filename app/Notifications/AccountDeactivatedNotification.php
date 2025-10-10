<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class AccountDeactivatedNotification extends Notification
{
    use Queueable;

    private string $reason;

    /**
     * Create a new notification instance.
     */
    public function __construct(string $reason = '')
    {
        $this->reason = $reason;
    }

    /**
     * Get the notification's delivery channels.
     *
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['mail', 'database'];
    }

    /**
     * Get the mail representation of the notification.
     */
    public function toMail(object $notifiable): MailMessage
    {
        $mail = (new MailMessage)
                    ->subject('Compte désactivé')
                    ->greeting('Bonjour ' . $notifiable->getFullName . ',')
                    ->line('Votre compte a été désactivé.');

        if ($this->reason) {
            $mail->line('Raison : ' . $this->reason);
        }

        return $mail->line('Pour plus d\'informations, veuillez contacter l\'administrateur.')
                    ->line('Merci de votre compréhension.');
    }

    /**
     * Get the array representation of the notification.
     *
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        return [
            'title' => 'Compte désactivé',
            'message' => 'Votre compte a été désactivé.' . ($this->reason ? ' Raison : ' . $this->reason : ''),
            'type' => 'account_deactivated'
        ];
    }
}
