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
        Schema::create('paiements_clients', function (Blueprint $table) {
            $table->id();
            $table->foreignId('facture_client_id')->constrained('factures_clients')->onDelete('cascade') ;
            $table->decimal('montant', 10, 2) ;
            $table->date('date_paiement') ;
            $table->string('mode_paiement') ; // ex : espèce, virement, carte
            $table->string('reference')->nullable() ; // référence transaction bancaire    
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('paiements_clients');
    }
};
