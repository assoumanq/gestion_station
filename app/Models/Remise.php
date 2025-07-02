<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;

use Illuminate\Database\Eloquent\Model;

class Remise extends Model
{
    use HasFactory ;

    protected $fillable = [
        'employe_id',
        'date',
        'montant_attendu',
        'montant_remis',
        'manquant',
        'commentaire',
    ] ;

    public function employe()
    {
        return $this->belongsTo(Employe ::class) ;
    }

}
