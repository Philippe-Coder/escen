<?php

use App\Models\{Admin, User};
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {

	public function up(): void
	{
		Schema::table('churches', function (Blueprint $table) {
			$table->foreignIdFor(Admin::class);
		});

		Schema::table('departments', function (Blueprint $table) {
			$table->dropColumn('user_id');
			$table->foreignIdFor(Admin::class);
		});
	}

	public function down(): void
	{
		Schema::table('departments', function (Blueprint $table) {
			$table->dropColumn('admin_id');
			$table->foreignIdFor(User::class);
		});

		Schema::table('churches', function (Blueprint $table) {
			$table->dropColumn('admin_id');
		});
	}
};
