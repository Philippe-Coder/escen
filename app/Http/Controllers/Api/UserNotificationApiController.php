<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Mappers\NotificationListMapper;
use App\Models\User;
use Illuminate\Http\Response;
use Illuminate\Notifications\DatabaseNotification;
use Illuminate\Support\Facades\Auth;

class UserNotificationApiController extends Controller
{
	public function index(): Response
	{
//		dd();
		$data = request()->user()->notifications()->orderByDesc('created_at')
			->get(['data', 'created_at', 'slug'])->
			map(fn(DatabaseNotification $notification) => $notification->setAttribute('date', $notification->getAttribute('created_at')->format('Y-m-d')
			))->groupBy('date');

		return response([
			'data' => (new NotificationListMapper($data, User::query()->find(12)->locale->camelLowerName()))->dailyNotifications
		]);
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
