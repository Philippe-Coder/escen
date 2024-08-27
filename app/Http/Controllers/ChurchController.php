<?php

namespace App\Http\Controllers;

use App\Http\Requests\ChurchRequest;
use App\Models\{Admin, Church};
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class ChurchController extends Controller
{

	public function index(): View
	{
		return view('churches.index')->with('churches', Church::query()->with('responsable')->get());
	}

	public function create(): View
	{
		return view('churches.create')
			->with('responsables', request()->user()->fromMyChurch())
			->with('church', new Church);
	}

	public function store(ChurchRequest $request): RedirectResponse
	{
		Church::query()->create([
			...$request->only('name'),
			'admin_id' => $request->input('responsable')
		]);

		return to_route('churches.index')->with('success', __('Église ajoutée avec succès'));
	}

	public function show(Church $church): View
	{
		return view('churches.show')->with('church', $church);
	}

	public function edit(Church $church): View
	{
		return view('churches.edit')
			->with('responsables', $church->stars->add( ...request()->user()->fromMyChurch()))
			->with('church', $church);
	}

	public function update(ChurchRequest $request, Church $church): RedirectResponse
	{
		$oldAdminId = $church->getAttribute('admin_id');

		$church->update($request->all());

		// Si on a changé l'administrateur de l'église
		if ($oldAdminId !== ($newAdminId = $church->getAttribute('admin_id'))) {
			Admin::query()
				->firstWhere('id', $newAdminId)
				->update(['church_id' => $church->getAttribute('id')]);
		}
		return to_route('churches.show', $church)->with('success', __('Église modifiée avec succès'));
	}

	public function destroy(Church $church): RedirectResponse
	{
		if ($church->programs->isNotEmpty() or $church->getAttribute('id') == 1) {
			return back()->with('warning', __(config('sentences.non-deletable-resource')));
		}

		// Ré-affection du responsable dans l'église de base qui ne peut être supprimée
		$church->responsable->update(['church_id' => 1]);

		$church->delete();
		return back()->with('success', __('Église supprimée avec succès'));
	}
}
