<?php

namespace App\Mail;

use App\Enums\LocaleEnum;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class UserPasswordResetLinkMail extends Mailable implements ShouldQueue
{
	use Queueable, SerializesModels;

	private string $url;

	public function __construct(private readonly string $fullName, private readonly string $mail, string $token, LocaleEnum $locale, string $source = null)
	{
		$this->locale = $locale->camelLowerName();
		$this->url = $this->resetUrl($token, $source);
	}

	public function envelope(): Envelope
	{
		return new Envelope(
			subject: __("Demande de réinitialisation de mot passe"),
		);
	}

	public function content(): Content
	{
		return new Content(
			view: 'mails.base',
			with: [
				'title' => __("Demande de réinitialisation de mot passe"),
				'fullName' => $this->fullName,
				'content' => $this->message(),
				'more' => $this->more()
			]
		);
	}

	private function message(): string
	{
		return getSentence("user-password-reset-link-message", LocaleEnum::tryFromAppLocale($this->locale))
			->replace(':url', $this->url)
			->replace(':appName', env("APP_NAME"));
	}

	private function more(): string
	{
		return getSentence("user-password-reset-bottom-link", LocaleEnum::tryFromAppLocale($this->locale))
			->replace(':url', $this->url);
	}

	protected function resetUrl(string $token, string $source = null): string
	{
		$additionalData = [];
		if ($source) {
			$additionalData['source'] = $source;
		}
		return url(route('password.reset', [
			'token' => $token,
			'email' => $this->mail,
			...$additionalData
		], false));
	}
}
