<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\BoxResource;
use App\Models\{Box, BoxUser, User};
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Http\Response;

class BoxApiController extends Controller
{
	public function index(): AnonymousResourceCollection
	{
		/**
		 * @var User $user
		 */
		$user = request()->user();

		return BoxResource::collection(
			$user
				->boxes()
				->withPivot(['unread_messages_count', 'uuid'])
				->with('trajet.initiator')
				->with('activity.image')
				->with('messages')
				->with('users')
				->get()
		);
	}

	public function get(string $slug): Response|BoxResource
	{
		if (!$boxUser = Box::query()->firstWhere('uuid', $slug)) {
			return __404();
		}

		return new BoxResource($boxUser->load('messages'));
	}

	public function markAsRead(string $slug): Response
	{
		/**
		 * @var BoxUser $boxUser
		 */
		if (!$boxUser = BoxUser::query()->where('box_uuid', $slug)->where('user_id', auth()->id())->first()) {
			return __404();
		}

		$boxUser->setUnreadMessagesCountToZero();

		return __200();
	}
}
