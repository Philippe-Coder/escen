<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {

	public function up(): void
	{
		Schema::table('trajets', function (Blueprint $table) {
			$table->boolean('is_ended')->default(false);
			$table->boolean('has_chat')->default(false);
		});
	}

	public function down(): void
	{
		Schema::table('trajets', function (Blueprint $table) {
			$table->dropColumn('is_ended', 'has_chat');
		});
	}
};
