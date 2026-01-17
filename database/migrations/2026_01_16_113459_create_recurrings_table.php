<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void {
    Schema::create('recurrings', function (Blueprint $table) {
        $table->id();
        $table->string('label'); // Ex: Loyer
        $table->decimal('amount', 10, 2);
        $table->enum('type', ['income', 'expense']);
        $table->integer('day_of_month'); // Ex: le 5 du mois
        $table->foreignId('pocket_id')->constrained();
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('recurrings');
    }
};
