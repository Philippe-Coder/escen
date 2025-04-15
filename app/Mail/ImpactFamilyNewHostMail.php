<?php

namespace App\Mail;

use App\Enums\LocaleEnum;
use App\Models\ImpactFamily;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class ImpactFamilyNewHostMail extends Mailable implements ShouldQueue
{
	use Queueable, SerializesModels;

	public	function __construct(private readonly ImpactFamily $impactFamily)
	{
	}

	public function envelope(): Envelope
	{
		return new Envelope(
			subject: getSentence("impact-family-new-pilot", $this->impactFamily->leader->locale),
		);
	}

	public function content(): Content
	{
		return new Content(
			view: 'mails.nominations.impact-family-new-pilot',
			with: [
				"fullName" => $this->impactFamily->leader->getFullName(),
				"impactFamilyName" => $this->impactFamily->name,
				"address" => $this->impactFamily->location?->name,
				"churchName" => $this->impactFamily->church->name,
				"locale" => $this->impactFamily->leader->locale,
			]
		);
	}
}
