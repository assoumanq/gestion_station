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
        Schema::create('lignes_factures_fournisseurs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('facture_fournisseur_id')->constrained('factures_fournisseurs')->onDelete('cascade') ;
            $table->string('description') ; // nom du produit ou service
            $table->integer('quantite') ;
            $table->decimal('prix_unitaire', 10, 2) ;
            $table->decimal('montant_ht', 10, 2) ;
            $table->decimal('montant_tva', 10, 2)->default(0) ;
            $table->decimal('montant_ttc', 10, 2) ;    
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('lignes_factures_fournisseurs');
    }
};