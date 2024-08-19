<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\UserNotificationResource;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Http\Response;
use Illuminate\Notifications\DatabaseNotification;

class UserNotificationApiController extends Controller
{
	public function index(): AnonymousResourceCollection
	{
		return UserNotificationResource::collection(
			request()->user()->notifications()->orderByDesc('created_at')->get(['data', 'created_at', 'slug'])
		);
	}

	public function markAsRead(string $slug): Response
	{
		DatabaseNotification::query()->firstWhere('slug', $slug)?->markAsRead();
		return __200();
	}

	public function markAllAsRead(): Response
	{
		request()->user()->unreadNotifications->each(fn(DatabaseNotification $notification) => $notification->markAsRead());
		return __200();
	}

	public function deleteAll(): Response
	{
		request()->user()->notifications()->delete();
		return __200();
	}
}
