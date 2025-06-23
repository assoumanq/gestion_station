<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Vente extends Model
{
    //
    use HasFactory;

    protected $fillable = ['pompe_id', 'index_ouverture', 'index_fermeture', 'quantite', 'date_vente'];
protected $tables='ventes';

    public function pompe() {
        return $this->belongsTo(Pompe::class);
    }

   
}
