<?php

namespace App\Http\Controllers;

use Illuminate\Http\Response;
use Illuminate\Notifications\DatabaseNotification;

class NotificationController extends Controller
{
	public function deleteAll(): Response
	{
		if (($notifications = request()->user()->notifications())->count() === 0) {
			return __200(__("Aucune notification à supprimer."));
		}

		$notifications()->delete();

		return __200(__("Notifications supprimées avec success"));
	}

	public function markAllAsRead(): Response
	{
		if (($notifications = request()->user()->notifications())->count() === 0) {
			return __200(__("Aucune notification à lire."));
		}

		$notifications()->markAsRead();

		return __200(__("Notifications lues avec success"));
	}

/*	public function markAsRead(DatabaseNotification $notification): void
	{
		$notification->markAsRead();
	}*/
}
