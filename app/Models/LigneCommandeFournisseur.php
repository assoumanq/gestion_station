<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LigneCommandeFournisseur extends Model
{
    protected $table='lignes_commandes_fournisseurs';
    protected $fillable = [
        'commande_fournisseur_id', 'description', 'quantite', 'prix_unitaire', 'montant_ht', 'montant_ttc','montant_tva',
 ] ;

    public function commande()
    {
        return $this->belongsTo(CommandeFournisseur ::class, 'commande_fournisseur_id') ;
    }

}
