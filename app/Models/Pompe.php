<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pompe extends Model
{
    //
    use HasFactory;

    protected $fillable = ['nom', 'cuve_id', 'statut','prix_litre'];
protected $table='pompes';
    public function cuve() {
        return $this->belongsTo(Cuve::class);
    }
    public function ventes() {
        return $this->hasMany(Vente::class);
    }

    public function shifts()
{
    return $this->hasMany(Shift::class);
}

   
}
