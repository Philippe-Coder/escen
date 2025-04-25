<?php

namespace App\Http\Controllers;

use App\Enums\GenderEnum;
use App\Enums\LogActionTypeEnum;
use App\Enums\TypeRoleEnum;
use App\Http\Requests\AdminRequest;
use App\Mail\AdminCreateMail;
use App\Models\{Admin, Church, Department, Historical, ImpactFamily, Log, Title};
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\{Hash, Mail};
use Illuminate\Support\Str;
use Illuminate\View\View;

class AdminController extends Controller
{
	/**
	 * Affiche la liste des administrateurs.
	 *
	 * @return View
	 */
	public function index(): View
	{
		return view('stars.index')->with(
			'stars',
			Admin::query()
//				->withCount(['validated'])
				->with('department')
				->with('church')
				->when(($user = request()->user())->role !== TypeRoleEnum::SUPER_ADMIN, fn($builder) => $builder->where('church_id', $user->church_id))
				->get()
		);
	}

	/**
	 * Crée un nouvel administrateur et envoie un e-mail de notification.
	 *
	 * @param AdminRequest $request
	 * @return RedirectResponse
	 */
	public function store(AdminRequest $request): RedirectResponse
	{

		/** @var Admin $admin */
		$admin = Admin::query()->create([
			...$request->only([
				'lastname',
				'firstname',
				'email',
				'phone',
				'department_id',
				'gender'
			]),
			'password' => Hash::make($password = Str::random(8)),
			'role' => TypeRoleEnum::ADMIN,
			'locale' => ($user = $request->user())->locale,
			'church_id' => $request->input("church_id", $user->church_id)
		]);

		$admin->titles()->sync($request->collect('titles')->toArray());
		if ($admin->department_id) {
			Historical::performDepartmentChanging(null, $admin->department_id, $admin->id);
		}

		if ($admin->impactFamily_id) {
			Historical::performImpactFamilyChanging(null, $admin->impactFamily_id, $admin->id);
		}

		Mail::to($admin)->send(new AdminCreateMail(
			$admin->getAttribute('locale'),
			$admin->getFullName(),
			$admin->getAttribute('email'),
			$password
		));

		return to_route('stars.index')->with('success', __('STAR ajouté avec succès'));
	}

	/**
	 * Affiche le formulaire de création d'un administrateur.
	 *
	 * @return View
	 */
	public function create(): View
	{
		return view('stars.create')
			->with('star', new Admin())
			->with('departments', Department::all())
			->with('titles', Title::all())
			->with('impactFamilies', ImpactFamily::all())
			->with('churches', Church::all())
			->with('roles', request()->user()->role->getBellow())
			->with('genders', GenderEnum::all());
	}

	/**
	 * Affiche les détails d'un administrateur.
	 *
	 * @param Admin $star
	 * @return View
	 */
	public function show(Admin $star): View
	{
		return view('stars.show')
			->with('star', $star)
			->with('departments', Department::all());
	}

	/**
	 * Affiche le formulaire d'édition d'un administrateur.
	 *
	 * @param Admin $star
	 * @return View
	 */
	public function edit(Admin $star): View
	{
		try {
			$this->authorize('edit', $star);
		} catch (AuthorizationException) {
			Log::create(
				LogActionTypeEnum::UNAUTHORIZED_ACTION,
				'Tentative non-autorisée de modification du STAR',
				$star->getFullName()
			);
			abort(403);
		}
		return view('stars.edit')
			->with('departments', Department::all())
			->with('impactFamilies', ImpactFamily::all())
			->with('titles', Title::all())
			->with('churches', Church::all())
			->with('star', $star)
			->with('roles', request()->user()->role->getBellow())
			->with('genders', GenderEnum::all());
	}

	/**
	 * Met à jour les informations d'un administrateur.
	 *
	 * @param AdminRequest $request
	 * @param Admin $star
	 * @return RedirectResponse
	 */
	public function update(AdminRequest $request, Admin $star): RedirectResponse
	{
		$star->titles()->sync($request->collect('titles')->toArray());
		$star->update($request->except('_token', 'titles'));

		if ($star->wasChanged('church_id')) {
			$star->administeredDepartment()->update(['admin_id' => null]);
			$star->administeredImpactFamily()->update(['admin_id' => null]);

			$star->update([
				'department_id' => null,
				'impact_family_id' => null,
			]);

			Historical::performChurchChanging(
				$star->getOriginal('church_id'),
				$star->church_id,
				$star->id
			);

			Log::create(LogActionTypeEnum::UPDATE, "Changement de campus", $star->getFullName());
		}

		if ($star->wasChanged('department_id')) {
			Historical::performDepartmentChanging(
				$star->getOriginal('department_id'),
				$star->department_id,
				$star->id
			);
		}

		if ($star->wasChanged('impact_family_id')) {
			Historical::performImpactFamilyChanging(
				$star->getOriginal('impact_family_id'),
				$star->impactFamily_id,
				$star->id
			);
		}

		Log::create(LogActionTypeEnum::UPDATE, "Changement des informations de STAR", $star->getFullName());
		return to_route('stars.index')->with('success', __('Informations modifiée avec succès'));
	}

	/**
	 * Supprime un administrateur.
	 *
	 * @param Admin $star
	 * @return RedirectResponse
	 */
	public function destroy(Admin $star): RedirectResponse
	{
		try {
			$this->authorize('destroy', $star);
		} catch (AuthorizationException) {
			Log::create(
				LogActionTypeEnum::UNAUTHORIZED_ACTION,
				'Tentative non-autorisée de suppression du STAR',
				$star->getFullName()
			);
		}

		if ($star->validated->isNotEmpty() or $star->administeredDepartment) {
			return back()->with('warning', getSentence('non-deletable-resource'));
		}

		$star->titles()->detach();
		$star->delete();

		return to_route('stars.index')->with('success', __('Compte supprimé avec succès'));
	}

	public function timeline(Admin $star): View
	{
		return view("stars.timeline", compact('star'));
	}
}
