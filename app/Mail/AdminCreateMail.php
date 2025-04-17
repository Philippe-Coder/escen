<?php

namespace App\Mail;

use App\Enums\LocaleEnum;
use App\Models\Setting;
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
		return transformStringBasedOnTokens(getSentence('admin-account-creating-mail', LocaleEnum::tryFromAppLocale($locale)), [
			'email' => $this->email,
			'password' => $this->password,
			'login-url' => route('login'),
			'support-mail' => Setting::findByName(Setting::SUPPORT_MAIL)->value,
			'support-phone' => Setting::findByName(Setting::CONTACT_PHONE)->value,
		]);
	}
}
