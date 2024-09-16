<?php

namespace App\Http\Controllers\Api;

use App\Enums\DemandeStatutEnum;
use App\Http\Controllers\Controller;
use App\Http\Requests\Api\Trips\MessageApiRequest;
use App\Http\Resources\{MessageResource, TrajetResource};
use App\Models\{Box, BoxUser, Message, Trajet, User};
use App\Notifications\Messages\NewMessageNotification;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\{Request, Response};
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Support\Facades\Notification;

class MessageApiController extends Controller
{

	/**
	 * Affiche la liste des messages liés à un trajet
	 *
	 * @param string $slug
	 * @return Response|AnonymousResourceCollection
	 */
	public function index(string $slug): Response|AnonymousResourceCollection
	{
		/**
		 * @var Trajet $trajet
		 */
		if (!$trajet = Trajet::query()->firstWhere('slug', $slug)) {
			return __404();
		}

		return MessageResource::collection($trajet
			->messages()
			->orderByDesc('created_at')
			->get()
		);
	}

	public function store(Request $request): Response|MessageResource
	{
		if (($validator = MessageApiRequest::validate())->fails())
			return __422($validator->errors()->first());

		/**
		 * @var Box $box
		 */
		$box = $request->get('box');

		$targets = $box->trajet->users()
			->whereNot('users.id', ($user = $request->user())->id)
			->wherePivot('status', DemandeStatutEnum::ACCEPTED)
			->get(['device_token']);

		$trajet = $box->trajet;

		if ($trajet->initiator->getAttribute('id') !== auth()->id())
			$targets->add($trajet->initiator);

		BoxUser::setUnreadMessageCountForList($box->getAttribute('uuid'));

		Notification::send($targets, new NewMessageNotification(
			$trajet->activity->getAttribute('name'),
			$user->getFullName(),
			$request->input('content')
		));


		return new MessageResource(Message::query()->create([
			'content' => $request->input('content'),
			'user_id' => auth()->id(),
			'created_at' => now(),
			'box_uuid' => $box->getAttribute('uuid'),
		]));
	}

	public function myBoxes(): AnonymousResourceCollection
	{
		/**
		 * @var User $user
		 */
		$user = request()->user();

		return TrajetResource::collection(
			Trajet::query()
				->with('activity')
				->with('vehicle')
				->whereRelation('reservations', fn(Builder $builder) => $builder
					->where('user_id', auth()->id())
					->where('status', DemandeStatutEnum::ACCEPTED)
				)->when(
					request()->query('limite'),
					fn(Builder $builder) => $builder->limit(request()->query('limite'))
				)->get()
		);
	}
}
