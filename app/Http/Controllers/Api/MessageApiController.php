<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\Trips\MessageApiRequest;
use App\Http\Resources\MessageResource;
use App\Jobs\SendNewMessageJob;
use App\Models\{Box, BoxUser, Message};
use Illuminate\Http\{Request, Response};
use OpenApi\Attributes as OA;

class MessageApiController extends Controller
{

	#[OA\Post(
		path: '/api/messages',
		summary: 'Envoyer un message dans une boîte de discussion',
		requestBody: new OA\RequestBody(
			required: true,
			content: new OA\JsonContent(
				required: ['content', 'boxId', 'identifier'],
				properties: [
					new OA\Property(
						property: 'content',
						type: 'string',
						example: 'Bonjour à tous, le départ est prévu à 9h.',
					),
					new OA\Property(
						property: 'boxId',
						type: 'string',
						example: '123e4567-e89b-12d3-a456-426614174000'
					),
					new OA\Property(
						property: 'identifier',
						type: 'string',
						maxLength: 20,
						example: 'msg-2317'
					),
					new OA\Property(
						property: 'target',
						description: 'Identifiant du message ciblé, si c’est une réponse',
						type: 'string',
						example: "1234-1234-1234-123456789",
						nullable: true
					)
				]
			)
		),
		tags: ['Messages'],
		responses: [
			new OA\Response(
				response: 200,
				description: 'Message envoyé avec succès',
				content: new OA\JsonContent(ref: '#/components/schemas/MessageResource')
			),
			new OA\Response(
				response: 422,
				description: 'Erreur de validation'
			)
		]
	)]
	public function __invoke(Request $request): Response|MessageResource
	{
		if (($validator = MessageApiRequest::validate())->fails())
			return __422($validator->errors()->first());

//		if (($targetId = $request->input('target')) && !Message::query()->find($targetId)->exists()) {
//			return __422(__('Le message que vous avez tagué n\'existe pas'));
//		}

		/**
		 * @var Box $box
		 */
		$box = $request->get('box');

		$targets = $box->users()->whereNot('id', ($user = $request->user())->id)
			->with('deviceTokens:device_token,tokenable_id,tokenable_type')
			->get()
			->pluck('deviceTokens.*.device_token')
			->flatten();

		$trajet = $box->trajet;

		BoxUser::incrementUnreadMessageCount($box->getAttribute('id'));

		$message = Message::query()->create([
			'content' => $request->input('content'),
			'user_id' => auth()->id(),
			'created_at' => now(),
			'box_id' => $box->getAttribute('id'),
			'identifier' => $request->input('identifier'),
			'target_id' => $request->input('target')
		]);

		SendNewMessageJob::dispatch(
			$targets,
			$user->getFullName(),
			$message,
			$trajet->activity->getAttribute('name'),
			$request->input('boxId'),
		);

		return new MessageResource($message);
	}
}
