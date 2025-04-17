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

class UserPasswordResetLinkMail extends Mailable implements ShouldQueue
{
	use Queueable, SerializesModels;

	private string $url;

	public function __construct(private readonly string $fullName, private readonly string $mail, string $token, LocaleEnum $locale, string $source = null)
	{
		$this->locale = $locale->camelLowerName();
		$this->url = $this->resetUrl($token, $source);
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
		return transformStringBasedOnTokens(
			getSentence('user-password-reset-link-message', LocaleEnum::tryFromAppLocale($this->locale)), [
			'url' => $this->url,
			'appName' => env('APP_NAME'),
			'support-mail' => Setting::findByName(Setting::SUPPORT_MAIL)->value,
			'support-phone' => Setting::findByName(Setting::CONTACT_PHONE)->value,
		]);
	}

	private function more(): string
	{
		return transformStringBasedOnTokens(
			getSentence("user-password-reset-bottom-link", LocaleEnum::tryFromAppLocale($this->locale)), [
			'url' => $this->url
		]);
	}
}
