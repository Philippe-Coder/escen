<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * @property string $name
 * @property string $id
 */
class InsuranceCompany extends Model
{
	use HasUuids;

	protected $guarded = ['id'];

	public $timestamps = false;

	public static function firstOrCreate(string $name): static|Model
	{
		return self::query()->firstOrCreate(['name' => $name]);
	}

	public function vehicles(): HasMany
	{
		return $this->hasMany(Vehicle::class);
	}
}
