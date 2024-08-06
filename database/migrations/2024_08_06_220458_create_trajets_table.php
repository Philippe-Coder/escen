<?php

use App\Enums\TypeTrajet;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use App\Models\{User,Activite};

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('trajets', function (Blueprint $table) {
            $table->id();
            $table->string('departure');
            $table->string('arrival');
            $table->timestamp('departure_time');
            $table->integer('places');
            $table->enum('type', TypeTrajet::values());
            $table->timestamps();
            $table->foreignIdFor(User::class);
            $table->foreignIdFor(Activite::class);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('trajets');
    }
};
