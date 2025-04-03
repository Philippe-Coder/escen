<?php

namespace App\Http\Controllers;

use App\Enums\LogActionTypeEnum;
use App\Http\Requests\DepartmentRequest;
use App\Models\{Department, Log, User};
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

/**
 * Contrôleur responsable de la gestion des départements.
 */
class DepartmentController extends Controller
{
	/**
	 * Affiche la liste des départements.
	 *
	 * @return View La vue avec la liste des départements.
	 */
	public function index(): View
	{
		return view('departments.index')->with('departments', Department::query()
			->with('leader') // Charge le leader de chaque département
			->get()
		);
	}

	/**
	 * Stocke un nouveau département dans la base de données.
	 *
	 * @param DepartmentRequest $request Les données de la demande validées.
	 * @return RedirectResponse La redirection vers la liste des départements.
	 */
	public function store(DepartmentRequest $request): RedirectResponse
	{
		try {
			$this->authorize('create', Department::class);
		} catch (AuthorizationException) {
			Log::create(LogActionTypeEnum::UNAUTHORIZED_ACTION, "Tentative non-autorisée de création d'un département");
			abort(403);
		}
		/**
		 * @var Department $department
		 */
		// Crée un nouveau département avec les données validées
		$department = Department::query()->create([
			...$request->only('name', 'admin_id', 'acronym'), // Récupère uniquement les champs 'name' et 'admin_id'
			'church_id' => $request->user()->church_id // Associe le département à l'église de l'utilisateur
		]);

		// Met à jour le leader du département pour l'associer à celui-ci
		$department->leader()?->update(['department_id' => $department->getAttribute('id')]);

		Log::create(LogActionTypeEnum::CREATE, "Enregistrement du département $department->name");
		return to_route('departments.index')->with('success', __('Département ajouté avec succès'));
	}

	/**
	 * Affiche le formulaire de création d'un nouveau département.
	 *
	 * @return View La vue avec le formulaire de création.
	 */
	public function create(): View
	{
		try {
			$this->authorize('create', Department::class);
		} catch (AuthorizationException) {
			Log::create(LogActionTypeEnum::UNAUTHORIZED_ACTION, "Tentative non-autorisée de création d'un département");
			abort(403);
		}
		return view('departments.create')
			->with('department', new Department()) // Crée une nouvelle instance de Département
			->with('responsables', request()->user()->fromMyChurch()); // Récupère les responsables de l'église de l'utilisateur
	}

	/**
	 * Met à jour un département existant dans la base de données.
	 *
	 * @param DepartmentRequest $request Les données de la demande validées.
	 * @param Department $department Le département à mettre à jour.
	 * @return RedirectResponse La redirection vers la liste des départements.
	 */
	public function update(DepartmentRequest $request, Department $department): RedirectResponse
	{
		try {
			$this->authorize('update', Department::class);
		} catch (AuthorizationException) {
			Log::create(LogActionTypeEnum::UNAUTHORIZED_ACTION, "Tentative non-autorisée de modification d'un département", $department->name);
			abort(403);
		}
		// Met à jour le département avec les nouvelles données
		$department->update($request->all());
		$department->fresh();
		if (($adminId = $request->input('admin_id')) && $adminId !== $department->getAttribute('admin_id')) {
			User::query()->find($adminId)->update(['department_id' => $department->getAttribute('id')]);
		}

		return to_route('departments.index')->with('success', __('Département modifié avec succès'));
	}

	/**
	 * Affiche les détails d'un département spécifique.
	 *
	 * @param Department $department Le département à afficher.
	 * @return View La vue avec les détails du département.
	 */
	public function show(Department $department): View
	{
		return view('departments.show')->with('department', $department);
	}

	/**
	 * Affiche le formulaire d'édition d'un département.
	 *
	 * @param Department $department Le département à éditer.
	 * @return View La vue avec le formulaire d'édition.
	 */
	public function edit(Department $department): View
	{
		try {
			$this->authorize('create', Department::class);
		} catch (AuthorizationException) {
			Log::create(LogActionTypeEnum::UNAUTHORIZED_ACTION, "Tentative non-autorisée de mise à jour d'un département", $department->name);
			abort(403);
		}
		return view('departments.edit')
			->with('department', $department) // Passe le département à éditer
			->with('responsables', request()->user()->fromMyChurch()); // Récupère tous les administrateurs
	}

	/**
	 * Supprime un département de la base de données.
	 *
	 * @param Department $department Le département à supprimer.
	 * @return RedirectResponse La redirection vers la liste des départements.
	 */
	public function destroy(Department $department): RedirectResponse
	{
		try {
			$this->authorize('destroy', Department::class);
		} catch (AuthorizationException) {
			Log::create(LogActionTypeEnum::UNAUTHORIZED_ACTION,
				"Tentative non-autorisée de suppression du département",
				$department->name
			);
			abort(403);
		}
		// Vérifie si le département a des étoiles associées
		if ($department->stars->isNotEmpty()) {
			return back()->with('warning', __(config('sentences.non-deletable-resource')));
		}

		Log::create(LogActionTypeEnum::DELETE,
			"Suppression du département",
			$department->name
		);
		// Supprime le département
		$department->delete();
		return to_route('departments.index')->with('success', __('Département supprimé avec succès'));
	}
}
