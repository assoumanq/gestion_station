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
        Schema::create('factures_fournisseurs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('fournisseur_id')->constrained()->onDelete('cascade') ;
            $table->string('numero')->unique() ; // ex : FAC-2024-001
            $table->date('date_facture') ;
            $table->date('date_echeance')->nullable() ;
            $table->decimal('montant_ht', 10, 2) ;
            $table->decimal('montant_tva', 10, 2) ;
            $table->decimal('montant_ttc', 10, 2) ;
            $table->enum('statut', ['brouillon', 'validée', 'payée', 'partiellement payée'])->default('brouillon') ;    
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('factures_fournisseurs');
    }
};
