<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Caisse extends Model
{
    use HasFactory;

    protected $fillable = ['description','type','montant','solde','date'];
protected $table='caisses';

public static function addMouvement(string $description, float $montant, string $type, string $date = null)
{
    $dernierMouvement = self::orderBy('date', 'desc')->orderBy('id', 'desc')->first() ;
    $dernierSolde = $dernierMouvement ? $dernierMouvement->solde : 0 ;

    if ($type === 'entree') {
        $nouveauSolde = $dernierSolde + $montant ;
    } elseif ($type === 'sortie') {
        $nouveauSolde = $dernierSolde - $montant ;
       
    } elseif ($type === 'info') {
        $nouveauSolde = $dernierSolde;
    }
     else {
        throw new \Exception("Type de mouvement inconnu : $type") ;
    }

    return self ::create([
        'date' => $date ?? now(),
        'description' => $description,
        'montant' => $montant,
        'type' => $type,
        'solde' => $nouveauSolde,
    ]) ;
}
public static function getSolde()
{
    $dernierMouvement=self::orderBy('date','desc')->orderBy('id','desc')->first();
    return $dernierMouvement ? $dernierMouvement->solde: 0;
}
public static function getSoldeDuJour($date = null)
{
    $date = $date ?? now()->toDateString();

    $entrees = self::whereDate('date', $date)
        ->where('type', 'entree')
        ->sum('montant');

    $sorties = self::whereDate('date', $date)
        ->where('type', 'sortie')
        ->sum('montant');

    return $entrees - $sorties;
}


}
