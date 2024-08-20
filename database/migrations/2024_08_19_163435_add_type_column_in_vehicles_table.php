<?php

use App\Enums\TypeVehicleEnum;
use App\Enums\VehicleValidationStatutEnum;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {

	public function up(): void
	{
		Schema::table('vehicles', function (Blueprint $table) {
			$table->enum('type', TypeVehicleEnum::values());
			$table->enum('status', VehicleValidationStatutEnum::values());
		});
	}

	public function down(): void
	{
		Schema::table('vehicles', function (Blueprint $table) {
			$table->dropColumn('type', 'status');
		});
	}
};
