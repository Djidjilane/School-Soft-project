<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ECUE extends Model
{
    protected $fillable = [
        'nom',
        
    ];

     public function ue_ucue()
    {
        return $this->hasMany(UE_UCUE::class);
    }

    
}
