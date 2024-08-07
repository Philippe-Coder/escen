<?php

use App\Enums\TypeTrajetEnum;
use App\Models\{Activite, User};
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {

	public function up(): void
	{
		Schema::create('trajets', function (Blueprint $table) {
			$table->id();
			$table->string('departure');
			$table->string('arrival');
			$table->timestamp('departure_time');
			$table->integer('places');
			$table->enum('type', TypeTrajetEnum::values());
			$table->timestamps();
			$table->foreignIdFor(User::class);
			$table->foreignIdFor(Activite::class);
		});
	}

	public function down(): void
	{
		Schema::dropIfExists('trajets');
	}
};
