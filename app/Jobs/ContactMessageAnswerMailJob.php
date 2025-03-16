<?php

namespace App\Jobs;

use App\Enums\ContactMessageMailStatusEnum;
use App\Mail\ContactMessageAnswerMail;
use App\Models\ContactMessage;
use Exception;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Mail;

class ContactMessageAnswerMailJob implements ShouldQueue
{
	use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

	public function __construct(private readonly ContactMessage $contactMessage, private readonly string $subject, private readonly string $answer)
	{
	}

	/**
	 * @throws Exception
	 */
	public function handle(): void
	{
		// TOdo Finaliser tout ça
		try {
			Mail::to($this->contactMessage->email)->send(new ContactMessageAnswerMail($this->subject, $this->answer));
			$this->contactMessage->update([
				'updated_at' => now(),
				'mail_status' => ContactMessageMailStatusEnum::SUCCEED
			]);
		} catch (Exception $e) {
			$this->contactMessage->update([
				'mail_status' => ContactMessageMailStatusEnum::FAILED
			]);

			throw $e;
		}
	}
}
