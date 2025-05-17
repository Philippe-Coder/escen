<?php

namespace App\Http\Controllers;

use App\Enums\LogActionTypeEnum;
use App\Enums\TypeRoleEnum;
use App\Http\Requests\ChurchRequest;
use App\Mail\NewAdminAccess;
use App\Models\{Admin, Church, Historical, Log, Scopes\UserChurchDataOnly};
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Mail;
use Illuminate\View\View;

/**
 * Contrôleur responsable de la gestion des églises.
 */
class ChurchController extends Controller
{
	/**
	 * Affiche la liste des églises.
	 *
	 * @return View La vue avec la liste des églises.
	 */
	public function index(): View
	{
		// Récupère toutes les églises avec leurs responsables associés
		return view('churches.index')->with('churches', Church::query()
			->with(['responsable', 'programs.activities'])
			->get()
			->map(function ($church) {
				// Compter le nombre total d'activités à partir des programs
				$totalActivities = $church->programs
					->flatMap(fn($program) => $program->activities) // Rassemble toutes les activités
					->count();

				// Ajouter le nombre d'activités à chaque église
				$church->activities_count = $totalActivities;
				return $church;
			}));
	}

	/**
	 * Stocke une nouvelle église dans la base de données.
	 *
	 * @param ChurchRequest $request Les données de la requête pour créer l'église.
	 * @return RedirectResponse La redirection vers la liste des églises avec un message de succès.
	 */
	public function store(ChurchRequest $request): RedirectResponse
	{
		// Crée une nouvelle église avec les données du formulaire
		Church::query()->create($request->all());

		if ($request->input('responsable')) {
			Mail::to($admin = Admin::query()->find($request->input("responsable")))->send(new NewAdminAccess($admin));
		}

		Log::create(LogActionTypeEnum::CREATE, "Ajout de campus", $request->input('name'));
		return to_route('churches.index')->with('success', __('Église ajoutée avec succès'));
	}

	/**
	 * Affiche le formulaire de création d'une nouvelle église.
	 *
	 * @return View La vue du formulaire de création.
	 */
	public function create(): View
	{
		return view('churches.create')
			->with('responsables', request()->user()->fromMyChurch()) // Récupère les responsables de l'église actuelle
			->with('church', new Church); // Crée une nouvelle instance de l'église
	}

	/**
	 * Affiche les détails d'une église spécifique.
	 *
	 * @param Church $church L'église à afficher.
	 * @return View La vue avec les détails de l'église.
	 */
	public function show(Church $church): View
	{
		return view('churches.show')
			->with('church', $church)
			->with("members", $church->members()->with(['impactFamily', 'department'])->paginate(20))
			->with("stars", $church->stars()->with(["impactFamily", "department"])->paginate(20));
	}

	/**
	 * Affiche le formulaire d'édition d'une église existante.
	 *
	 * @param Church $church L'église à modifier.
	 * @return View La vue du formulaire d'édition.
	 */
	public function edit(Church $church): View
	{
		return view('churches.edit')
			->with('responsables', request()->user()->fromMyChurch()) // Récupère les responsables, y compris ceux de l'église actuelle
			->with('church', $church); // Passe l'église actuelle à la vue
	}

	/**
	 * Supprime une église existante de la base de données.
	 *
	 * @param Church $church L'église à supprimer.
	 * @return RedirectResponse La redirection vers la liste des églises avec un message de succès.
	 */
	public function destroy(Church $church): RedirectResponse
	{
		// Todo revoir les contrôles
		// Vérifie si l'église a des programmes ou si c'est l'église par défaut
		if ($church->programs()->exists() || $church->users()->exists()) {
			return back()->with('warning', getSentence('non-deletable-resource'));
		}

		// Réaffecte le responsable de l'église à l'église de base
		$church->responsable->update(['church_id' => Church::query()->firstWhere("is_default", true)->id]);

		Log::create(LogActionTypeEnum::DELETE, "Suppression de campus", $church->name);
		$church->delete(); // Supprime l'église
		return back()->with('success', __('Église supprimée avec succès'));
	}

	/**
	 * Met à jour les informations d'une église existante.
	 *
	 * @param ChurchRequest $request Les données mises à jour.
	 * @param Church $church L'église à mettre à jour.
	 * @return RedirectResponse La redirection vers les détails de l'église avec un message de succès.
	 */
	public function update(ChurchRequest $request, Church $church): RedirectResponse
	{
		/**
		 * @var Admin $newAdmin
		 * @var Admin $oldAdmin
		 */
		$church->update($request->only(['name', 'admin_id', 'email', 'phone', 'address'])); // Met à jour l'église avec les nouvelles données

		if ($church->wasChanged('admin_id')) {
			$oldAdmin = Admin::query()->find($church->getOriginal('admin_id'));
			$newAdmin = Admin::query()->find($request->input('responsable'));

			$oldAdmin->administeredDepartment()->update(['admin_id' => null]);
			$oldAdmin->administeredImpactFamily()->update(['admin_id' => null]);
//			Historical::performChurchChanging($church->id, $church->id, $oldAdmin->id);

			$newAdmin->update(['church_id' => $church->id]);
			Mail::to($newAdmin)->send(new NewAdminAccess($newAdmin));
		}

		Log::create(LogActionTypeEnum::UPDATE, "Mise à jour du campus", $church->name);
		return to_route('churches.show', $church)->with('success', __('Église modifiée avec succès'));
	}

	public function change(Church $church): RedirectResponse
	{
		if (!auth()->user()->role->isAbove(TypeRoleEnum::SUPER_ADMIN)) {
			Log::create(LogActionTypeEnum::UNAUTHORIZED_ACTION, "Tentative de changement d'église");
			abort(403);
		}

		auth()->user()->update(['current_church' => $church->id]);

		Log::create(LogActionTypeEnum::OTHERS, "Changement d'église", $church->name);

		return back()->with("success", __("Switch effectué avec succès"));
	}

	public function select(): View
	{
		if (!auth()->user()->role->isAbove(TypeRoleEnum::SUPER_ADMIN)) {
			Log::create(LogActionTypeEnum::UNAUTHORIZED_ACTION, "Tentative de changement d'église");
			abort(403);
		}

		return view('churches.change')->with('churches', Church::query()
			->withoutGlobalScope(UserChurchDataOnly::class)
			->with(['responsable'])
			->get()
		);
	}
}
