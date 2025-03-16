<?php

namespace App\Models;


use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use MongoDB\Laravel\Eloquent\Model;

class Setting extends Model
{
	public const CGU = "CGU";
	public const PSC = "PSC";
	const LEGAL_NOTICES = "MENTIONS LÉGALES";

	const FACEBOOK_LINK = "LIEN FACEBOOK";

	const INSTAGRAM_LINK = "LIEN INSTAGRAM";

	const YOUTUBE_LINK = "LIEN YOUTUBE";

	const TIKTOK_LINK = "LIEN TIKTOK";

	const CONTACT_MAIL = "MAIL DE CONTACT";

	const SUPPORT_MAIL = "MAIL DE SUPPORT";

	const CONTACT_PHONE = "NUMÉRO DE TÉLÉPHONE DE CONTACT";

	const ADDRESS = "ADRESSE";

	public const NOT_DELETABLE_SETTINGS = [
		self::CGU,
		self::PSC,
		self::LEGAL_NOTICES,
	];

	protected $fillable = [
		"name",
		"value",
		"code"
	];

	public static function findByName(string $name): Builder|\Illuminate\Database\Eloquent\Model|Setting|null
	{
		return static::query()->firstWhere("name", $name);
	}

	public static function all($columns = ['*']): Collection|array
	{
		return static::query()->select($columns)->whereNotIn("name", static::NOT_DELETABLE_SETTINGS)->get();
	}
}
