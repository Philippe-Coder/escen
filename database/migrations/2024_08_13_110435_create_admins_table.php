<?php

use App\Enums\LocaleEnum;
use App\Models\{Church, Department};
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {

	public function up(): void
	{
		Schema::create('admins', function (Blueprint $table) {
			$table->id();
			$table->string('lastname');
			$table->string('firstname');
			$table->string('email')->unique();
			$table->timestamp('email_verified_at')->nullable();
			$table->string('password');
			$table->string('slug');
			$table->string('phone')->nullable();
			$table->enum('locale', LocaleEnum::values())->default(LocaleEnum::FR);
			$table->foreignIdFor(Department::class)->nullable();
			$table->foreignIdFor(Church::class)->nullable();
			$table->rememberToken();
			$table->timestamps();
		});
	}

	public function down(): void
	{
		Schema::dropIfExists('admins');
	}
};
