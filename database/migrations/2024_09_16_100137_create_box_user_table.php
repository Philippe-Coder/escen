<?php

use App\Models\{Activity, Box, TrajetUser, User};
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {

	public function up(): void
	{
		Schema::create('box_user', function (Blueprint $table) {
			$table->uuid()->primary();
			$table->integer('unread_messages_count')->default(0);
			$table->foreignIdFor(Box::class, 'box_uuid');
			$table->foreignIdFor(User::class);
			$table->foreignIdFor(Activity::class);
			$table->foreignIdFor(TrajetUser::class, 'trajet_user_id');
		});
	}

	public function down(): void
	{
		Schema::dropIfExists('box_user');
	}
};
