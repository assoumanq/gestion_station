<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Facture extends Model
{
    protected $fillable=['client_ant_payeid','date_facture','total_ht','tva','total_ttc','statut','montant_paye'];
    public function client(){
        return $this->belongsTo(Client::class);
    }
    public function lignes(){
        return $this->hasMany(FactureLigne::class);
    }
    public function paiements(){
        return $this->HasMany(Paiement::class);
    }
}
