<?php

namespace App\Mappers;

use App\Http\Resources\MessageResource;
use App\Models\Message;

readonly class MessageMapper
{
	public string $slug;

	public string $content;

	public MiniUserMapper $author;

	public string $createdAt;

	public string $date;
	public bool $isMine;

	public bool $isSent;

	public string $identifier;

	public string $target;

	public function __construct(Message $message)
	{
		$this->slug = $message->getAttribute('id');
		$this->content = $message->getAttribute('content');
		$this->author = new MiniUserMapper($author = $message->author);
		$this->createdAt = MessageResource::formatDateBasedOnInterval($message->getAttribute('created_at'));
		$this->isMine = $author->getAttribute('id') === auth()->id();
		$this->isSent = true;
		$this->identifier = $message->getAttribute('identifier');
		$this->date = formatDateForApi($message->getAttribute('created_at'));
		$this->target = $message->getAttribute('target_id') ?? '';
	}

	public function toJson(): string
	{
		return json_encode($this);
	}
}
