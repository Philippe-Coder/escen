<?php

namespace App\Notifications;

class AccountVerifiedNotification extends FcmNotification
{
	public function __construct()
	{
		parent::__construct(
			__('Bonne nouvelle'),
			__("Validation d'identité"),
			''
		);
	}
}