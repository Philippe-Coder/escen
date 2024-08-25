<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class UserImageSeeder extends Seeder
{

	public function run(): void
	{
		User::all()->each(fn(User $user) => $user->images()->create([
			'image_path' => "users_profiles/default-" . $user->gender->camelLowerName() . ".jpg"
		]));
	}
}
