<?php

namespace App\Notifications\Accounts;

use App\Models\User;
use App\Notifications\FcmNotification;

class PaperSubmittedNotification extends FcmNotification
{
	public function __construct(User $user)
	{
		parent::__construct(
			__("Confirmation de réception", locale: $user->locale->value),
			__("Enregistrement des pièces d'identité effectué avec succès", locale: $user->locale->value),
			getApiSentence("papers-registered-successfully", $user->locale)->replace(":user", $user->getFullName()),
		);
	}
}
