<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UE extends Model
{
    protected $fillable = [
        'idFormation',
        'nom',
        'crédits',
        'semestre',
        'typeUE',
    ];

     public function ue_ucue()
    {
        return $this->hasMany(UE_UCUE::class);
    }

    public function formation()
    {
        return $this->belongsTo(Formation::class, 'idFormation');
    }

    // App\Models\UE.php

public function ecues()
{
    return $this->belongsToMany(ECUE::class, 'u_e__u_c_u_e_s', 'idUE', 'idECUE')
                ->withPivot('nbrHcours', 'nbrHTD', 'nbrHTPE')
                ->withTimestamps();
}

}
