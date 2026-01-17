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
    Schema::create('pockets', function (Blueprint $table) {
        $table->id();
        $table->string('name');           // Nom du portefeuille (ex: Cash)
        $table->decimal('amount', 10, 2); // Montant avec 2 décimales
        $table->foreignId('user_id')      // Liaison avec l'utilisateur
              ->constrained()
              ->onDelete('cascade');
        $table->timestamps();             // Dates de création/modification
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pockets');
    }
};
