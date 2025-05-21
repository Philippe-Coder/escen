<?php

namespace App\Models;


use MongoDB\Laravel\Eloquent\Model;

class Statistic extends Model
{

	public const USERS = "USERS";
	public const TRIPS = "TRIPS";
	public const VEHICLES = "VEHICLES";
	public const ACTIVITIES = "ACTIVITIES";
	public const IMPACT_FAMILIES = "IMPACT_FAMILIES";
	public const DEPARTMENTS_IMPACT_FAMILIES = "DEPARTMENTS_IMPACT_FAMILIES";
	public const DEPARTMENTS = "DEPARTMENTS";

	protected $guarded = ['id'];

	public $timestamps = false;

	protected $casts = [
		'value' => 'integer'
	];
}
