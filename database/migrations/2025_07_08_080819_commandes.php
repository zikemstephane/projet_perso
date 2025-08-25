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
       Schema::create('orders', function (Blueprint $table) {
    $table->id();

    $table->string('reference')->index(); 

    $table->foreignId('client_id')->constrained('client')->onDelete('cascade');
    $table->foreignId('produit_id')->constrained('product')->onDelete('cascade');
    $table->foreignId('vendeur_id')->constrained('vendeur')->onDelete('cascade');

    $table->integer('quantite');

    $table->enum('statut', ['en attente', 'confirmée', 'expédiée', 'livrée', 'annulée'])->default('en attente');

    $table->decimal('montant_total', 10, 2);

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
