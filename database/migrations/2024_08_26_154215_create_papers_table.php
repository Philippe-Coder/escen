<?php

use App\Enums\VehiclePaperEnum;
use App\Models\Vehicle;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {

	public function up(): void
	{
		Schema::create('papers', function (Blueprint $table) {
			$table->id();
			$table->enum('type', VehiclePaperEnum::values());
			$table->date('issue_date')->nullable();
			$table->date('expiration_date')->nullable();
			$table->string('reference');
			$table->string('slug');
			$table->boolean('is_valide')->nullable();
			$table->foreignIdFor(Vehicle::class);
			$table->timestamps();
		});
	}

	public function down(): void
	{
		Schema::dropIfExists('papers');
	}
};
