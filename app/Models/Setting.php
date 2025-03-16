<?php

namespace App\Models;


use Illuminate\Database\Eloquent\Builder;
use MongoDB\Laravel\Eloquent\Model;

class Setting extends Model
{
	public const CGU = "CGU";
	public const PSC = "PSC";
	const LEGAL_NOTICES = "MENTIONS LÉGALES";

	protected $fillable = [
    "name",
    "value",
		"code"
  ];

	public static function findByName(string $name): Builder|\Illuminate\Database\Eloquent\Model|Setting|null
	{
		return static::query()->firstWhere("name", $name);
	}
}
