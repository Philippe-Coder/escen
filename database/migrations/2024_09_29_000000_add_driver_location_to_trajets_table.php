<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('trajets', function (Blueprint $table) {
    $table->after('status', function (Blueprint $table) {
        $table->decimal('driver_latitude', 10, 8)->nullable();
        $table->decimal('driver_longitude', 11, 8)->nullable();
        $table->decimal('driver_heading', 6, 2)->nullable();
        $table->decimal('driver_speed', 6, 2)->nullable();
        $table->timestamp('driver_location_updated_at')->nullable();
    });
    // Index pour les requêtes de recherche de trajets à proximité
    $table->index(['driver_latitude', 'driver_longitude']);
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('trajets', function (Blueprint $table) {
            $table->dropIndex(['driver_latitude', 'driver_longitude']);
            $table->dropColumn([
                'driver_latitude',
                'driver_longitude',
                'driver_heading',
                'driver_speed',
                'driver_location_updated_at'
            ]);
        });
    }
};
