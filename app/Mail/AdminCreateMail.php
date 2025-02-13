<?php

namespace App\Mail;

use App\Enums\LocaleEnum;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class AdminCreateMail extends Mailable implements ShouldQueue
{
	use Queueable, SerializesModels;

	public $locale;

	public function __construct(
		$locale,
		public $fullName,
		public string $email,
		public string $password,
	)
	{
		$this->locale = $locale->camelLowerName();
	}

	/**
	 * Get the message envelope.
	 */
	public function envelope(): Envelope
	{
		return new Envelope(
			subject: __("Création de votre compte administrateur sur pour l'application de covoiturage", locale: $this->locale),
		);
	}

	/**
	 * Get the message content definition.
	 */
	public function content(): Content
	{
		return new Content(
			view: 'mails.base',
			with: [
				'content' => $this->getMessage($this->locale),
				"church" => "Impact Centre Chrétien, TOGO",
				"title" => __("Création de compte pour le dashboard")
			]
		);
	}

	private function getMessage(string $locale): string
	{
		return getSentence('admin-account-creating-mail', LocaleEnum::tryFromAppLocale($locale))
//			->replace(':fullName', $this->fullName)
			->replace(':email', $this->email)
			->replace(':password', $this->password)
			->replace(':login-url', route('login'));
	}
}
