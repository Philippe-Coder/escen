<?php

namespace App\Http\Controllers;

use App\Models\{Activity, Department, ImpactFamily, Room};
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\{Request, Response};
use Illuminate\View\View;
use stdClass;

class CalendarController extends Controller
{
	public function show(): View
	{
		$activityablesGroups = collect();

		$activityablesGroups->add(
			Department::query()->orderBy('name')
				->get()->each(function ($item) {
					$item->type = 'department';
					$item->name .= ' (Dep)';
				})
		)->add(
			ImpactFamily::query()->orderBy('name')
				->get()
				->each(function ($item) {
					$item->type = 'impact-family';
					$item->name .= app()->getLocale() === 'fr' ? ' (FI)' : ' (IF)';
				})->values()
		);

		return view('calendar.calendar')
			->with('rooms', Room::query()->orderBy('name')->get())
			->with('activityablesGroups', $activityablesGroups);
	}

	public function load(Request $request): Response
	{
		$activities = collect();

		if (
			$request->input('departments') !== null
			or $request->input('impactFamilies') !== null
			or $request->input('rooms') !== null
			or $request->input('start') !== null
			or $request->input('end') !== null
		) {
			$query = Activity::query();

			$query->when($request->input('departments') !== null, function (Builder $query) use ($request) {
				$query->orWhereRelation('activityables', function (Builder $query) use ($request) {
					$query->where('activityable_type', Department::class)
						->whereIn('activityable_id', $request->input('departments'));
				});
			});

			$query->when($request->input('impactFamilies') !== null, function (Builder $query) use ($request) {
				$query->orWhereRelation('activityables', function (Builder $query) use ($request) {
					$query->where('activityable_type', ImpactFamily::class)
						->whereIn('activityable_id', $request->input('impactFamilies'));
				});
			});

			$query->when($request->input('rooms') !== null, function (Builder $query) use ($request) {
				$query->orWhereIn('room_uuid', $request->collect('rooms')->toArray());
			});

			if ($request->input('start') !== null && $request->input('end') !== null) {
				$query->whereDate('date', '>=', $request->date('start'))
					->whereDate('date', '<=', $request->date('end'));
			} else {
				$query->when(
					$request->date('start') !== null,
					fn(Builder $builder) => $builder->whereDate('date', '>=', $request->date('start'))
				);

				$query->when(
					$request->date('end') !== null,
					fn(Builder $builder) => $builder->whereDate('date', '<=', $request->date('end'))
				);
			}

			$activities = $query->get();

			$activities = $activities->map(function (Activity $activity) {
				$object = new stdClass();
				$object->id = $activity->getAttribute('slug');

				/**
				 * @var Carbon $date
				 * @var Carbon $endDate
				 */
				$date = $activity->getAttribute('date');
				$endDate = $activity->getAttribute('end_datetime');

				$object->startYear = $date->year;
				$object->startMonth = $date->month - 1;
				$object->startDay = $date->day;
				$object->startHour = $date->hour;
				$object->startMinute = $date->minute;

				$object->endYear = $endDate?->year;
				$object->endMonth = $endDate?->month - 1;
				$object->endDay = $endDate?->day;
				$object->endHour = $endDate?->hour;
				$object->endMinute = $endDate?->minute;

				$object->title = $activity->getAttribute('name');

				$object->description = $activity->getAttribute('content') ?? '-';

				$object->location = $activity->location?->getAttribute('name');

				$object->color = $this->getEventColor($activity->getAttribute('date'));

				if ($activity->getAttribute('room_uuid')) {
					if ($object->location !== null) {
						$object->location .= ', ';
					}
					$object->location .= $activity->room->getAttribute('name');
				}

				$object->date = formatDatetimeBasedOnLocale($activity->getAttribute('date'));

				if ($activity->getAttribute('end_datetime')) {
					$object->date .= (' - ' . formatDatetimeBasedOnLocale($activity->getAttribute('end_datetime')));
				}

				$object->type = '';

				if ($activity->getAttribute('is_online')) {
					$object->type .= __('En ligne');
				}

				if ($activity->getAttribute('is_in_person')) {
					if ($object->type !== '')
						$object->type .= ', ';
					$object->type .= __('En présentiel');
				}

				$object->youtube = $activity->getAttribute('youtube');
				$object->facebook = $activity->getAttribute('facebook');
				$object->instagram = $activity->getAttribute('instagram');

				return $object;
			});
		}
		return __200(data: ['data' => $activities]);
	}

	private function getEventColor(Carbon $date): string
	{
		$color = 'event-';

		if ($date->isToday())
			$color .= 'success';

		elseif ($date->isPast())
			$color .= 'danger';

		else
			$color .= 'primary';

		return $color;
	}
}
