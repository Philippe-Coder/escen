<?php

namespace App\Models;

use Illuminate\Database\Eloquent\{Builder};
use MongoDB\Laravel\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Modèle contenant les différents lieux où se tiennent les activités de l'église
 * @property integer $id Id du lieu
 */
class Location extends Model
{
	public $timestamps = false;

	protected $guarded = ['id'];

	public static function firstOrCreate(string $name, ?string $coordinates): Builder|Model|static
	{
		return self::query()->firstOrCreate(['name' => $name], ['coordinates' => $coordinates]);
	}

	public function activities(): HasMany
	{
		return $this->hasMany(Activity::class);
	}

	public function impactFamilies(): HasMany
	{
		return $this->hasMany(ImpactFamily::class);
	}

	public function getLatitude(): float
	{
		return str($this->getAttribute('coordinates'))->before(', ')->toFloat();
	}

	public function getLongitude(): float
	{
		return str($this->getAttribute('coordinates'))->after(', ')->toFloat();
	}

	public static function emptyLocation()
	{
		return static::query()->firstOrCreate(
			['coordinates' => '0,0'],
			['name' => 'Vide']
		);
	}
}
