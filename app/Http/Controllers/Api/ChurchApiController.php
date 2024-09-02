<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\ChurchResource;
use App\Models\Church;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;


class ChurchApiController extends Controller
{
	/**
	 *
	 * @OA\Get(
	 *   path="/api/churches",
	 *   tags={"Liste des églises"},
	 *   summary="Récupère la liste des églises et de leurs départements.",
	 *   description="Elle est utilisée pour la création de compte.",
	 *   @OA\Response(
	 *      response=200,
	 *      description="Requête effectuée avec succès",
	 *      @OA\JsonContent(ref="#/components/schemas/ChurchResource")
	 *   ),
	 *   @OA\Response(
	 *    response="500",
	 *    description="Une erreur inattendue est survenue lors du traitement",
	 *    @OA\MediaType(
	 *      mediaType="application/json",
	 *    )
	 * )
	 *)
	 * @return AnonymousResourceCollection
	 */
	public function __invoke(): AnonymousResourceCollection
	{
		return ChurchResource::collection(Church::query()
			->with('departments')
			->with('impactFamilies')
			->whereHas('departments')
			->orWhereHas('impactFamilies')
			->get());
	}
}
