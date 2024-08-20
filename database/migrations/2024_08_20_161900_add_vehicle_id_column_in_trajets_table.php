<?php

use App\Models\Vehicle;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {

	public function up(): void
	{
		Schema::table('trajets', function (Blueprint $table) {
			$table->foreignIdFor(Vehicle::class);
		});
	}

	public function down(): void
	{
		Schema::table('trajets', function (Blueprint $table) {
			$table->dropColumn('vehicle_id');
		});
	}
};
