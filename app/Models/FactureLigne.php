<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FactureLigne extends Model
{
    protected $fillable=['facture_id','product_id','quantite','prix_unitaire','total'];
    public function facture(){
        return $this->belongsTo(Facture::class);
    }
    public function product(){
        return $this->belongsTo(Product::class);
    }
}
