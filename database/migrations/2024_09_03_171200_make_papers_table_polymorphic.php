<?php

use App\Models\Vehicle;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {

	public function up(): void
	{
		Schema::table('papers', function (Blueprint $table) {
			$table->dropColumn('vehicle_id');
			$table->morphs('identifiable');
		});
	}

	public function down(): void
	{
		Schema::table('papers', function (Blueprint $table) {
			$table->dropMorphs('identifiable');
			$table->foreignIdFor(Vehicle::class)->nullable();
		});
	}
};
