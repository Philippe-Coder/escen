<?php

namespace App\Models;


use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use MongoDB\Laravel\Eloquent\Model;

/**
 * @property string name
 * @property string code
 * @property string value
 */
class Setting extends Model
{
	public const CGU = "CGU";
	public const PSC = "PSC";
	const LEGAL_NOTICES = "MENTIONS LÉGALES";
	const PRIVACY_POLICY = "POLITIQUE DE CONFIDENTIALITÉ";


	const FACEBOOK_LINK = "Lien Facebook";

	const INSTAGRAM_LINK = "Lien Instagram";

	const YOUTUBE_LINK = "Lien Youtube";

	const TIKTOK_LINK = "Lien Tiktok";

	const CONTACT_MAIL = "Mail De Contact";

	const SUPPORT_MAIL = "Mail De Support";

	const CONTACT_PHONE = "Numéro De Téléphone De Contact";

	const ADDRESS = "Adresse";

	const APP_URL_ON_APPLE_APP_STORE = "Lien de l'application mobile sur Apple App Store";

	const APP_URL_ON_PLAY_STORE = "Lien de l'application mobile sur Play Store";

	const GOOGLE_MAPS_API_KEY = "Clé Api Google Maps";

	const POLYLINE_API_KEY = "Clé API Polyline";

	const PLACE_API_KEY = "Clé API Places";

	const DISTANCE_AND_TIME_KEY = "Clé API Distance et Temps";


	public const NOT_DELETABLE_SETTINGS = [
		self::CGU,
		self::PSC,
		self::LEGAL_NOTICES,
		self::PRIVACY_POLICY,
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
