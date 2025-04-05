<?php

namespace Database\Seeders;

use App\Models\Statistic;
use Illuminate\Database\Seeder;

class StatisticSeeder extends Seeder
{

	public function run(): void
	{
		collect([
			['code' => 'USERS', 'value' => 1000],
      ['code' => 'TRIPS', 'value' => 5000],
      ['code' => 'VEHICLES', 'value' => 2000],
      ['code' => 'ACTIVITIES', 'value' => 1500],
      ['code' => 'IMPACT_FAMILIES', 'value' => 800],
      ['code' => 'DEPARTMENTS', 'value' => 80000],
		])->each(fn(array $data) => Statistic::query()->create($data));
	}
}
