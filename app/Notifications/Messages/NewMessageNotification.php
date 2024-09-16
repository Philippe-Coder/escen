<?php

namespace App\Notifications\Messages;

use App\Notifications\FcmNotification;

/***
 * Notification d'annulation d'une réservation
 *
 * Elle permet de notifier l'initiateur du trajet si quelqu'un se retire
 */
class NewMessageNotification extends FcmNotification
{
	public function __construct(
		private readonly string $activity,
		private readonly string $authorName,
		private readonly string $message,
	)
	{
		parent::__construct(
			$this->activity, $this->authorName, $this->message
		);
	}
}
