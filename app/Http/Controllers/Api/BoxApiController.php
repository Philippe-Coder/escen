<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\BoxResource;
use App\Models\{Box, BoxUser, User};
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Http\Response;
use OpenApi\Attributes as OA;

class BoxApiController extends Controller
{

	#[OA\Get(
		path: '/api/my-boxes',
		summary: 'Lister les boîtes de l\'utilisateur connecté',
		tags: ['Boîtes'],
		responses: [
			new OA\Response(
				response: 200,
				description: 'Liste des boîtes récupérée avec succès',
				content: new OA\JsonContent(
					type: 'array',
					items: new OA\Items(ref: '#/components/schemas/BoxResource')
				)
			),
			new OA\Response(
				response: 401,
				description: 'Non authentifié'
			)
		]
	)]
	public function index(): AnonymousResourceCollection
	{
		/**
		 * @var User $user
		 */
		$user = request()->user();

		return BoxResource::collection(
			$user
				->boxes()
				->with('trajet.initiator')
				->with('activity.image')
				->with('messages')
				->with('users')
				->with(['boxUsers' => fn($builder) => $builder->where('user_id', $user->id)])
				->get()
		);
	}

	#[OA\Get(
		path: '/api/my-boxes/{slug}',
		summary: 'Afficher les détails d\'une boîte',
		tags: ['Boîtes'],
		parameters: [
			new OA\Parameter(
				name: 'slug',
				description: 'Identifiant unique de la boîte',
				in: 'path',
				required: true,
				schema: new OA\Schema(type: 'string')
			)
		],
		responses: [
			new OA\Response(
				response: 200,
				description: 'Boîte récupérée avec succès',
				content: new OA\JsonContent(ref: '#/components/schemas/BoxResource')
			),
			new OA\Response(
				response: 404,
				description: 'Boîte introuvable'
			)
		]
	)]
	public function get(string $slug): Response|BoxResource
	{
		if (!$boxUser = Box::query()->find($slug)) {
			return __404();
		}

		return new BoxResource($boxUser->load('messages'));
	}

	#[OA\Patch(
		path: '/api/my-boxes/{slug}',
		summary: 'Marquer tous les messages d’une boîte comme lus',
		tags: ['Boîtes'],
		parameters: [
			new OA\Parameter(
				name: 'slug',
				description: 'Identifiant de la boîte',
				in: 'path',
				required: true,
				schema: new OA\Schema(type: 'string')
			)
		],
		responses: [
			new OA\Response(
				response: 200,
				description: 'Messages marqués comme lus avec succès'
			),
			new OA\Response(
				response: 404,
				description: 'Boîte non trouvée pour l’utilisateur'
			),
			new OA\Response(
				response: 401,
				description: 'Non authentifié'
			)
		]
	)]
	public function markAsRead(string $slug): Response
	{
		/**
		 * @var BoxUser $boxUser
		 */
		if (!$boxUser = BoxUser::query()->where('box_id', $slug)->where('user_id', auth()->id())->first()) {
			return __404();
		}

		$boxUser->setUnreadMessagesCountToZero();

		return __200();
	}
}
