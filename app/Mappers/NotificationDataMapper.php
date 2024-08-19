<?php

namespace App\Mappers;

final class NotificationDataMapper
{
	public readonly string $title;
	public readonly string $content;

	public function __construct(array $data)
	{
		$this->title = $data['title'];
		$this->content = $data['content'];
	}
}
