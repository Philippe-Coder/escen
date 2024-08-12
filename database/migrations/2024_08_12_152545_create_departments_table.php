<?php

use App\Models\Church;
use App\Models\User;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {

	public function up(): void
	{
		Schema::create('departments', function (Blueprint $table) {
			$table->id();
			$table->string('name');
			$table->string('slug');
			$table->foreignIdFor(User::class)->nullable();
			$table->foreignIdFor(Church::class);
		});
	}

	public function down(): void
	{
		Schema::dropIfExists('departments');
	}
};
