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
        Schema::create('favoris', function (Blueprint $table) {
    $table->id();

    $table->foreignId('client_id')
        ->constrained('client')
        ->onDelete('cascade');

    $table->foreignId('produit_id')
        ->constrained('product')
        ->onDelete('cascade');

    $table->unique(['client_id', 'produit_id']);

    $table->timestamps();
});

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        //
    }
};
