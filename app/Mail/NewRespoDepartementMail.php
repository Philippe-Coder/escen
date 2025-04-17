<?php

namespace App\Mail;

use App\Models\Department;
use App\Models\ImpactFamily;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class NewRespoDepartementMail extends Mailable implements ShouldQueue
{
	use Queueable, SerializesModels;

	public	function __construct(private readonly Department $department)
	{
	}

	public function envelope(): Envelope
	{
		return new Envelope(
			subject: getSentence("department-new-respo", $this->department->leader->locale),
		);
	}

	public function content(): Content
	{
		return new Content(
			view: 'mails.nominations.department-new-respo',
			with: [
				"fullName" => $this->department->leader->getFullName(),
				"departmentName" => $this->department->name,
				"churchName" => $this->department->leader->getFullName(),
				"locale" => $this->department->leader->locale,
			]
		);
	}
}
