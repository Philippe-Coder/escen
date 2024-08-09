<?php

use App\Models\Location;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {

	public function up(): void
	{
		Schema::table('activities', function (Blueprint $table) {
			$table->foreignIdFor(Location::class);
			$table->dropColumn('location');
			$table->string('video')->nullable();
		});
	}

	public function down(): void
	{
		Schema::table('activities', function (Blueprint $table) {
			$table->dropColumn('location_id', 'video');
			$table->string('location')->nullable();
		});
	}
};
