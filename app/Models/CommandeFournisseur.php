<?php

namespace App\Models;
use App\Models\FactureFournisseur;
use App\Models\LigneCommandeFournisseur;
use Illuminate\Database\Eloquent\Model;

class CommandeFournisseur extends Model
{
    protected $table='commandes_fournisseurs';
    protected $fillable = [
        'fournisseur_id', 'numero', 'date_commande', 'montant_ht','montant_tva', 'montant_ttc', 'statut',
    ] ;

    public function fournisseur()
    {
        return $this->belongsTo(Fournisseur ::class) ;
    }

    public function lignes()
    {
        return $this->hasMany(LigneCommandeFournisseur ::class) ;
    }

    public function genererFacture()
{
    $facture = FactureFournisseur ::create([
        'fournisseur_id' => $this->fournisseur_id,
        'numero' => 'FAC-' . now()->year . '-'. str_pad(FactureFournisseur::count() + 1, 3, '0', STR_PAD_LEFT),
        'date_facture' => now(),
        'montant_ht' => $this->montant_ht,
        'montant_tva' => $this->montant_ht * 0.2,
        'montant_ttc' => $this->montant_ttc,
        'statut' => 'brouillon',
    ]) ;

    // Copier les lignes de commande dans la facture
    foreach ($this->lignes as $ligneCommande) {
        $facture->lignes()->create([
            'description' => $ligneCommande->description,
            'quantite' => $ligneCommande->quantite,
            'prix_unitaire' => $ligneCommande->prix_unitaire,
            'montant_ht' => $ligneCommande->montant_ht,
            'montant_tva' => $ligneCommande->montant_ht * 0.2,
            'montant_ttc' => $ligneCommande->montant_ttc,
        ]) ;
    }

    return $facture ;
}

}
