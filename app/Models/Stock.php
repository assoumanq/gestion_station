<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Stock extends Model
{
    //
    use HasFactory;
    protected $fillable = ['produit_id', 'entrepot_id', 'quantite'];

    public function produit() {
        return $this->belongsTo(Product::class);
    }

    public function entrepot() {
        return $this->belongsTo(Warehouse::class);
    }
}
