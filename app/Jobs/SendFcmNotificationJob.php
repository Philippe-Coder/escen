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

class SendFcmNotificationJob implements ShouldQueue
{
	use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

	protected string $title;
	protected string $body;
	protected ?array $data;
	protected iterable $deviceTokens;

	public function __construct(string $title, string $body, ?array $data, iterable $deviceTokens)
	{
		$this->title = $title;
		$this->body = $body;
		$this->data = $data;
		$this->deviceTokens = $deviceTokens;
	}

	/**
	 * @throws Exception
	 */
	public function handle(): void
	{
		FCMService::sendNotification(
			new FcmNotificationBasicData(
				title: $this->title,
				body: $this->body,
				data: $this->data
			),
			$this->deviceTokens
		);
	}
}

