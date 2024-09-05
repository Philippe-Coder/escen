<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Mappers\NotificationListMapper;
use App\OpenApi\Response\Response200;
use App\OpenApi\Response\Response500;
use Illuminate\Http\Response;
use Illuminate\Notifications\DatabaseNotification;
use OpenApi\Attributes as OAt;

class UserNotificationApiController extends Controller
{
	/**
	 * @OA\Get(
	 *     path="/api/notifications",
	 *     tags={"Notifications"},
	 *     summary="Récupère les notifications de l'utilisateur connecté",
	 *     description="Récupère la liste des notifications de l'utilisateur connecté, regroupées par date.",
	 *     @OA\Response(
	 *         response=200,
	 *         description="Liste des notifications récupérée avec succès",
	 *         @OA\JsonContent(
	 *             type="object",
	 *             @OA\Property(property="data", type="array", @OA\Items(
	 *                 type="object",
	 *                 @OA\Property(property="date", type="string", example="2024-08-20"),
	 *                 @OA\Property(property="notifications", type="array", @OA\Items(
	 *                     type="object",
	 *                     @OA\Property(property="data", type="string", example="Message de notification"),
	 *                     @OA\Property(property="created_at", type="string", format="date-time", example="2024-08-20T14:30:00Z"),
	 *                     @OA\Property(property="slug", type="string", example="notification-slug")
	 *                 ))
	 *             ))
	 *         )
	 *     ),
	 *     @OA\Response(
	 *         response=401,
	 *         description="Non autorisé",
	 *     ),
	 *     @OA\Response(
	 *         response=500,
	 *         description="Erreur interne du serveur",
	 *     )
	 * )
	 */
	public function index(): Response
	{
		$data = request()->user()->notifications()->orderByDesc('created_at')
			->get(['id', 'data', 'created_at', 'read_at'])->
			map(fn(DatabaseNotification $notification) => $notification->setAttribute('date', $notification->getAttribute('created_at')->format('Y-m-d')
			))->groupBy('date');

		return response([
			'data' => (new NotificationListMapper($data, app()->getLocale()))->dailyNotifications
		]);
	}

	/**
	 * @OA\Put(
	 *     path="/api/notifications",
	 *     tags={"Notifications"},
	 *     summary="Marquer toutes les notifications comme lues",
	 *     description="Marque toutes les notifications non lues de l'utilisateur comme lues.",
	 *     @OA\Response(
	 *         response=200,
	 *         description="Toutes les notifications marquées comme lues avec succès",
	 *     ),
	 *     @OA\Response(
	 *         response=500,
	 *         description="Erreur interne du serveur",
	 *     )
	 * )
	 */

	public function markAllAsRead(): Response
	{
		request()->user()->unreadNotifications->each(fn(DatabaseNotification $notification) => $notification->markAsRead());
		return __200();
	}

	/**
	 * @OA\Put(
	 *     path="/api/notifications/{slug}/read",
	 *     tags={"Notifications"},
	 *     summary="Marquer une notification comme lue",
	 *     description="Marque une notification spécifique comme lue en utilisant son slug.",
	 *     @OA\Parameter(
	 *         name="slug",
	 *         in="path",
	 *         required=true,
	 *         description="Slug de la notification à marquer comme lue",
	 *         @OA\Schema(type="string")
	 *     ),
	 *     @OA\Response(
	 *         response=200,
	 *         description="Notification marquée comme lue avec succès",
	 *     ),
	 *     @OA\Response(
	 *         response=404,
	 *         description="Notification non trouvée",
	 *     ),
	 *     @OA\Response(
	 *         response=500,
	 *         description="Erreur interne du serveur",
	 *     )
	 * )
	 */

	public function markAsRead(string $slug): Response
	{
		DatabaseNotification::query()->find($slug)->markAsRead();
		return __200();
	}

	/**
	 * @OA\Delete(
	 *     path="/api/notifications",
	 *     tags={"Notifications"},
	 *     summary="Supprimer toutes les notifications",
	 *     description="Supprime toutes les notifications de l'utilisateur connecté.",
	 *     @OA\Response(
	 *         response=200,
	 *         description="Toutes les notifications supprimées avec succès",
	 *     ),
	 *     @OA\Response(
	 *         response=500,
	 *         description="Erreur interne du serveur",
	 *     )
	 * )
	 */

	public function deleteAll(): Response
	{
		request()->user()->notifications()->delete();
		return __200();
	}

	#[OAt\Get(
		path: "/api/notifications/unread-count",
		description: "Retourne le nombre de notification non lues de l'utilisateur connecté",
		tags: ["Notifications"],
		responses: [
			new Response200(jsonContent: new OAt\JsonContent(
				properties: [
					new OAt\Property(property: 'data', type: 'integer', example: 200)
				]
			)),
			new Response500(),
		],

	)]
	public function unReadCount(): Response
	{
		return __200(data: ['data' => request()->user()->unreadNotifications()->count()]);
	}
}
