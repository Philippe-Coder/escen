<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Notifications\DatabaseNotification;

class NotificationController extends Controller
{
	public function deleteAll(): RedirectResponse
	{
		request()->user()->notifications()->delete();

		return back()->with('success', __("Notifications supprimées avec success"));
	}

	public function markAllAsRead(): RedirectResponse
	{
		request()->user()->notifications->markAsRead();

		return back()->with('success', __("Notifications lues avec success"));
	}

	public function markAsRead(DatabaseNotification $notification): void
	{
		$notification->markAsRead();
	}
}
