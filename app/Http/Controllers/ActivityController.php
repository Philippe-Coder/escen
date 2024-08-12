<?php

namespace App\Http\Controllers;

use App\Http\Requests\ActivityRequest;
use App\Models\{Activity, Image, Location, Program};
use App\Traits\File\FileManagementTrait;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class ActivityController extends Controller
{

	use FileManagementTrait;

	public function index(): View
	{
		return view('activities.index')->with('activities', Activity::query()->with('program')->get());
	}

	public function create(): View
	{
		return view('activities.create')
			->with('defaultProgram', Program::query()->firstWhere('slug', request()->query('program'))?->getAttribute('id'))
			->with('programs', Program::all())
			->with('locations', Location::query()->pluck('name'))
			->with('activity', new Activity());
	}

	public function store(ActivityRequest $request): RedirectResponse
	{
		$location = Location::query()->firstOrCreate(['name' => $request->input('location')]);

		Activity::query()->create([
			...$request->only(['name', 'program_id', 'content', 'maps_location']),
			'location_id' => $location->getAttribute('id')
		]);

		return to_route('activities.index')->with('success', __('Activité ajoutée avec succès'));
	}

	public function show(Activity $activity): View
	{
		return view('activities.show')->with('activity', $activity);
	}

	public function edit(Activity $activity): View
	{
		return view('activities.edit')
			->with('programs', Program::all())
			->with('locations', Location::query()->pluck('name'))
			->with('activity', $activity);
	}

	public function update(ActivityRequest $request, Activity $activity): RedirectResponse
	{
		$activity->update($request->all());
		return to_route('activities.show', $activity)->with('success', __('Activité mise à jour avec succès'));
	}

	public function destroy(Activity $activity): RedirectResponse
	{
		if ($activity->trajets->isNotEmpty()) {
			return back()->with('warning', __(config('sentences.non-deletable-resource')));
		}

		$activity->images->each(fn(Image $image) => $this->deleteFile($image->getAttribute('image_path')));

		$activity->delete();
		return to_route('activities.index')->with('success', __('Activité supprimée avec succès'));
	}
}
