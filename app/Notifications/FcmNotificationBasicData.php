<?php

namespace App\Notifications;

class FcmNotificationBasicData
{
  public function __construct(
    public string $title,
    public string $body,
  ) {}
}
