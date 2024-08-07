<?php

use App\Models\Trajet;
use App\Models\User;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {

	public function up(): void
	{
		Schema::create('message', function (Blueprint $table) {
			$table->id();
			$table->text('content');
			$table->foreignIdFor(User::class);
			$table->foreignIdFor(Trajet::class);
			$table->timestamps();
		});
	}

	public function down(): void
	{
		Schema::dropIfExists('message');
	}
};
