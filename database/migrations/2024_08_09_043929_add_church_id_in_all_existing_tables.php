<?php

use App\Models\Church;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {

	public function up(): void
	{
		collect([
			'activities',
			'programs',
			'trajets',
			'users',
		])->each(fn(string $tableName) => Schema::table($tableName, fn(Blueprint $table) => $table->foreignIdFor(Church::class)->default(1)));
	}

	public function down(): void
	{
		collect([
			'activities',
			'programs',
			'trajets',
			'users',
		])->each(fn(string $tableName) => Schema::table($tableName, fn(Blueprint $table) => $table->dropColumn('church_id')));
	}
};
