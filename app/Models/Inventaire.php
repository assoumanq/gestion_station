<?php

namespace App\Models;
Use Illuminate\Database\Eloquent\Factories\HasFactory ;
use Illuminate\Database\Eloquent\Model;

class Inventaire extends Model
{
        Protected $fillable = [
        'cuve_id',
        'date',
        'stock_initial',
        'entree',
        'sortie',
        'stock_theorique',
        'stock_reel',
        'ecart',
    ] ;

    Protected $casts = [
        'date'=> 'date',
        'stock_initial' => 'float',
        'entree' => 'float',
        'sortie' => 'float',
        'stock_theorique' => 'float',
        'stock_reel' => 'float',
        'ecart' => 'float',
    ] ;

    Public function cuve()
    {
        return $this->belongsTo(Cuve ::class) ;
    }

}
