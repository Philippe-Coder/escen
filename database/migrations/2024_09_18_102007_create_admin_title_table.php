<?php

use App\Models\{Admin, Title};
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {

	public function up(): void
	{
		Schema::create('admin_title', function (Blueprint $table) {
			$table->id();
			$table->foreignIdFor(Admin::class);
			$table->foreignIdFor(Title::class);
			$table->timestamps();
		});
	}

	public function down(): void
	{
		Schema::dropIfExists('admin_title');
	}
};
