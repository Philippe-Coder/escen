<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {

	public function up(): void
	{
		collect(['users', 'vehicles'])->each(fn(string $tableName) => Schema::table($tableName, fn(Blueprint $table) => $table->softDeletes()));
	}

	public function down(): void
	{
		collect(['users', 'vehicles'])->each(fn(string $tableName) => Schema::table($tableName, fn(Blueprint $table) => $table->dropSoftDeletes()));
	}
};
