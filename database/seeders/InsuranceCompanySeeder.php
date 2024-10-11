<?php

namespace Database\Seeders;

use App\Models\InsuranceCompany;
use Illuminate\Database\Seeder;

class InsuranceCompanySeeder extends Seeder
{

	public function run(): void
	{
		collect([
			['name' => 'Assurance Auto+'],
			['name' => 'Sanlam Togo'],
			['name' => 'FIDELIA ASSURANCES'],
			['name' => 'ORABANK ASSURANCE AUTO / MOTO'],
			['name' => 'SUNU'],
		])->each(fn($data) => InsuranceCompany::query()->create($data));
	}
}
