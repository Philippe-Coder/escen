<?php

use App\Models\Admin;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {

	public function up(): void
	{
		Schema::table('users', function (Blueprint $table) {
			$table->foreignIdFor(Admin::class);
			$table->dropColumn([
				'remember_token',
				'email_verified_at'
			]);
		});
	}

	public function down(): void
	{
		Schema::table('users', function (Blueprint $table) {
			$table->dropColumn('admin_id');
			$table->string('remember_token')->nullable();
			$table->timestamp('email_verified_at')->nullable();
		});
	}
};
