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
        // Pour MongoDB, cette migration ne fait rien car la collection sera créée automatiquement
        // lors de l'insertion du premier document
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Pour MongoDB, cette méthode ne fait rien car la collection sera gérée par MongoDB
    }
};
