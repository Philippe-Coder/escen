<?php

use App\Models\{Activity, Church};
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
	/**
	 * Run the migrations.
	 */
	public function up(): void
	{
		Schema::create('activityable', function (Blueprint $table) {
			$table->id();
			$table->foreignIdFor(Activity::class);
			$table->foreignIdFor(Church::class);
			$table->morphs('activityable');
		});
	}

	public function down(): void
	{
		Schema::dropIfExists('activityable');
	}
};
