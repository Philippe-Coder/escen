<?php

namespace App\Http\Controllers;

use App\Enums\LogActionTypeEnum;
use App\Http\Requests\TitleRequest;
use App\Models\Department;
use App\Models\Log;
use App\Models\Title;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Http\{RedirectResponse};
use Illuminate\View\View;

/**
 * Contrôleur pour la gestion des titres.
 */
class TitleController extends Controller
{
	/**
	 * Affiche la liste des titres.
	 *
	 * @return View La vue de la liste des titres.
	 */
	public function index(): View
	{
		try {
			$this->authorize('viewAny', Title::class);
		} catch (AuthorizationException) {
			Log::create(LogActionTypeEnum::UNAUTHORIZED_ACTION, "Tentative non-autorisée de consultation de la liste des titres");
			abort(403);
		}
		return view('titles.index')->with(
			'titles',
			Title::query()
				->with('holders.church')  // Charger les détenteurs du titre et leur église associée
				->orderBy('name')  // Trier les titres par nom
				->get()
		);
	}

	/**
	 * Crée un nouveau titre à partir des données validées de la requête.
	 *
	 * @param TitleRequest $request La requête validée contenant les données du titre.
	 * @return RedirectResponse Redirige vers la liste des titres avec un message de succès.
	 */
	public function store(TitleRequest $request): RedirectResponse
	{
		// Créer un nouveau titre si le nom n'existe pas encore
		Title::query()->firstOrCreate([
			'name' => $request->input('name'),
		]);

		// Rediriger vers la liste des titres avec un message de succès
		return to_route('titles.index')->with('success', __('Le titre a été créé avec succès.'));
	}

	/**
	 * Affiche les détails d'un titre spécifique.
	 *
	 * @param Title $title Le titre à afficher.
	 * @return View La vue des détails du titre.
	 */
	public function show(Title $title): View
	{
		try {
			$this->authorize('view', $title);
		} catch (AuthorizationException) {
			Log::create(
				LogActionTypeEnum::UNAUTHORIZED_ACTION,
				"Tentative non-autorisée de consultation d'un titre",
				$title->getAttribute('name')
			);
			abort(403);
		}
		// Charger les détenteurs du titre ainsi que leur église associée
		return view('titles.show')->with('title', $title->load('holders.church'));
	}

	/**
	 * Met à jour les informations d'un titre.
	 *
	 * @param TitleRequest $request La requête validée contenant les nouvelles données du titre.
	 * @param Title $title Le titre à mettre à jour.
	 * @return RedirectResponse Redirige vers la page précédente avec un message de succès.
	 */
	public function update(TitleRequest $request, Title $title): RedirectResponse
	{
		// Mettre à jour le nom du titre avec les nouvelles données
		$title->update($request->only('name'));
		return back()->with('success', __('Intitulé du titre mis à jour avec succès'));
	}

	/**
	 * Supprime un titre s'il n'a aucun détenteur.
	 *
	 * @param Title $title Le titre à supprimer.
	 * @return RedirectResponse Redirige vers la liste des titres ou retourne un avertissement si non supprimable.
	 */
	public function destroy(Title $title): RedirectResponse
	{
		try {
			$this->authorize('view', $title);
		} catch (AuthorizationException) {
			Log::create(
				LogActionTypeEnum::UNAUTHORIZED_ACTION,
				"Tentative non-autorisée de suppression du titre",
				$title->getAttribute('name')
			);
			abort(403);
		}
		// Vérifier si le titre a des détenteurs et empêcher la suppression s'il en a
		if ($title->holders()->exists()) {
			return back()->with('warning', getSentence('non-deletable-resource', request()->user()->locale));
		}

		// Supprimer le titre s'il n'a pas de détenteurs
		$title->delete();
		return to_route('titles.index')->with('success', __('Le titre a été supprimé avec succès.'));
	}
}
