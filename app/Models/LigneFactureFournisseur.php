<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;

use Illuminate\Database\Eloquent\Model;

class LigneFactureFournisseur extends Model
{
    use HasFactory ;
    protected $table='lignes_factures_fournisseurs';

    Protected $fillable = [
        'facture_fournisseur_id',
        'product_id',
        'description',
        'quantite',
        'prix_unitaire',
        'montant_ht',
        'montant_tva',
        'montant_ttc'
    ] ;

    public function facture()
    {
        return $this->belongsTo(FactureFournisseur::class) ;
    }
    public function product()
    {
        return $this->belongsTo(Product::class) ;
    }

}
