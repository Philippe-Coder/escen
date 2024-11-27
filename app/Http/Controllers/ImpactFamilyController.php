<?php

namespace App\Http\Controllers;

use App\Http\Requests\ImpactFamilyRequest;
use App\Models\Admin;
use App\Models\ImpactFamily;
use App\Models\Location;
use Illuminate\Http\RedirectResponse;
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
		ImpactFamily::query()->create([
			...$request->only('name'), // Récupère uniquement le champ 'name'
			// Crée ou récupère une localisation
			'location_id' => Location::firstOrCreate($request->input('location'), $request->input('coordinates'))->getAttribute('id'),
			'admin_id' => $request->input('leader'), // Récupère l'ID du leader
			'church_id' => $request->user()->church_id // Récupère l'ID de l'église de l'utilisateur
		]);

		return to_route('impact-families.index')->with('success', __('Impact Family created successfully'));
	}

	/**
	 * Affiche le formulaire de création d'une nouvelle famille d'impact.
	 *
	 * @return View La vue avec le formulaire de création.
	 */
	public function create(): View
	{
		return view('impact-families.create')
			->with('impactFamily', new ImpactFamily())
			->with('leaders', Admin::query()
				->where('church_id', request()->user()->church_id)
				->orderBy('lastname')
				->orderBy('firstname')
				->get(['id', 'lastname', 'firstname'])
			)
			->with('locations', Location::query()->orderBy('name')->pluck('name'));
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
		return view('impact-families.edit')
			->with('leaders', Admin::query()
				->where('church_id', request()->user()->church_id)
				->orderBy('lastname')
				->orderBy('firstname')
				->get(['id', 'lastname', 'firstname'])
			)
			->with('locations', Location::query()->orderBy('name')->pluck('name'))
			->with('impactFamily', $impactFamily);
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
		$impactFamily->update([
			'name' => $request->only('name'),
			'admin_id' => $request->only('leader'),
			// Crée ou récupère une localisation
			'location' => Location::firstOrCreate($request->input('location'), $request->input('coordinates'))->getAttribute('id'),
			'church_id' => $request->user()->church_id,
		]);
		return to_route('impact-families.index')->with('success', __('Impact Family updated successfully'));
	}

	/**
	 * Supprime une famille d'impact de la base de données.
	 *
	 * @param ImpactFamily $impactFamily La famille d'impact à supprimer.
	 * @return RedirectResponse La redirection vers la liste des familles d'impact.
	 */
	public function destroy(ImpactFamily $impactFamily): RedirectResponse
	{
		// Vérifie si des utilisateurs ou administrateurs sont associés à la famille d'impact
		if ($impactFamily->userMembers->isNotEmpty() || $impactFamily->adminMembers->isNotEmpty()) {
			return back()->with('error', __('non-deletable-resource'));
		}
		$impactFamily->delete(); // Supprime la famille d'impact
		return to_route('impact-families.index')->with('success', __('Impact Family deleted successfully'));
	}
}
