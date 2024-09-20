<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {

	public function up(): void
	{
		Schema::rename('fcm_api_tokens','fcm_device_tokens');
	}

	public function down(): void
	{
		Schema::rename('fcm_device_tokens','fcm_api_tokens');
	}
};
