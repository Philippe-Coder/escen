<?php

use App\Models\Box;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {

	public function up(): void
	{
		Schema::table('messages', function (Blueprint $table) {
			$table->dropColumn('trajet_id', 'slug', 'updated_at', 'id');
			$table->uuid()->primary();
			$table->foreignIdFor(Box::class);
		});
	}

	public function down(): void
	{
		Schema::table('messages', function (Blueprint $table) {
			$table->dropColumn('uuid', 'box_uuid');
			$table->timestamp('updated_at')->nullable();
			$table->integer('trajet_id');
			$table->id();
			$table->string('slug');
		});
	}
};
