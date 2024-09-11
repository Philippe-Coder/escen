<?php

namespace App\Http\Controllers;

use App\Enums\ActivityScopesEnum;
use App\Http\Requests\ActivityRequest;
use App\Http\Resources\DepartmentResource;
use App\Models\{Activity, Department, Image, ImpactFamily, Location, Program};
use App\Traits\File\FileManagementTrait;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Http\Response;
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

	public function store(ActivityRequest $request): RedirectResponse
	{
		$location = Location::firstOrCreate($request->input('location'), $request->input('coordinates'));

		Activity::query()->create([
			...$request->only(['name', 'program_id', 'content', 'maps_location', 'youtube', 'instagram', 'facebook']),
			'location_id' => $location->getAttribute('id'),
			'date' => $request->date('date'),
			'church_id' => $request->user()->church_id,
		]);

//		foreach ($request->file('images') as $key => $image) {
//			$activity->images()->create([
//				'image_path' => $this->storeFile($request, 'images.' . $key, self::FOLDER)
//			]);
//		}

		return to_route('activities.index')->with('success', __('Activité ajoutée avec succès'));
	}

	public function create(): View
	{
//		$parentables->dd();
		return view('activities.create')
			->with('defaultProgram', Program::query()->firstWhere('slug', request()->query('program'))?->getAttribute('id'))
			->with('programs', Program::all())
			->with('locations', Location::query()->pluck('name'))
			->with('oldNames', Activity::query()->pluck('name'))
			->with('scopes', ActivityScopesEnum::cases())
//			->with(compact('parentables'))
			->with('activity', new Activity());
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
			->with('scopes', ActivityScopesEnum::cases())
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

	public function getScopes(string $scope): AnonymousResourceCollection|Response
	{
		if ($scope === 'Un département') {
			return DepartmentResource::collection(request()->user()
				->church->departments()
				->orderBy('name')->get()
			);
		} elseif ($scope === "Une Famille d'Impact") {
			return DepartmentResource::collection(request()->user()
				->church->impactFamilies()
				->orderBy('name')->get()
			);
		} else
			return __200(data: ['data' => ["sdfdsf"]]);
	}

	public function getParentables(): Response
	{
		$callBack = function ($parent, $type) {
			$parent->type = $type;
			$parent->shortType = str($type)->upper()->charAt(0);

			return $parent;
		};

		$parentables = Department::query()->select('id', 'name')->get()->map(fn($department) => $callBack($department, 'departments'));
		$parentables->add(...ImpactFamily::query()->select('id', 'name')->get()->map(fn($impactFamily) => $callBack($impactFamily, 'impact_Families')));

		return __200(data: ['data' => $parentables]);
	}
}
