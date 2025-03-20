<?php

namespace Database\Seeders;

use App\Models\Setting;
use Illuminate\Database\Seeder;

class SettingSeeder extends Seeder
{

	public function run(): void
	{
		$settings = [
			'SUPPORT_MAIL' => Setting::SUPPORT_MAIL,
			'CONTACT_MAIL' => Setting::CONTACT_MAIL,
			'CONTACT_PHONE' => Setting::CONTACT_PHONE,
			'ADDRESS' => Setting::ADDRESS,

			'FACEBOOK_LINK' => Setting::FACEBOOK_LINK,
			'INSTAGRAM_LINK' => Setting::INSTAGRAM_LINK,
			'TIKTOK_LINK' => Setting::TIKTOK_LINK,
			'YOUTUBE_LINK' => Setting::YOUTUBE_LINK,

			'APP_URL_ON_PLAY_STORE' => Setting::APP_URL_ON_PLAY_STORE,
			'APP_URL_ON_APPLLE_APP_STORE' => Setting::APP_URL_ON_APPLLE_APP_STORE,

			'GOOGLE_MAPS_API_KEY' => Setting::GOOGLE_MAPS_API_KEY,
			'POLYLINE_API_KEY' => Setting::POLYLINE_API_KEY,
			'PLACE_API_KEY' => Setting::PLACE_API_KEY,
			'DISTANCE_AND_TIME_KEY' => Setting::DISTANCE_AND_TIME_KEY,
		];

		foreach ($settings as $key => $setting) {
			Setting::query()->updateOrCreate(["code" => $key], ["name" => $setting]);
		}
	}
}
