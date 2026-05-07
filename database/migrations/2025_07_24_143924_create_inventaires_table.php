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
        Schema::create('inventaires', function (Blueprint $table) {
    $table->id();
    $table->foreignId('cuve_id')->constrained()->onDelete('cascade') ;
    $table->date('date') ;
    $table->decimal('stock_initial', 10, 2)->default(0) ;
    $table->decimal('entree', 10, 2)->default(0) ;
    $table->decimal('sortie', 10, 2)->default(0) ;
    $table->decimal('stock_theorique', 10, 2)->default(0) ;
    $table->decimal('stock_reel', 10, 2)->default(0) ;
    $table->decimal('ecart', 10, 2)->default(0) ;
    $table->timestamps() ;

    $table->unique(['cuve_id', 'date']) ; // Un seul inventaire par cuve et date

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('inventaires');
    }
};
