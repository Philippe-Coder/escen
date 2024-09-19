<?php

namespace App\Http\Controllers;

use App\Http\Requests\TitleRequest;
use App\Models\Title;
use Illuminate\Http\{RedirectResponse};
use Illuminate\View\View;

class TitleController extends Controller
{
	public function index(): View
	{
		return view('titles.index')->with(
			'titles',
			Title::query()
				->with('holders.church')
				->orderBy('name')->get()
		);
	}

	public function store(TitleRequest $request): RedirectResponse
	{
		Title::query()->firstOrCreate([
			'name' => $request->input('name'),
		]);

		return to_route('titles.index')->with('success', __('Le titre a été créé avec succès.'));
	}

	public function show(Title $title): View
	{
		return view('titles.show')->with('title', $title->load('holders.church'));
	}

	public function update(TitleRequest $request, Title $title): RedirectResponse
	{
		$title->update($request->only('name'));
		return back()->with('success', __("Intitulé du titre mis à jour avec succès"));
	}

	public function destroy(Title $title): RedirectResponse
	{
		if ($title->holders()->exists())
			return back()->with('warning', getSentence("non-deletable-resource", request()->user()->locale));

		$title->delete();
		return to_route('titles.index')->with('success', __('Le titre a été supprimé avec succès.'));
	}
}
