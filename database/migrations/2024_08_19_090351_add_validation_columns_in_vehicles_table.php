<?php

use App\Models\Admin;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {

	public function up(): void
	{
		Schema::table('vehicles', function (Blueprint $table) {
			$table->timestamp('validated_at')->nullable();
			$table->foreignIdFor(Admin::class)->nullable();
		});
	}

	public function down(): void
	{
		Schema::table('vehicles', function (Blueprint $table) {
			$table->dropColumn('validated_at', 'admin_id');
		});
	}
};
