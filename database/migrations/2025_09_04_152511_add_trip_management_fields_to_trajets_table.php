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
        // Pour MongoDB, les champs sont ajoutés automatiquement lors de l'insertion
        // Nous allons simplement créer des index pour améliorer les performances
        Schema::table('trajets', function (Blueprint $collection) {
            // Index pour les champs de statut et de date
            $collection->index('status');
            $collection->index('started_at');
            $collection->index('paused_at');
            $collection->index('resumed_at');
            $collection->index('ended_at');
            
            // Index pour les requêtes fréquentes
            $collection->index(['user_id', 'status']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Pour MongoDB, nous ne pouvons pas supprimer les champs, mais nous pouvons supprimer les index
        Schema::table('trajets', function (Blueprint $collection) {
            $collection->dropIndex('status_1');
            $collection->dropIndex('started_at_1');
            $collection->dropIndex('paused_at_1');
            $collection->dropIndex('resumed_at_1');
            $collection->dropIndex('ended_at_1');
            $collection->dropIndex(['user_id_1', 'status_1']);
        });
    }
};
