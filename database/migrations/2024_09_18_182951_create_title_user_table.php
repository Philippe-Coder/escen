<?php

use App\Models\{Title, User};
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {

	public function up(): void
	{
		Schema::create('title_user', function (Blueprint $table) {
			$table->id();
			$table->foreignIdFor(User::class);
			$table->foreignIdFor(Title::class);
			$table->timestamps();
		});
	}

	public function down(): void
	{
		Schema::dropIfExists('title_user');
	}
};
