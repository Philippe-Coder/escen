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
		];

		foreach ($settings as $key => $setting) {
			Setting::query()->create(["name" => $setting, "code" => $key]);
		}
	}
}
