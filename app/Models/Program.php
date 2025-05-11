<?php

namespace App\Models;

use App\Enums\DayEnum;
use App\Enums\ProgramTypeEnum;
use App\Models\Scopes\UserChurchDataOnly;
use App\Traits\CountsRelationships;
use App\Traits\Routing\GenerateUniqueSlugTrait;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Attributes\ScopedBy;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Relations\{BelongsTo, HasMany, MorphMany};
use MongoDB\Laravel\Eloquent\Model;
use stdClass;

/**
 * @property Collection<array-key, Image> $images
 * @property Collection<array-key, Activity> $activities
 * @property Room room
 * @property DayEnum day
 * @property
 * @property Carbon start_hour
 * @property Carbon end_hour
 * @property array types
 */
#[ScopedBy(UserChurchDataOnly::class)]
class Program extends Model
{

	use GenerateUniqueSlugTrait, CountsRelationships;

	protected $fillable = ['theme', 'name', 'day', 'start_hour', 'end_hour', 'room_id', 'type', 'types', 'church_id'];

	protected $casts = [
		'type' => ProgramTypeEnum::class,
		'start_hour' => 'datetime',
		'end_hour' => 'datetime',
		'day' => DayEnum::class,
//		'types' => 'array',
	];

	public function hasComplexSlug(): bool
	{
		return true;
	}

	public function typeProgramme(): BelongsTo
	{
		return $this->belongsTo(ProgramType::class);
	}

	public function activities(): HasMany
	{
		return $this->hasMany(Activity::class);
	}

	public function images(): MorphMany
	{
		return $this->morphMany(Image::class, 'imageable');
	}

	public function church(): BelongsTo
	{
		return $this->belongsTo(Church::class);
	}

	public function room(): BelongsTo
	{
		return $this->belongsTo(Room::class);
	}

	public function nextPlanning(): stdClass
	{
		$result = new stdClass();
		$result->startDateTime = null;
		$result->endDateTime = null;

		if ($this->day && $this->start_hour && $this->end_hour) {
			$todayNum = now()->dayOfWeek;
			$diff = 0;
			if ($todayNum < $this->day->value) {
				$diff = $this->day->value - $todayNum;
			} elseif ($todayNum > $this->day->value) {
				// 6 - dateActu + prochaineDate + 1 (Vu que ça commence à 0)
				$diff = 6 - $todayNum + $this->day->value + 1;
			}

			$result->startDateTime = today()->addDays($diff);
			$result->endDateTime = today()->addDays($diff);

			$result->startDateTime->setTime($this->start_hour->hour, $this->start_hour->minute);
			$result->endDateTime->setTime($this->end_hour->hour, $this->end_hour->minute);
		}
//		dd($result);
		return $result;
	}
}
