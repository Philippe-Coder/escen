<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {

	public function up(): void
	{
		Schema::table('users', function (Blueprint $table) {
			$table->float('initiator_rates_sum')->default(0.0)->nullable();
			$table->integer('initiator_rates_count')->default(0)->nullable();

			$table->float('appliquant_rates_sum')->default(0.0)->nullable();
			$table->integer('appliquant_rates_count')->default(0)->nullable();
		});
	}

	public function down(): void
	{
		Schema::table('users', function (Blueprint $table) {
			$table->dropColumn('initiator_rates_sum', 'initiator_rates_count', 'appliquant_rates_sum', 'appliquant_rates_count');
		});
	}
};
