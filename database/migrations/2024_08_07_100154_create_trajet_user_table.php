<?php

use App\Enums\DemandeStatutEnum;
use App\Models\Trajet;
use App\Models\User;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {

	public function up(): void
	{
		Schema::create('trajet_user', function (Blueprint $table) {
			$table->id();
			$table->enum('status', DemandeStatutEnum::values())->nullable()->default(DemandeStatutEnum::PENDING);
			$table->foreignIdFor(User::class);
			$table->foreignIdFor(Trajet::class);
			$table->string('avis')->nullable();
			$table->timestamps();
		});
	}

	public function down(): void
	{
		Schema::dropIfExists('trajet_user');
	}
};
