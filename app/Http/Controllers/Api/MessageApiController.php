<?php

namespace App\Http\Controllers\Api;

use App\Enums\DemandeStatutEnum;
use App\Http\Controllers\Controller;
use App\Http\Requests\Api\Trips\MessageApiRequest;
use App\Http\Resources\MessageResource;
use App\Jobs\SendNewMessageJob;
use App\Models\{Box, BoxUser, Message};
use Illuminate\Http\{Request, Response};

class MessageApiController extends Controller
{

	public function __invoke(Request $request): Response|MessageResource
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
			->pluck('device_token');

		$trajet = $box->trajet;

		if ($trajet->initiator->getAttribute('id') !== auth()->id())
			$targets->add($trajet->initiator->getAttribute('device_token'));

		BoxUser::setUnreadMessageCountForList($box->getAttribute('uuid'));

		$message = Message::query()->create([
			'content' => $request->input('content'),
			'user_id' => auth()->id(),
			'created_at' => now(),
			'box_uuid' => $box->getAttribute('uuid'),
		]);

		SendNewMessageJob::dispatch(
			$targets,
			$user->getFullName(),
//			$request->input('content'),
			$resource = new MessageResource($message),
			$trajet->activity->getAttribute('name'),
			$request->input('boxUserId'),
		);

//			$resource = new MessageResource($message);
		return $resource;
	}
}
