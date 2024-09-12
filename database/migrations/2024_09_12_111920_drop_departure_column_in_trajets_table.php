<?php

use App\Models\Location;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {

	public function up(): void
	{
		Schema::table('trajets', function (Blueprint $table) {
			$table->dropColumn('departure');
			$table->foreignIdFor(Location::class)->after('id')->change();
		});
	}

	public function down(): void
	{
		Schema::table('trajets', function (Blueprint $table) {
			$table->string('departure')->nullable();
		});
	}
};
