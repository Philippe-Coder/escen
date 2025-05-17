<?php

namespace App\Http\Controllers\Api;

use App\Enums\ActivityStatusEnum;
use App\Enums\LogActionTypeEnum;
use App\Enums\TypeImageEnum;
use App\Http\Controllers\ActivityController;
use App\Http\Controllers\Controller;
use App\Http\Requests\Api\ActivityApiRequest;
use App\Http\Resources\ActivityAdminResource;
use App\Http\Resources\DepartmentResource;
use App\Http\Resources\ImpactFamilyResource;
use App\Jobs\CancelTrajetBasedOnItActivityJob;
use App\Jobs\NotifyConcernedPeopleJob;
use App\Models\Activity;
use App\Models\Location;
use App\Models\Log;
use App\Models\Room;
use App\Models\User;
use App\Notifications\Activities\NewActivityPlannedNotification;
use App\Traits\File\FileManagementTrait;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Http\Response;

class ActivityAdminApiController extends Controller
{

	use FileManagementTrait;

	private const FOLDER = 'activities';

	private const RELATIONS = ['image', 'program'];

	public function index(): AnonymousResourceCollection
	{
		return ActivityAdminResource::collection(
			auth()->user()->church->activities()
				->with('program')
				->with('room')
				->with('location')
				->orderByDesc('date')
				->get()
		);
	}

	public function store(Request $request): ActivityAdminResource|Response
	{
		if (($validator = ActivityApiRequest::validate())->fails()) {
			return __422($validator->errors()->first());
		}

		/**
		 * @var Activity $activity
		 */
		$activity = Activity::query()->create([
			...$request->only(['name', 'content', 'youtube', 'instagram', 'facebook']),
			'location_id' => Location::firstOrCreate(
				$request->input('location'),
				$request->input('coordinates')
			)->getAttribute('id'),
			'date' => $request->date('start_datetime'),
			'end_datetime' => $request->date('end_datetime'),
			'church_id' => $request->user()->church_id,
			'program_id' => $request->input('program'),
			'room_id' => $request->input('room') ? Room::firstOrCreate($request->input('room'))->getAttribute('id') : null,
			'is_online' => $request->boolean('online'),
			'is_in_person' => $request->boolean('in_person'),
		]);

		if ($request->hasFile('image')) {
			$activity->image()->create([
				'image_path' => $this->storeFile($request, 'image', self::FOLDER),
				'type' => TypeImageEnum::IMAGE
			]);
		}

		$departments = $request->collect('departments');
		$impactFamilies = $request->collect('impactFamilies');

		ActivityController::saveActivityables($departments, $impactFamilies, $activity);

		NotifyConcernedPeopleJob::dispatch(
			$activity->load('activityables'),
			new NewActivityPlannedNotification(
				User::query()->first(), // Juste pour simuler un objet de type User. Il est écrasé dans le job
				$activity
			)
		);

		Log::create(
			LogActionTypeEnum::CREATE,
			"Ajout d'une activité",
			$request->input('name'),
			auth()->user()->linkedAdminAccount
		);

		return new ActivityAdminResource($activity->load(static::RELATIONS));
	}

	public function loadDepartments(): AnonymousResourceCollection
	{
		return DepartmentResource::collection(auth()->user()->church->departments);
	}

	public function loadImpactFamilies(): AnonymousResourceCollection
	{
		return ImpactFamilyResource::collection(auth()->user()->church->impactFamilies);
	}

	public function cancel(string $slug): ActivityAdminResource|Response
	{
		/**
		 * @var Activity $activity
		 */
		if (!$activity = Activity::query()->firstWhere('slug', $slug)) {
			return __404();
		}

		if ($activity->status !== ActivityStatusEnum::COMING) {
			Log::create(
				LogActionTypeEnum::OTHERS,
				"Tentative d'annulation d'une activité",
				$activity->name,
				auth()->user()->linkedAdminAccount
			);
			return __422("Impossible d'annuler une activité qui n'est plus à venir");
		}

		$activity->update(['status' => ActivityStatusEnum::CANCELED]);

		Log::create(
			LogActionTypeEnum::UPDATE,
			"Annulation d'une activité",
			$activity->name,
			auth()->user()->linkedAdminAccount
		);

		CancelTrajetBasedOnItActivityJob::dispatch($activity);

		return new ActivityAdminResource($activity->fresh()->load(static::RELATIONS));
	}

	public function update(Request $request, string $slug): Response|ActivityAdminResource
	{
		/**
		 * @var Activity $activity
		 */

		if (!$activity = Activity::query()->firstWhere("slug", $slug)) {
			return __404();
		}

		if (($validator = ActivityApiRequest::validate())->fails()) {
			return __422($validator->errors()->first());
		}

		$activity->update([
			...$request->only(['name', 'content', 'youtube', 'instagram', 'facebook']),
			'location_id' => Location::firstOrCreate(
				$request->input('location'),
				$request->input('coordinates')
			)->getAttribute('id'),
			'date' => $request->date('start_datetime'),
			'end_datetime' => $request->date('end_datetime'),
			'church_id' => $request->user()->church_id,
			'program_id' => $request->input('program'),
			'room_id' => $request->input('room') ? Room::firstOrCreate($request->input('room'))->getAttribute('id') : null,
			'is_online' => $request->collect('types')->contains('online'),
			'is_in_person' => $request->collect('types')->contains('in_person'),
		]);

		if ($request->hasFile('image')) {
			$activity->image()->delete();

			$activity->image()->create([
				'image_path' => $this->storeFile($request, 'image', self::FOLDER),
				'type' => TypeImageEnum::IMAGE
			]);
		}

		$departments = $request->collect('departments');
		$impactFamilies = $request->collect('impactFamilies');

		ActivityController::saveActivityables($departments, $impactFamilies, $activity);

		Log::create(
			LogActionTypeEnum::UPDATE,
			"Mise à jour d'une activité",
			$request->input('name'),
			auth()->user()->linkedAdminAccount
		);

		return new ActivityAdminResource($activity->fresh()->load(static::RELATIONS));
	}

	public function getParentables(): Response
	{
		return (new ActivityController)->getParentables();
	}

	public function destroy(string $slug): Response
	{
		/**
		 * @var Activity $activity
		 */
		if (!$activity = Activity::query()->firstWhere('slug', $slug)) {
			return __404();
		}

		if ($activity->trajets->isNotEmpty()) {
			return __422(getSentence('non-deletable-resource', request()->user()->locale));
		}

		// TODO Notifier les utilisateur si l'activité n'a pas été annulée

		$activity->image()->delete();

		Log::create(
			LogActionTypeEnum::DELETE,
			"Suppression d'une activité",
			$activity->name,
			request()->user()->linkedAdminAccount
		);

		$activity->delete();

		return __200(__('Activité supprimée avec succès'));
	}


}
