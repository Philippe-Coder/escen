<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {

	public function up(): void
	{
		collect([
			'activities',
			'notifications',
			'vehicles',
			'message',
			'program_types',
			'trajet_user',
			'programs',
			'users',
			'images',
			'trajets'
		])->each(fn(string $tableName) => Schema::table($tableName, fn(Blueprint $table) => $table->string('slug')));
	}

	public function down(): void
	{
		collect([
			'activities',
			'notifications',
			'vehicles',
			'message',
			'program_types',
			'trajet_user',
			'programs',
			'users',
			'images',
			'trajets'
		])->each(fn(string $tableName) => Schema::table($tableName, fn(Blueprint $table) => $table->dropColumn('slug')));
	}
};
