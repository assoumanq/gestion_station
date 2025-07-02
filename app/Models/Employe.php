<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;

use Illuminate\Database\Eloquent\Model;

class Employe extends Model
{
    use HasFactory;

    protected $fillable = ['nom', 'prenom', 'email','mot_de_passe','poste'];
protected $table='employes';

public function shifts()
{
    return $this->hasMany(Shift::class);
}
    
public function ventes() {
    return $this->hasMany(Vente::class);
}

public function salaires() {
    return $this->hasMany(Salaire::class);
}

}
