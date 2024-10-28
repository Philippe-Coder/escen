<?php

namespace App\Http\Controllers;

use App\Enums\LocaleEnum;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

/**
 * Contrôleur permettant de définir la langue (locale) de l'utilisateur.
 */
class SetLocaleController extends Controller
{
	/**
	 * Définit la langue de l'application en fonction de la requête utilisateur.
	 *
	 * @param Request $request La requête contenant la langue souhaitée.
	 * @return RedirectResponse Redirige vers la page précédente après avoir défini la langue.
	 */
	public function __invoke(Request $request): RedirectResponse
	{
		// Valider que la langue (locale) est présente et est soit "fr" (français) soit "en" (anglais)
		$request->validate([
			'locale' => ['required', 'in:fr,en']
		]);

		// Stocker la locale dans la session avec une valeur par défaut "fr" si elle n'est pas fournie
		session()->put('locale', $request->input('locale', 'fr'));

		// Si l'utilisateur est connecté, mettre à jour sa langue préférée dans la base de données
		$request->user()?->update(['locale' => LocaleEnum::tryFromAppLocale(session('locale'))]);

		// Rediriger l'utilisateur vers la page précédente
		return back();
	}
}
