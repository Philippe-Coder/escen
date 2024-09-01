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
	protected $fillable = ['name'];

	public static function customFirstOrCreate(array $attributes): Builder|Model|static
	{
		return self::query()->firstOrCreate($attributes);
	}
}
