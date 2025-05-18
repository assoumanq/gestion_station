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
        Schema::create('commandes_fournisseurs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('fournisseur_id')->constrained()->onDelete('cascade') ;
            $table->string('numero')->unique() ;
            $table->date('date_commande') ;
            $table->decimal('montant_ht', 15, 2)->default(0) ;
            $table->decimal('montant_ttc', 15, 2)->default(0) ;
            $table->enum('statut', ['brouillon', 'validée','partiellement livrée', 'livrée','annulée','facturée'])->default('brouillon') ;

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('commandes_fournisseurs');
    }
};
