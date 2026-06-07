<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class projet extends Model
{
        protected $fillable = [
        'client_id',
        'titre',
        'description',
        'statut',
        'budget',
        'date_limite',
    ];

    public function client()
    {
        return $this->belongsTo(Client::class);
    }

    public function taches()
    {
        return $this->hasMany(Tache::class);
    }

}
