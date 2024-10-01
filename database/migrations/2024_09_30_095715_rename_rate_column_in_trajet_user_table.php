<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {

	public function up(): void
	{
		Schema::table('trajet_user', function (Blueprint $table) {
			$table->float('rate', 2, 1)->default(0.0)->nullable()->change();
			$table->renameColumn('rate', 'initiator_rate');
			$table->renameColumn('comment', 'initiator_comment');

			$table->string('appliquant_comment')->nullable();
			$table->float('appliquant_rate', 2, 1)->default(0.0)->nullable();
		});
	}

	public function down(): void
	{
		Schema::table('trajet_user', function (Blueprint $table) {
			$table->dropColumn(['appliquant_rate', 'appliquant_comment']);

			$table->renameColumn('initiator_comment', 'comment');
			$table->renameColumn('initiator_rate', 'rate');
		});
	}
};
