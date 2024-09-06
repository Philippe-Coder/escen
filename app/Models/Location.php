<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

/**
 * Modèle contenant les différents lieux où se tiennent les activités de l'église
 */
class Location extends Model
{
	public $timestamps = false;

	protected $guarded = ['id'];

	public static function firstOrCreate(string $name, ?string $coordinates): Builder|Model|static
	{
		return self::query()->firstOrCreate(['name' => $name,'coordinates' => $coordinates]);
	}

	public function getLatitude(): string
	{
		return str($this->getAttribute('coordinates'))->before(', ')->toString();
	}

	public function getLongitude(): string
	{
		return str($this->getAttribute('coordinates'))->after(', ')->toString();
	}
}
