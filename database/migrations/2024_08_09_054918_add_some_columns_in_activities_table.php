<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {

	public function up(): void
	{
		Schema::table('activities', function (Blueprint $table) {
			$table->dropColumn('started_date');
			$table->longText('content');
			$table->string('location');
			$table->string('maps_location');

		});
	}

	public function down(): void
	{
		Schema::table('activities', function (Blueprint $table) {
			$table->dropColumn(['location', 'content', 'maps_location']);
			$table->timestamp('started_date')->nullable();
		});
	}
};
