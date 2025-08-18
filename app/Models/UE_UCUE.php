<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UE_UCUE extends Model
{
    protected $fillable = [
        'idUE',
        'idECUE',
        'nbrHcours',
        'nbrHTD',
        'nbrHTPE',
        
    ];

    public function ue()
    {
        return $this->belongsTo(UE::class, 'idUE');
    }
    public function ecue()
    {
        return $this->belongsTo(ECUE::class, 'idECUE');
    }

    
}
