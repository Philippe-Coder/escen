<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Modèle contenant les différents lieux où se tiennent les activités de l'église²
 */
class Location extends Model
{
	protected $fillable = ['name'];

	public $timestamps = false;
}
