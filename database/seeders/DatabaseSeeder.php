<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use App\Enums\LocaleEnum;
use App\Models\Admin;
use Google\Service\CloudIdentity\Resource\InboundSamlSsoProfilesIdpCredentials;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{

	public function run(): void
	{
		Admin::query()->create([
			'firstname' => 'John',
			'lastname' => 'Doe',
			'email' => 'admin@test.dev',
			'password' => Hash::make('password'),
			'phone' => '+228 21 52 68 23',
			'locale' => LocaleEnum::EN,
			'church_id' => '1',
			'role' => "Super-admin"
		])->church()->create([
			'name' => 'ICC hountigomé',
			'admin_id' => '1',
		]);

//		$this->call(InboundSamlSsoProfilesIdpCredentials::class);
		$this->call(InsuranceCompanySeeder::class);
		$this->call(UserImageSeeder::class);
	}
}
