<?php

use App\Enums\GenderEnum;
use App\Enums\UserValidationStatutEnum;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {

	public function up(): void
	{
		Schema::table('users', function (Blueprint $table) {
			$table->enum('status', UserValidationStatutEnum::values());
			$table->boolean('can_update_profile');
			$table->text('motif')->nullable();
			$table->enum('gender', GenderEnum::values());
		});
	}

	public function down(): void
	{
		Schema::table('users', function (Blueprint $table) {
			$table->dropColumn('status', 'can_update_profile', 'motif', 'gender');
		});
	}
};
