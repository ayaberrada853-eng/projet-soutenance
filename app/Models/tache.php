<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class tache extends Model
{
    protected $fillable = [
        'projet_id',
        'titre',
        'description',
        'priorite',
        'terminee',
        'date_limite',
    ];

    public function projet()
    {
        return $this->belongsTo(Projet::class);
    }

}
