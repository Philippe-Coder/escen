<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProfileUpdateRequest;
use App\Models\Admin;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

/**
 * Contrôleur responsable de la gestion du profil utilisateur.
 */
class ProfileController extends Controller
{
	/**
	 * Affiche le profil de l'utilisateur connecté.
	 *
	 * @return View La vue du profil de l'utilisateur.
	 */
	public function show(?Admin $star): View
	{
		$star = $star ?? auth()->user();
		return view('stars.profile.index', [
			'star' => $star, // Récupère l'utilisateur connecté
			'validated' => $star->validated()->with('images')->orderByDesc('validated_at')->paginate(20) // Récupère les validations de l'utilisateur
		]);
	}

	/**
	 * Met à jour les informations du profil de l'utilisateur.
	 *
	 * @param ProfileUpdateRequest $request La requête contenant les données de mise à jour.
	 * @return RedirectResponse Redirection vers le formulaire de profil après mise à jour.
	 */
	public function update(ProfileUpdateRequest $request): RedirectResponse
	{
		// Remplit l'utilisateur connecté avec les données validées
		$request->user()->fill($request->validated());

		// Si l'adresse e-mail a changé, remet à null la date de vérification de l'e-mail
		if ($request->user()->isDirty('email')) {
			$request->user()->email_verified_at = null;
		}

		// Enregistre les modifications de l'utilisateur
		$request->user()->save();

		// Redirige vers la page d'édition de profil avec un message de succès
		return to_route('profile.edit')->with('status', 'profile-updated');
	}
}
