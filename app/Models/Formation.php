<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Formation extends Model
{
    protected $fillable = [
        'nom',
        'niveau',
        'cycle',
        'désignation'
    ];
        public function UE()
    {
        return $this->hasMany(UE::class);
    }
}
