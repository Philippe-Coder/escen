<?php

namespace App\Mail;

use App\Models\Admin;
use App\Models\ImpactFamily;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class NewSuperAdminAccessMail extends Mailable
{
	use Queueable, SerializesModels;

	public	function __construct(private readonly Admin $admin)
	{
	}

	public function envelope(): Envelope
	{
		return new Envelope(
			subject: getSentence("impact-family-new-pilot", $this->admin->locale),
		);
	}

	public function content(): Content
	{
		return new Content(
			view: 'mails.nominations.new-super-admin-access',
			with: [
				"fullName" => $this->admin->getFullName(),
				"locale" => $this->admin->locale,
			]
		);
	}
}
