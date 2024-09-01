<?php

use App\Models\ImpactFamily;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {

	public function up(): void
	{
		Schema::table('admins', function (Blueprint $table) {
			$table->foreignIdFor(ImpactFamily::class)->nullable();
		});
	}

	public function down(): void
	{
		Schema::table('admins', function (Blueprint $table) {
			$table->dropColumn(['impact_family_id']);
		});
	}
};
