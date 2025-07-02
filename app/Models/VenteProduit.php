<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
class VenteProduit extends Model
{
    use HasFactory;
    Protected $table = 'vente_produits' ;  // adapte selon ta table

    Protected $fillable = [
        'product_id',
        'employe_id',
        'warehouse_id',
        'quantite',
        'montant',
        'date_vente',
    ] ;

    // Relations

    Public function product()
    {
        return $this->belongsTo(Product::class) ;
    }

    Public function employe()
    {
        return $this->belongsTo(Employe::class) ;
    }

    Public function warehouse()
    {
        return $this->belongsTo(Warehouse::class) ;
    }

}
