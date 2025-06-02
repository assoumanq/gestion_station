<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PaiementClient extends Model
{
    Use HasFactory ;
    protected $table='paiements_clients';
    Protected $fillable = [
        'facture_client_id',
        'montant',
        'date_paiement',
        'mode_paiement',
        'reference'
    ] ;

    public function facture()
    {
        return $this->belongsTo(FactureClient ::class, 'facture_client_id') ;
    }

}
