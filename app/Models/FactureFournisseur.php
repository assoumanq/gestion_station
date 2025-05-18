<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
Use Illuminate\Support\Str ;
Use Illuminate\Support\Facades\DB ;
use Illuminate\Database\Eloquent\Model;

class FactureFournisseur extends Model
{
    Use HasFactory ;
    protected $table='factures_fournisseurs';

    Protected $fillable = [
        'fournisseur_id', 'numero', 'date_facture', 'date_echeance',
        'montant_ht', 'montant_tva', 'montant_ttc', 'statut'
    ] ;
    protected $casts = ['date_facture'=>'datetime',];

    public function fournisseur()
    {
        return $this->belongsTo(fournisseur::class) ;
    }

    public function lignes()
    {
        return $this->hasMany(LigneFactureFournisseur::class) ;
    }

    public function paiements()
    {
        return $this->hasMany(PaiementFournisseur::class) ;
    }
public function montantPaye()
{
    return $this->paiements()->sum('montant') ;
}

public function resteAPayer()
{
    return $this->montant_ttc - $this->montantPaye() ;
}
public function mettreAJourStatut()
{
    $montantPaye = $this->montantPaye();
    $reste = $this->resteAPayer();
    if($reste<= 0)
    {
        $this->statut='payée';

    }elseif($montantPaye>0)
    {
        $this->statut='partiellement payée';
    }else{
        $this->statut='brouillon';
    }
    $this->save();
}

public function estSoldee()
{
    return $this->resteAPayer() <= 0 ;
}


public static function genererNumero()
{
    $annee = now()->year ;

    // Compter combien de factures ont été créées cette année
    $dernierNumero = self ::whereYear('created_at', $annee)->count() + 1 ;

    // Formater avec des zéros : FAC-2025-0001
    return 'FAC-' . $annee . ' ' . str_pad($dernierNumero, 4, '0', STR_PAD_LEFT) ;
}
public function calculerMontantHT()
{
    return $this->lignes->sum('montant_ht');
}
public function calculerMontantTTC()
{
    return $this->lignes->sum('montant_ttc');
}

}
