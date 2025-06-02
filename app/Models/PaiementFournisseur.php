<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;

use Illuminate\Database\Eloquent\Model;

class PaiementFournisseur extends Model
{
    Use HasFactory ;
    protected $table='paiements_fournisseurs';
    Protected $fillable = [
        'facture_fournisseur_id',
        'montant',
        'date_paiement',
        'mode_paiement',
        'reference'
    ] ;

    public function facture()
    {
        return $this->belongsTo(FactureFournisseur ::class, 'facture_fournisseur_id') ;
    }

}
