<?php

use App\Models\Admin;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {

	public function up(): void
	{
		Schema::table('impact_families', function (Blueprint $table) {
			$table->foreignIdFor(Admin::class)->nullable()->change();
		});
	}

	public function down(): void
	{
		Schema::table('impact_families', function (Blueprint $table) {
			$table->foreignIdFor(Admin::class)->change();
		});
	}
};
