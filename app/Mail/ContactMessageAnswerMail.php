<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class ContactMessageAnswerMail extends Mailable implements ShouldQueue
{
	use Queueable, SerializesModels;

	public function __construct(private readonly string $answerSubject, private readonly string $answer)
	{
	}

	public function envelope(): Envelope
	{
		return new Envelope(
			subject: $this->answerSubject,
		);
	}

	public function content(): Content
	{
		return new Content(
			view: 'mails.message-answer',
			with: [
				'answer' => $this->answer,
			]
		);
	}
}
