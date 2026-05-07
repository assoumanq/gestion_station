<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    //
    use HasFactory;
    protected $connection='tenant';
    protected $fillable = ['nom', 'description', 'type', 'prix_achat', 'prix_vente'];
protected $tables='products';
    public function stocks() {
        return $this->hasMany(Stock::class);
    }
    public function lignes()
    {
        return $this->hasMany(LigneFactureFournisseur::class) ;
    }

    public function mouvements() {
        return $this->hasMany(MouvementStock::class);
    }
}
