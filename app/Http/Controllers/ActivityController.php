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

	private const FOLDER = 'activities';

	public function index(): View
	{
		return view('activities.index')->with('activities', Activity::query()
			->with('program')
			->with('location')
			->orderByDesc('date')
			->get());
	}

	public function create(): View
	{
		return view('activities.create')
			->with('defaultProgram', Program::query()->firstWhere('slug', request()->query('program'))?->getAttribute('id'))
			->with('programs', Program::all())
			->with('locations', Location::query()->pluck('name'))
			->with('oldNames', Activity::query()->pluck('name'))
			->with('activity', new Activity());
	}

	public function store(ActivityRequest $request): RedirectResponse
	{
		$location = Location::query()->firstOrCreate(['name' => $request->input('location')]);

		Activity::query()->create([
			...$request->only(['name', 'program_id', 'content', 'maps_location']),
			'location_id' => $location->getAttribute('id'),
			'date' => $request->date('date'),
			'church_id' => auth()->user()->church_id,
		]);

//		foreach ($request->file('images') as $key => $image) {
//			$activity->images()->create([
//				'image_path' => $this->storeFile($request, 'images.' . $key, self::FOLDER)
//			]);
//		}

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
			->with('oldNames', Activity::query()->pluck('name'))
			->with('locations', Location::query()->pluck('name'))
			->with('activity', $activity);
	}

	public function update(ActivityRequest $request, Activity $activity): RedirectResponse
	{
		$location = Location::query()->firstOrCreate(['name' => $request->input('location')]);

		$activity->update([
			...$request->all(),
			'location_id' => $location->getAttribute('id'),
		]);

		return to_route('activities.show', $activity)->with('success', __('Activité mise à jour avec succès'));
	}

	public function destroy(Activity $activity): RedirectResponse
	{
		if ($activity->trajets->isNotEmpty()) {
			return back()->with('warning', getSentence('sentences.non-deletable-resource', request()->user()->locale));
		}

		$activity->images->each(fn(Image $image) => $this->deleteFile($image->getAttribute('image_path')));

		$activity->images()->delete();
		$activity->delete();
		return to_route('activities.index')->with('success', __('Activité supprimée avec succès'));
	}
}
