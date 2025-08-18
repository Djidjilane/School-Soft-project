<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Etudiant extends Model
{
    protected $fillable = [
        'idFormation',
        'nom',
        'prénom',
        'matricule',
        'date_de_naissance',
        'date_inscription',
        'photo',
        'adresse',
        'parent1_nom',
        'parent1_tel',
        'parent2_nom',
        'parent2_tel',
        'nationalité',
        'sexe',
        'mode_inscription',
        'etat',
        'année_académique',
        'num'
    ];

  

    public function formation()
    {
        return $this->belongsTo(Formation::class, 'idFormation');
    }
}