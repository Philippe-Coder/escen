<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {

	public function up(): void
	{
		Schema::table('trajet_user', function (Blueprint $table) {
			$table->integer('asked_places');
			$table->integer('got_places')->nullable();
		});
	}

	public function down(): void
	{
		Schema::table('trajet_user', function (Blueprint $table) {
			$table->dropColumn('asked_places', 'got_places');
		});
	}
};
