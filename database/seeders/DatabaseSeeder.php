<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use App\Enums\LocaleEnum;
use App\Models\Admin;
use App\Models\Church;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{

	public function run(): void
	{
		($admin = Admin::query()->create([
			'firstname' => 'John',
			'lastname' => 'Doe',
			'email' => 'admin@test.dev',
			'password' => Hash::make('password'),
			'phone' => '+228 21 52 68 23',
			'locale' => LocaleEnum::FR,
			'church_id' => '_',
			'role' => "Super-admin"
		]))->church()->create([
			'name' => 'ICC hountigomé',
			'admin_id' => $admin->id,
		]);

		$admin->update(["church_id" => Church::query()->first()->id]);

		$this->call(InsuranceCompanySeeder::class);
		$this->call(UserImageSeeder::class);
	}
}
