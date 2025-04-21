<?php

namespace App\Mail;

use App\Enums\LocaleEnum;
use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class UserAccountSuccessfullyCreatedMail extends Mailable implements ShouldQueue
{
	use Queueable, SerializesModels;

	public function __construct(private readonly User $user)
	{
	}

	public function envelope(): Envelope
	{
		return new Envelope(
			subject: __('Inscription validée avec succès !', locale: $this->user->locale->value),
		);
	}

	public function content(): Content
	{
		return new Content(
			view: 'mails.users.account-successfully-created',
			with: [
				'locale' => LocaleEnum::EN,
				'user' => $this->user
			]
		);
	}
}
