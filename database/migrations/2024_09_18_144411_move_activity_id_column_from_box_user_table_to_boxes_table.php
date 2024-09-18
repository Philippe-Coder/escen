<?php

use App\Models\Activity;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {

	public function up(): void
	{
		Schema::table('boxes', fn(Blueprint $table) => $table->foreignIdFor(Activity::class));

		Schema::table('box_user', fn(Blueprint $table) => $table->dropColumn('activity_id'));
	}

	public function down(): void
	{
		Schema::table('box_user', fn(Blueprint $table) => $table->foreignIdFor(Activity::class)->nullable());

		Schema::table('boxes', fn(Blueprint $table) => $table->dropColumn('activity_id'));
	}
};
