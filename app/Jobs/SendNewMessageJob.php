<?php

namespace App\Jobs;

use App\Mappers\MessageMapper;
use App\Models\Message;
use App\Notifications\FcmDirectNotification;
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
		public readonly Message  $message,
		public readonly string   $activity,
		public readonly string   $boxId
	)
	{
	}

	public function handle(): void
	{
		(new FcmDirectNotification(
			title: $this->activity,
			body: $this->author . ' 📩',
			deviceTokens: $this->targets,
			data: [
				'boxId' => $this->boxId,
				'message' => (new MessageMapper($this->message))->toJson()
			]
		))->send();
	}
}
