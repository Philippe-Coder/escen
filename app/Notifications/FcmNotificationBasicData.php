<?php

namespace App\Notifications;

class FcmNotificationBasicData
{
	/**
	 * @param string $title
	 * @param string $body
	 * @param array|null $data
	 */
	final public function __construct(
		public string $title,
		public string $body,
		public ?array $data = null
	)
	{
	}
}
