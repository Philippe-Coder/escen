<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\Trips\MessageApiRequest;
use App\Http\Resources\MessageResource;
use App\Models\{Message, Trajet};
use Illuminate\Http\{Request, Response};
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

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
		dd(request()->query('limite'));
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

		return new MessageResource(Message::query()->create([
			'user_id' => auth()->id(),
			'trajet_id' => $request->input('trajetId'),
			'content' => $request->input('content'),
		]));
	}
}
