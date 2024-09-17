<?php

namespace App\Http\Controllers;

use App\Models\Title;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TitleController extends Controller
{
	public function index(): View
	{
		return view('titles.index')->with(
			'titles',
			Title::query()
				->withCount('holders')
				->orderBy('name')
		);
	}

	public function store(Request $request): RedirectResponse
	{
		$request->validate([
			'name' => ['required', 'string', 'max:255'],
		]);

		Title::query()->create($request->only('name'));

		return to_route('titles.index')->with('success', __('Le titre a été créé avec succès.'));
	}

	public function create(): View
	{
		return view('titles.create')->with('title', new Title);
	}

	public function show(Title $title): View
	{
		return view('titles.show')->with('title', $title);
	}

	public function edit(Title $title): View
	{
		return view('titles.edit')->with('title', $title);
	}

	public function update(Request $request, Title $title): RedirectResponse
	{
		$request->validate([
			'name' => ['required', 'string', 'max:255'],
		]);

		$title->update($request->only('name'));

		return to_route('titles.index')->with('success', __('Le titre a été mis à jour avec succès.'));
	}

	public function destroy(Title $title): RedirectResponse
	{
		if ($title->holders()->exists())
			return back()->with('warning', getSentence("non-deletable-resource", request()->user()->locale));

		$title->delete();
		return to_route('titles.index')->with('success', __('Le titre a été supprimé avec succès.'));
	}
}
