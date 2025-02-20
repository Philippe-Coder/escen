<?php

namespace App\Models;

use App\Traits\CountsRelationships;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\HasMany;
use MongoDB\Laravel\Eloquent\Model;

/**
 * @property string $name
 * @property string $id
 */
class InsuranceCompany extends Model
{
	use CountsRelationships;

	public $timestamps = false;
	protected $guarded = ['id'];

	public static function firstOrCreate(string $name): Builder|Model|static
	{
		return self::query()->firstOrCreate(['name' => $name]);
	}

	public function vehicles(): HasMany
	{
		return $this->hasMany(Vehicle::class);
	}
}
