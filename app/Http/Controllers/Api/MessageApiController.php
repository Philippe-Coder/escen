<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\MessageResource;
use App\Models\Trajet;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Http\Response;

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
}
