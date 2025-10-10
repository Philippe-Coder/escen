<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use App\Models\User;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Pour MongoDB, nous n'avons pas besoin de modifier le schéma
        // Nous ajoutons simplement le champ 'active' à tous les utilisateurs existants
        User::whereNull('active')->update(['active' => true]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Supprimer le champ 'active' de tous les utilisateurs
        User::unset('active');
    }
};
