<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Cuve extends Model
{
    //
    use HasFactory;

    protected $fillable = ['nom', 'capacite', 'stock_actuel'];
protected $table='cuves';
    

public function pompes() {
    return $this->hasMany(Pompe::class);
}
public function cuves() {
    return $this->hasMany(Cuve::class);
}
}
