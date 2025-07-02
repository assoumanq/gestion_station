<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Salaire extends Model
{
    use HasFactory;

    protected $fillable = ['employe_id', 'heure_travaillees', 'taux_horaire', 'salaire_mensuel', 'mois'];
protected $tables='salaires';

public function employe() {
    return $this->belongsTo(Employe::class);
}

}
