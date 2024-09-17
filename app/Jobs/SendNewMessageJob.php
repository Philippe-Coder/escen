<?php

namespace App\Jobs;

use App\Notifications\FcmNotificationBasicData;
use App\Services\FCMService;
use Google\Exception;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class SendNewMessageJob implements ShouldQueue
{
	use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

	public function __construct(
		public readonly iterable $targets,
		public readonly string   $author,
		public readonly string   $message,
		public readonly string   $activity,
		public readonly string   $boxUuid
	)
	{
	}

	/**
	 * @throws Exception
	 */
	public function handle(): void
	{
		FCMService::sendNotification(
			new FcmNotificationBasicData(
				title: $this->activity,
				body: $this->author . ': ' . $this->message,
//				body: __("Un nouveau message de: ") . $this->author,
				data: [
					"boxUserId" => $this->boxUuid,
				]
			),
			$this->targets
		);
	}
}
