<?php

namespace App\Mappers;

use App\Http\Resources\MessageResource;
use App\Models\Message;

class MessageMapper
{
	public readonly string $slug;

	public readonly string $content;

	public readonly MiniUserMapper $author;

	public readonly string $createdAt;

	public readonly string $date;
	public readonly bool $isMine;

	public readonly bool $isSent;

	public readonly string $identifier;

	public readonly string $target;

	public function __construct(Message $message)
	{
		$this->slug = $message->getAttribute('uuid');
		$this->content = $message->getAttribute('content');
		$this->author = new MiniUserMapper($author = $message->author);
		$this->createdAt = MessageResource::formatDateBasedOnInterval($message->getAttribute('created_at'));
		$this->isMine = $author->getAttribute('id') === auth()->id();
		$this->isSent = true;
		$this->identifier = $message->getAttribute('identifier');
		$this->date = formatDateForApi($message->getAttribute('created_at'));
		$this->target = $message->getAttribute('target_uuid') ?? '';
	}

	public function toJson(): string
	{
		return json_encode($this);
	}
}
