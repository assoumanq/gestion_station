<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Vente extends Model
{
    //
    use HasFactory;

    protected $fillable = ['pompe_id','employe_id', 'index_ouverture', 'index_fermeture', 'quantite', 'date_vente','montant'];
protected $tables='ventes';

    public function pompe() {
        return $this->belongsTo(Pompe::class);
    }

    public function employe() {
        return $this->belongsTo(Employe::class);
    }

   
}
