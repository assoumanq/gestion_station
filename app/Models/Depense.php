<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Depense extends Model
{
    use HasFactory;

    protected $fillable = ['description', 'categorie_id', 'montant','date_depense'];
protected $table='depenses';
    public function categorie() {
        return $this->belongsTo(CategorieDepense::class);
    }
}
