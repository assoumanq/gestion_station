<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LigneFactureClient extends Model
{
    use HasFactory ;
    protected $table='lignes_factures_clients';

    Protected $fillable = [
        'facture_client_id',
        'description',
        'quantite',
        'prix_unitaire',
        'montant_ht',
        'tva',
        'montant_ttc'
    ] ;

    public function facture()
    {
        return $this->belongsTo(FactureClient::class) ;
    }

}
