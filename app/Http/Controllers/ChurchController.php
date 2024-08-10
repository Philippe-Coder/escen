<?php

namespace App\Http\Controllers;

use App\Http\Requests\ChurchRequest;
use App\Models\{Church, User};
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
			->with('responsables', User::all())
			->with('church', new Church);
	}

	public function store(ChurchRequest $request): RedirectResponse
	{
		Church::query()->create([
			...$request->only('name'),
			'user_id' => $request->input('responsable')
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
			->with('responsables', User::all())
			->with('church', $church);
	}

	public function update(ChurchRequest $request, Church $church): RedirectResponse
	{
		$church->update($request->all());
		return back()->with('success', __('Église modifiée avec succès'));
	}

	public function destroy(Church $church): RedirectResponse
	{
		if ($church->programs->isNotEmpty()) {
			return back()->with('warning', __("Impossible de supprimer cette données car d'autres dépendent de son existence"));
		}

		$church->delete();
		return back()->with('success', __('Église supprimée avec succès'));
	}
}
