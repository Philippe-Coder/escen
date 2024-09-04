<?php

namespace App\Http\Controllers;

use Illuminate\Http\Response;
use Illuminate\Notifications\DatabaseNotification;

class NotificationController extends Controller
{
	public function deleteAll(): Response
	{
		request()->user()->notifications()->delete();

		return __200(__("Notifications supprimées avec success"));
	}

	public function markAllAsRead(): Response
	{
		request()->user()->notifications->markAsRead();

		return __200(__("Notifications lues avec success"));
	}

	public function markAsRead(DatabaseNotification $notification): void
	{
		$notification->markAsRead();
	}
}
