<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Fournisseur extends Model
{
    protected $fillable=['nom','prenom','email','telephone','adresse','nif'];
    public function factures()
    {
        return $this->hasMany(FactureFournisseur::class) ;
    }
}
