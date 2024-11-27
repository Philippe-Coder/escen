<?php

use App\Enums\LogActionTypeEnum;
use App\Models\Admin;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {

	public function up(): void
	{
		Schema::create('logs', function (Blueprint $table) {
			$table->uuid('id')->primary();
			$table->foreignIdFor(Admin::class);
			$table->enum('action', LogActionTypeEnum::values());
			$table->text('description');
			$table->timestamp('date');
		});
	}

	public function down(): void
	{
		Schema::dropIfExists('logs');
	}
};
