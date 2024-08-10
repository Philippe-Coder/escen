<?php

use App\Enums\LangueEnum;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {

	public function up(): void
	{
		Schema::table('users', function (Blueprint $table) {
			$table->enum('locale', LangueEnum::values())->default(LangueEnum::FR);
		});
	}

	public function down(): void
	{
		Schema::table('users', function (Blueprint $table) {
			$table->dropColumn('locale');
		});
	}
};
