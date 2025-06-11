<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Client extends Model
{
    protected $fillable = [
        'civilite', 'nom', 'prenom', 'email', 'telephone',
        'adresse', 'ville', 'code_postal', 'pays',
        'date_naissance', 'email_verified_at', 'actif', 'created_by'
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'date_naissance' => 'date',
        'actif' => 'boolean',
    ];

    public function factures()
    {
        return $this->hasMany(FactureClient::class);
    }

    public function getNomCompletAttribute()
    {
        return ucfirst($this->prenom) . ' ' . strtoupper($this->nom);
    }
}
