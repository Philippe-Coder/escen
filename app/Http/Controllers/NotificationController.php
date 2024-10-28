<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Notifications\DatabaseNotification;

/**
 * Contrôleur responsable de la gestion des notifications de l'utilisateur.
 */
class NotificationController extends Controller
{
	/**
	 * Supprime toutes les notifications de l'utilisateur connecté.
	 *
	 * @return RedirectResponse Redirection vers la page précédente avec un message de succès.
	 */
	public function deleteAll(): RedirectResponse
	{
		// Supprime toutes les notifications de l'utilisateur connecté
		request()->user()->notifications()->delete();

		// Redirige vers la page précédente avec un message de succès
		return back()->with('success', __('Notifications supprimées avec succès'));
	}

	/**
	 * Marque toutes les notifications de l'utilisateur comme lues.
	 *
	 * @return RedirectResponse Redirection vers la page précédente avec un message de succès.
	 */
	public function markAllAsRead(): RedirectResponse
	{
		// Marque toutes les notifications de l'utilisateur comme lues
		request()->user()->notifications->markAsRead();

		// Redirige vers la page précédente avec un message de succès
		return back()->with('success', __('Notifications lues avec succès'));
	}

	/**
	 * Marque une notification spécifique comme lue.
	 *
	 * @param DatabaseNotification $notification La notification à marquer comme lue.
	 * @return void
	 */
	public function markAsRead(DatabaseNotification $notification): void
	{
		// Marque la notification spécifique comme lue
		$notification->markAsRead();
	}
}
