<?php

namespace App\Http\Controllers;

use App\Enums\{ActivityStatusEnum, LogActionTypeEnum, ProgramTypeEnum, TypeImageEnum};
use App\Http\Requests\{ActivityRequest, SearchInDateIntervalRequest};
use App\Jobs\CancelTrajetBasedOnItActivityJob;
use App\Jobs\NotifyConcernedPeopleJob;
use App\Models\{Activity, Activityable, Department, ImpactFamily, Location, Log, Program, Room, User};
use App\Notifications\Activities\ActivityCanceledNotification;
use App\Notifications\Activities\NewActivityPlannedNotification;
use App\Traits\File\FileManagementTrait;
use Illuminate\Database\Eloquent\{Builder, Collection as EloquentCollection};
use Illuminate\Http\{RedirectResponse, Request, Response};
use Illuminate\Support\Collection;
use Illuminate\View\View;
use stdClass;

class ActivityController extends Controller
{

	use FileManagementTrait;

	private const FOLDER = 'activities';

	public function index(): View
	{
		return view('activities.index')->with('activities', Activity::query()
			->with('program')
			->with('room')
			->with('location')
			->orderByDesc('date')
			->get()
		)->with('start', 0)
			->with('end', 0)
			->with('type')
			->with('status', ActivityStatusEnum::all())
			->with('defaultStatus', '*')
			->with('direction', 'asc');
	}

	public function store(ActivityRequest $request): RedirectResponse
	{
		/**
		 * @var Activity $activity
		 */
		$activity = Activity::query()->create([
			...$request->only(['name', 'program_id', 'content', 'youtube', 'instagram', 'facebook']),
			'location_id' => Location::firstOrCreate(
				$request->input('location'),
				$request->input('coordinates')
			)->getAttribute('id'),
			'date' => $request->date('date'),
			'end_datetime' => $request->date('end_datetime'),
			'church_id' => $request->user()->church_id,
			'room_id' => $request->input('room') ? Room::firstOrCreate($request->input('room'))->getAttribute('id') : null,
			'is_online' => $request->collect('types')->contains('online'),
			'is_in_person' => $request->collect('types')->contains('in_person'),
		]);

		if ($request->hasFile('image')) {
			$activity->image()->create([
				'image_path' => $this->storeFile($request, 'image', self::FOLDER),
				'type' => TypeImageEnum::IMAGE
			]);
		}

		$this->saveActivityables(
			$request->collect('departments'),
			$request->collect('impactFamilies'),
			$activity
		);

		Log::create(LogActionTypeEnum::CREATE, "Ajout d'une activité", $request->input('name'));
		return to_route('activities.index')->with('success', __('Activité ajoutée avec succès'));
	}

	public function create(): View
	{
		/**
		 * @var Program $defaultProgram
		 */
		$defaultProgram = Program::query()->firstWhere('slug', request()->query('program'));

		return view('activities.create')
			->with('defaultProgram', $defaultProgram?->getAttribute('id'))
			->with('defaultRoom', $defaultProgram?->room?->name)
			->with('defaultStartHour', $defaultProgram?->nextPlanning()->startDateTime)
			->with('defaultEndHour', $defaultProgram?->nextPlanning()->endDateTime)
			->with('defaultInPerson', in_array('in_person', $defaultProgram?->types ?? []))
			->with('defaultOnline', in_array('online', $defaultProgram?->types ?? []))
			->with('types', $defaultProgram?->types)
			->with('programs', Program::all())
			->with('locations', Location::query()->pluck('name'))
			->with('rooms', Room::query()->pluck('name'))
			->with('oldNames', Activity::query()->pluck('name'))
			->with('activity', new Activity());
	}

	/**
	 * @param Collection|EloquentCollection $departments
	 * @param Collection|EloquentCollection $impactFamilies
	 * @param Activity $activity
	 * @return void
	 */
	/**
	 * Save the activityables associated with the activity
	 *
	 * @param EloquentCollection|Collection $departments
	 * @param EloquentCollection|Collection $impactFamilies
	 * @param Activity $activity
	 * @return void
	 */
	public static function saveActivityables(EloquentCollection|Collection $departments, EloquentCollection|Collection $impactFamilies, Activity $activity): void
	{

		if ($departments->doesntContain("*")) {
			$departments = Department::query()->whereIn("id", $departments->toArray())->pluck("id");
		} else {
			$departments = Department::query()->pluck("id");
		}


		if ($impactFamilies->doesntContain("*")) {
			$impactFamilies = ImpactFamily::query()->whereIn("id", $impactFamilies->toArray())->pluck("id");
		} else {
			$impactFamilies = ImpactFamily::query()->pluck("id");
		}

		// Get the church_id from the activity
		$churchId = $activity->getAttribute('church_id');

		// Create a collection to store the activityables
		$activityables = collect();

		// If there are departments, add them to the collection
		if ($departments->isNotEmpty()) {
			$activityables->add($departments->map(function ($item) use ($churchId) {
				// If the item is not null
				if (!is_null($item)) {
					// Create a new activityable with the department data
					return new Activityable([
						'church_id' => $churchId,
						'activityable_type' => Department::class,
						'activityable_id' => $item,
					]);
				}
				// Return null if the item is null
				return null;
			}));
		}

		// If there are impact families, add them to the collection
		if ($impactFamilies->isNotEmpty()) {
			$activityables->add($impactFamilies->map(function ($item) use ($churchId) {
				// If the item is not null
				if (!is_null($item)) {
					// Create a new activityable with the impact family data
					return new Activityable([
						'church_id' => $churchId,
						'activityable_type' => ImpactFamily::class,
						'activityable_id' => $item,
					]);
				}
				// Return null if the item is null
				return null;
			}));
		}

		// Get the not null data from the collection
		$data = [];
		if (($notNullData = $activityables->where(fn($collection) => $collection->whereNotNull()->isNotEmpty()))->isNotEmpty()) {
			$data = $notNullData->flatten();
		}

		// Delete the old activityables
		$activity->activityables()->delete();

		// Save the new activityables
		if (count($data) > 0)
			$activity->activityables()->saveMany($data);
	}

	public function show($id): View
	{
		$activity = Activity::findOrFail($id);
		return view('activities.show')->with('activity', $activity);
	}

	public function edit($id): View
	{
		$activity = Activity::findOrFail($id);
		$activity->load(['location', 'image', 'room', 'program']);
    	$defaultProgram = $activity->program;
		return view('activities.edit')
			->with('defaultProgram', $defaultProgram?->getAttribute('id'))
			->with('defaultRoom', $activity->room?->name ?? $defaultProgram?->room?->name)
			->with('defaultStartHour', $defaultProgram?->nextPlanning()->startDateTime)
			->with('defaultEndHour', $defaultProgram?->nextPlanning()->endDateTime)
			->with('defaultInPerson', in_array('in_person', $defaultProgram?->types ?? []))
			->with('defaultOnline', in_array('online', $defaultProgram?->types ?? []))
			->with('types', $defaultProgram?->types)
			->with('programs', Program::all())
			->with('oldNames', Activity::query()->pluck('name'))
			->with('locations', Location::query()->pluck('name'))
			->with('activity', $activity)
			->with('rooms', Room::query()->pluck('name'));
	}

	public function destroy(Activity $activity): RedirectResponse
	{
		if ($activity->trajets->isNotEmpty()) {
			return back()->with('warning', getSentence('non-deletable-resource', request()->user()->locale));
		}

		if ($activity->status === ActivityStatusEnum::COMING) {
			NotifyConcernedPeopleJob::dispatch(
				$activity->load('activityables'),
				new ActivityCanceledNotification(
					User::query()->first(), // Juste pour simuler un objet de type User. Il est écrasé dans le job
					$activity
				)
			);
		}

		$activity->image()->delete();
		$activity->activityables()->delete();

		Log::create(LogActionTypeEnum::DELETE, "Suppression d'une activité", details: $activity->name);
		$activity->delete();

		return to_route('activities.index')->with('success', __('Activité supprimée avec succès'));
	}

	public function getParentables(): Response
	{
		$callBack = function ($parent, $type) {
			$parent->type = $type;
			$parent->shortType = getFirstCharacters($type);

			return $parent;
		};

		$church = new stdClass();

		$church->id = ($userChurch = request()->user()->church)->id;
		$church->name = $userChurch->name;
		$church->type = 'churches';
		$church->shortType = getFirstCharacters('churches');

		$department = new stdClass();

		$department->id = "*";
		$department->name = __("Tous les départements");
		$department->type = 'departments';
		$department->shortType = '*';

		$impactFamily = new stdClass();

		$impactFamily->id = '*';
		$impactFamily->name = __("Toutes les familles d'impact");
		$impactFamily->type = 'impact_Families';
		$impactFamily->shortType = '*';

		$parentables = collect([$church, $department, $impactFamily]);

		Department::query()->select('id', 'name')->get()
			->map(fn($department) => $callBack($department, 'departments'))
			->each(fn($department) => $parentables->add($department));

		ImpactFamily::query()->select('id', 'name')->get()
			->map(fn($impactFamily) => $callBack($impactFamily, 'impact_Families'))
			->each(fn($impactFamily) => $parentables->add($impactFamily));

		return __200(data: ['data' => $parentables]);
	}

	public function search(SearchInDateIntervalRequest $request): View
	{
		$query = Activity::query()->with('program')->with('location');

		$query->when($request->date("start"), fn($builder) => $builder->whereDate('date', '>=', $request->date('start')));
		$query->when($request->date("end"), fn($builder) => $builder->whereDate('date', '<=', $request->date('end')));

		$query->when($request->input('direction') === 'asc', fn(Builder $builder) => $builder->orderBy('date'));
		$query->when($request->input('direction') === 'desc', fn(Builder $builder) => $builder->orderByDesc('date'));
		$query->when(
			$request->input('type') !== '*',
			fn(Builder $builder) => $builder->whereRelation(
				'program', 'type', $request->enum('type', ProgramTypeEnum::class)
			)
		);

		$query->when(
			$request->input('status') !== '*',
			fn(Builder $builder) => $builder->where('status', $request->enum("status", ActivityStatusEnum::class)),
		);

		return view('activities.index')->with('activities', $query->get())
			->with('start', $request->date('start'))
			->with('end', $request->date('end'))
			->with('type', $request->input('type'))
			->with('defaultStatus', $request->enum('status', ActivityStatusEnum::class)?->value ?? "*")
			->with('status', ActivityStatusEnum::all())
			->with('direction', $request->input('direction'));
	}

	public function reprogrammation(): View
	{
		return view('activities.reprogrammation')->with(
			'activities',
			Activity::query()
				->with('program')
				->with('activityables')
				->orderBy('date')
				->whereRelation('program', 'type', ProgramTypeEnum::ORDINARY)
				->whereBetween('date', [$start = today()->startOfWeek(), $end = today()->endOfWeek()])
				->get()
		);
	}

	public function storeReprogrammation(Request $request): RedirectResponse
	{
		$activities = Activity::query()->with(['departments', 'impactFamilies'])->whereIn('slug', $request->collect('activities'))->get();

		$activities->each(function (Activity $activity) {
			$activity->replicate(['date', 'youtube', 'facebook', 'instagram'])
				->setAttribute('date', $activity->getAttribute('date')->addWeek())
				->setAttribute('end_datetime', $activity->getAttribute('end_datetime')?->addWeek())
				->save();

			$this->saveActivityables($activity->departments, $activity->impactFamilies, $activity);
		});

		Log::create(LogActionTypeEnum::OTHERS, "Reprogrammation des activités", $activities->pluck('name')->implode(', '));
		return to_route('activities.index')->with('success', $activities->count() . ' ' . __("Activités reprogrammées avec succès"));
	}

	public function cancel(Activity $activity): RedirectResponse
	{
		if ($activity->status !== ActivityStatusEnum::COMING) {
			Log::create(LogActionTypeEnum::OTHERS, "Tentative d'annulation d'une activité", $activity->name);
			return back()->with('error', __("Impossible d'annuler une activité qui n'est plus à venir."));
		}

		$activity->update(['status' => ActivityStatusEnum::CANCELED]);
		Log::create(LogActionTypeEnum::UPDATE, "Annulation d'une activité", $activity->name);

		CancelTrajetBasedOnItActivityJob::dispatch($activity);

		NotifyConcernedPeopleJob::dispatch(
			$activity->load('activityables'),
			new ActivityCanceledNotification(
				User::query()->first(), // Juste pour simuler un objet de type User. Il est écrasé dans le job
				$activity
			)
		);

		return back()->with('success', __('Activité annulée avec succès'));
	}

	public function update(ActivityRequest $request, Activity $activity): RedirectResponse
	{
		$location = Location::query()->firstOrCreate(['name' => $request->input('location')]);

		$status = $activity->status;

		if ($request->date("date")->isAfter($activity->date)) {
			$status = ActivityStatusEnum::COMING;
		}

		$activity->update([
			...$request->all(),
			'location_id' => $location->getAttribute('id'),
			'room_uuid' => $request->input('room') ? Room::firstOrCreate($request->input('room'))->getAttribute('uuid') : null,
			'is_online' => $request->collect('types')->contains('online'),
			'is_in_person' => $request->collect('types')->contains('in_person'),
			'status' => $status
		]);

		if ($request->hasFile('image')) {
			if ($oldImage = $activity->image) {
				$this->deleteFile($oldImage->image_path);
				$oldImage->delete();
			}
			$activity->image()->create([
				'image_path' => $this->storeFile($request, 'image', self::FOLDER),
				'type' => TypeImageEnum::IMAGE
			]);
		}

		$departments = $request->collect('departments');
		$impactFamilies = $request->collect('impactFamilies');

		$this->saveActivityables($departments, $impactFamilies, $activity);

		Log::create(LogActionTypeEnum::UPDATE, "Mise à jour d'une activité", $request->input('name'));
		return to_route('activities.index')->with('success', __('Activité mise à jour avec succès'));
	}

	public function unValidated(): View
	{
		return view('activities.un-validated')->with('activities', Activity::query()
			->whereNull('published_at')
			->whereNull('published_by')
			->get()
		)->with('start', 0)
			->with('end', 0)
			->with('type', '*')
			->with('status', ActivityStatusEnum::all())
			->with('defaultStatus', '*')
			->with('direction', 'asc');
	}

	public function performValidation(Activity $activity): RedirectResponse
	{
		$activity->update([
			'published_by' => auth()->id(),
			'published_at' => now(),
		]);

		NotifyConcernedPeopleJob::dispatch(
			$activity->load("activityables"),
			new NewActivityPlannedNotification(
				User::query()->first(), // Juste pour simuler un objet de type User. Il est écrasé dans le job
				$activity
			)
		);

		Log::create(LogActionTypeEnum::UPDATE, "Publication d'activité", $activity->name);
		return back()->with('success', __("Activité publiée avec succès"));
	}
}
