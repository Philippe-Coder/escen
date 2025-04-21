<?php

namespace App\Mail;

use App\Enums\LocaleEnum;
use App\Models\Church;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class STARChurchChangedMail extends Mailable
{
	use Queueable, SerializesModels;

	public function __construct(private readonly string $userName, private readonly LocaleEnum $userLocale, private readonly Church $church)
	{
	}

	public function envelope(): Envelope
	{
		return new Envelope(
			subject: __('Mise à jour de votre Église locale – ICC Togo'),
		);
	}

	public function content(): Content
	{
		return new Content(
			view: 'mails.stars.church_changed',
			with: [
				'locale' => LocaleEnum::EN,
//				'locale' => $this->userLocale,
				'newChurch' => $this->church,
				'userName' => $this->userName,
			]
		);
	}
}
