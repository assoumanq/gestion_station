<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;

use Illuminate\Database\Eloquent\Model;

class Shift extends Model
{
    use HasFactory;

    protected $fillable = ['employe_id','pompe_id', 'date', 'heure_debut','heure_fin'];
protected $table='shifts';

public function employe()
{
    return $this->belongsTo(Employe::class);
}

public function pompe()
{
    return $this->belongsTo(Pompe::class);
}
    
    
}
