<?php

namespace App\Http\Controllers;

use App\Http\Requests\TitleRequest;
use App\Models\Title;
use Illuminate\Http\{RedirectResponse, Response};
use Illuminate\View\View;

class TitleController extends Controller
{
	public function index(): View
	{
		return view('titles.index')->with(
			'titles',
			Title::query()->withCount('holders')->orderBy('name')->get()
		);
	}

	public function store(TitleRequest $request): RedirectResponse
	{

		Title::query()->firstOrCreate([
			'name' => $request->input('name'),
		]);

		return to_route('titles.index')->with('success', __('Le titre a été créé avec succès.'));
	}

	public function destroy(Title $title): RedirectResponse
	{
		if ($title->holders()->exists())
			return back()->with('warning', getSentence("non-deletable-resource", request()->user()->locale));

		$title->delete();
		return to_route('titles.index')->with('success', __('Le titre a été supprimé avec succès.'));
	}

	public function holders(Title $title): Response
	{
		$users = $title
			->holders()
			->with('church')
			->get()
			->each(function ($user) {
				$user->churchName = $user->church->name;
				$user->createdAt = formatDateBasedOnLocale($user->created_at);
				$user->fullName = $user->getFullName();
				return $user;
			})
			->groupBy('churchName');

		return __200(data: ['data' => $users]);
	}
}
