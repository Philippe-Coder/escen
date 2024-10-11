<?php

use App\Models\InsuranceCompany;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {

	public function up(): void
	{
		Schema::table('vehicles', function (Blueprint $table) {
			$table->foreignIdFor(InsuranceCompany::class)->nullable();
		});
	}

	public function down(): void
	{
		Schema::table('vehicles', function (Blueprint $table) {
			$table->dropColumn('insurance_company_id');
		});
	}
};
