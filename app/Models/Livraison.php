<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Livraison extends Model
{
    //
    use HasFactory;

    protected $fillable = ['quantite', 'cuve_id', 'date_livraison'];
protected $table='livraisons';
    public function cuve() {
        return $this->belongsTo(Cuve::class);
    }
   

   
}
