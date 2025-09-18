<?php

use App\Enums\TripStatutEnum;
use Illuminate\Database\Migrations\Migration;
use MongoDB\Laravel\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('trajets', function (Blueprint $collection) {
            // Ajout des nouveaux champs
            $collection->index('status');
            $collection->index('started_at');
            $collection->index('paused_at');
            $collection->index('resumed_at');
            $collection->index('ended_at');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('trajets', function (Blueprint $collection) {
            // Pas besoin de supprimer les champs dans MongoDB
            // car c'est un schéma sans schéma (schema-less)
        });
    }
};
