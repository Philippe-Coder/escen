<?php

namespace App\Http\Controllers;

use App\Enums\LogActionTypeEnum;
use App\Http\Requests\ImpactFamilyRequest;
use App\Mail\ImpactFamilyNewPilotMail;
use App\Models\{Admin, ImpactFamily, Location, Log};
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Mail;
use Illuminate\View\View;

/**
 * Contrôleur responsable de la gestion des familles d'impact.
 */
class ImpactFamilyController extends Controller
{
	/**
	 * Affiche la liste des familles d'impact.
	 *
	 * @return View La vue avec la liste des familles d'impact.
	 */
	public function index(): View
	{
		return view('impact-families.index')
			->with('impactFamilies', ImpactFamily::query()->orderBy('name')->get());
	}

	/**
	 * Stocke une nouvelle famille d'impact dans la base de données.
	 *
	 * @param ImpactFamilyRequest $request Les données de la demande validées.
	 * @return RedirectResponse La redirection vers la liste des familles d'impact.
	 */
	public function store(ImpactFamilyRequest $request): RedirectResponse
	{
//		try {
//			$this->authorize('create', Department::class);
//		} catch (AuthorizationException) {
//			Log::create(LogActionTypeEnum::UNAUTHORIZED_ACTION, "Tentative non-autorisée de mise à jour d'un département");
//			abort(403);
//		}
		$locationId = $request->input('location') ?
			Location::firstOrCreate($request->input('location'), $request->input('coordinates', '0,0'))->getAttribute('id')
			: Location::emptyLocation()->getAttribute('id');

		/**
		 * @var ImpactFamily $impactFamily
		 */

		$impactFamily = ImpactFamily::query()->create([
			...$request->only(['name', 'host_name', 'host_email', 'host_phone', 'code']),
			// Crée ou récupère une localisation
			'location_id' => $locationId,
			'admin_id' => $request->input('leader'), // Récupère l'ID du leader
			'church_id' => $request->user()->church_id, // Récupère l'ID de l'église de l'utilisateur,
		]);

		if ($request->collect('co_pilots')->isNotEmpty())
			$impactFamily->coLeaderAdmins()->sync($request->collect('co_pilots'));

		if ($request->input('leader')) {
			Admin::query()->find($request->input('leader'))->update(["impact_family_id" => $impactFamily->id]);
			Mail::to($impactFamily->leader)->send(new ImpactFamilyNewPilotMail($impactFamily));
		}

		Log::create(LogActionTypeEnum::CREATE, "Création de la famille d'impact", $impactFamily->getAttribute('name'));

		return to_route('impact-families.index')->with('success', __('Impact Family created successfully'));
	}

	/**
	 * Affiche le formulaire de création d'une nouvelle famille d'impact.
	 *
	 * @return View La vue avec le formulaire de création.
	 */
	public function create(): View
	{
		try {
			$this->authorize('create', ImpactFamily::class);
		} catch (AuthorizationException) {
			Log::create(LogActionTypeEnum::UNAUTHORIZED_ACTION, "Tentative non-autorisée de création d'une famille d'impact");
			abort(403);
		}
		return view('impact-families.create')
			->with('impactFamily', new ImpactFamily())
			->with(
				'leaders',
				Admin::query()
					->where('church_id', request()->user()->church_id)
					->orderBy('lastname')
					->orderBy('firstname')
					->get(['id', 'lastname', 'firstname'])
			)->with(
				'coPilots',
				Admin::query()
					->where('church_id', request()->user()->church_id)
					->where(
						fn($builder) => $builder->orWhere('coLeaders', [])->orWhereNull('coLeaders')
					)
					->orderBy('lastname')
					->orderBy('firstname')
					->get(['id', 'lastname', 'firstname'])
			)
			->with('locations', Location::query()->orderBy('name')->pluck('name'));
	}

	/**
	 * Met à jour une famille d'impact existante dans la base de données.
	 *
	 * @param ImpactFamilyRequest $request Les données de la demande validées.
	 * @param ImpactFamily $impactFamily La famille d'impact à mettre à jour.
	 * @return RedirectResponse La redirection vers la liste des familles d'impact.
	 */
	public function update(ImpactFamilyRequest $request, ImpactFamily $impactFamily): RedirectResponse
	{
		$locationId = $request->input('location') ?
			Location::firstOrCreate($request->input('location'), $request->input('coordinates', '0,0'))->getAttribute('id')
			: Location::emptyLocation()->getAttribute('id');

		$impactFamily->update([
			...$request->only(['name', 'host_name', 'host_phone', 'host_email', 'code']),
			'admin_id' => $request->input('leader'),
			'location' => $locationId,
			'church_id' => $request->user()->church_id,
		]);

//		if ($request->collect('co_pilots')->isEmpty()) {
//			$impactFamily->update(["admin_ids" => null]);
//			$impactFamily->coLeaderAdmins()->update(["coLeaders" => null]);
//		} else {
		$impactFamily->coLeaderAdmins()->sync($request->collect('co_pilots')->toArray());
//		}

		if ($impactFamily->wasChanged("admin_id")) {
			Admin::query()->find($request->input('leader'))->update(['impact_family_id' => $impactFamily->id]);
			Mail::to($impactFamily->leader)->send(new ImpactFamilyNewPilotMail($impactFamily));
		}

		Log::create(LogActionTypeEnum::UPDATE, "Modification de la famille d'impact", $impactFamily->getAttribute('name'));
		return to_route('impact-families.index')->with('success', __('Impact Family updated successfully'));
	}

	/**
	 * Affiche les détails d'une famille d'impact spécifique.
	 *
	 * @param ImpactFamily $impactFamily La famille d'impact à afficher.
	 * @return View La vue avec les détails de la famille d'impact.
	 */
	public function show(ImpactFamily $impactFamily): View
	{
		return view('impact-families.show')->with('impactFamily', $impactFamily);
	}

	/**
	 * Affiche le formulaire d'édition d'une famille d'impact.
	 *
	 * @param ImpactFamily $impactFamily La famille d'impact à éditer.
	 * @return View La vue avec le formulaire d'édition.
	 */
	public function edit(ImpactFamily $impactFamily): View
	{
		try {
			$this->authorize('create', ImpactFamily::class);
		} catch (AuthorizationException) {
			Log::create(LogActionTypeEnum::UNAUTHORIZED_ACTION, "Tentative non-autorisée de mise à jour d'une famille d'impact");
			abort(403);
		}
		return view('impact-families.edit')
			->with(
				'leaders',
				Admin::query()
					->where('church_id', request()->user()->church_id)
					->orderBy('lastname')
					->orderBy('firstname')
					->get(['id', 'lastname', 'firstname'])
			)->with(
				'coPilots',
				Admin::query()
					->where('church_id', request()->user()->church_id)
					->where(
						fn($builder) => $builder->orWhere('coLeaders', [])->orWhereNull('coLeaders')
					)
					->orderBy('lastname')
					->orderBy('firstname')
					->get(['id', 'lastname', 'firstname'])
					->push(...$impactFamily->coLeaderAdmins)
					->whereNotNull()
			)
			->with('locations', Location::query()->orderBy('name')->pluck('name'))
			->with('impactFamily', $impactFamily);
	}

	/**
	 * Supprime une famille d'impact de la base de données.
	 *
	 * @param ImpactFamily $impactFamily La famille d'impact à supprimer.
	 * @return RedirectResponse La redirection vers la liste des familles d'impact.
	 */
	public function destroy(ImpactFamily $impactFamily): RedirectResponse
	{
		try {
			$this->authorize('create', $impactFamily);
		} catch (AuthorizationException) {
			Log::create(LogActionTypeEnum::UNAUTHORIZED_ACTION, "Tentative non-autorisée de suppression d'une famille d'impact");
			abort(403);
		}
		// Vérifie si des utilisateurs ou administrateurs sont associés à la famille d'impact
		if ($impactFamily->userMembers->isNotEmpty() || $impactFamily->adminMembers->isNotEmpty()) {
			return back()->with('error', getSentence('non-deletable-resource'));
		}

		Log::create(LogActionTypeEnum::DELETE, "Suppression de la famille d'impact", $impactFamily->getAttribute('name'));

		$impactFamily->delete(); // Supprime la famille d'impact
		return to_route('impact-families.index')->with('success', __('Impact Family deleted successfully'));
	}
}
