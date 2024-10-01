<?php

namespace App\Notifications\Messages;

use App\Notifications\FcmNotification;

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
