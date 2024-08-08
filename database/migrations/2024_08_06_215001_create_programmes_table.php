<?php

use App\Enums\ProgramTypeEnum;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {

	public function up(): void
	{
		Schema::create('programs', function (Blueprint $table) {
			$table->id();
			$table->string('name');
			$table->string('theme');
//			$table->foreignIdFor(ProgramType::class);
			$table->enum('type', ProgramTypeEnum::values());
			$table->timestamps();
		});
	}

	public function down(): void
	{
		Schema::dropIfExists('programs');
	}
};
