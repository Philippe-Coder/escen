<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use App\Enums\LocaleEnum;
use App\Enums\TypeRoleEnum;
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
			'phone' => '+228 12 34 56 78',
			'locale' => LocaleEnum::FR,
			'church_id' => '_',
			'role' => TypeRoleEnum::SUPER_ADMIN
		]))->church()->create([
			'name' => 'ICC hountigomé',
			'admin_id' => $admin->id,
			'is_default' => true
		]);

		$admin->update(["church_id" => Church::query()->first()->id]);

		$this->call(InsuranceCompanySeeder::class);
		$this->call(UserImageSeeder::class);
	}
}
