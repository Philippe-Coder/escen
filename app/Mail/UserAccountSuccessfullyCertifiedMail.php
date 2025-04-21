<?php

namespace App\Mail;

use App\Enums\LocaleEnum;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class UserAccountSuccessfullyCertifiedMail extends Mailable implements ShouldQueue
{
	use Queueable, SerializesModels;

	public function __construct(private readonly string $userName, private readonly LocaleEnum $userLocale)
	{
	}

	public function envelope(): Envelope
	{
		return new Envelope(
			subject: __("Compte validé avec succès", locale: $this->userLocale->camelLowerName()),
		);
	}

	public function content(): Content
	{
		return new Content(
			view: 'mails.users.account-successfully-certified',
			with: [
				'userName' => $this->userName,
				'locale' => $this->userLocale
			]
		);
	}
}
