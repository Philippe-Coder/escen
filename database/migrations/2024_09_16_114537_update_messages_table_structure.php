<?php

use App\Models\{Box, User};
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {

	public function up(): void
	{
		Schema::dropIfExists('messages');

		Schema::create('messages', function (Blueprint $table) {
			$table->uuid()->primary();
			$table->string('content');
			$table->timestamp('created_at');
			$table->foreignIdFor(User::class);
			$table->foreignIdFor(Box::class);
		});
	}

	public function down(): void
	{
	}
};
