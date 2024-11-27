<?php

namespace Database\Seeders;

use App\Models\Department;
use Illuminate\Database\Seeder;

class FirstDepartmentSeeder extends Seeder
{

	public function run(): void
	{
		Department::query()->create([
			''
		]);
	}
}
