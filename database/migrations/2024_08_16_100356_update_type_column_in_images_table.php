<?php

use App\Enums\TypeImageEnum;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {

	public function up(): void
	{
		Schema::table('images', function (Blueprint $table) {
			$table->enum('type', TypeImageEnum::values())->nullable()->default(TypeImageEnum::IMAGE)->change();
		});
	}

	public function down(): void
	{
		Schema::table('images', function (Blueprint $table) {});
	}
};
