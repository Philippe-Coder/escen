<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {

	public function up(): void
	{
		Schema::table('activities', function (Blueprint $table) {
			$table->renameColumn('video', 'youtube');
			$table->string('instagram')->nullable();
			$table->string('facebook')->nullable();
		});
	}

	public function down(): void
	{
		Schema::table('activities', function (Blueprint $table) {
			$table->renameColumn('youtube', 'video');
			$table->dropColumn('instagram', 'facebook');
		});
	}
};
