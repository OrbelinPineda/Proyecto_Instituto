<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class instituto extends Model
{
    use HasFactory;

    protected $table = 'institutos';

    protected $primaryKey ='id';

    public $incrementing = true;

    protected $keytype ='integer';

    protected $fillable= [

        'clave_centro_seit',
        'rfc_director',
        'rfc_subadmvo',
        'rfc_subacademico',
        'rfc_subplaneacion',
        'rfc_jrechum',
        'rfc_jescolares',
        'director_per_seit',
        'firma_per_seit',
        'director_dgit',
        'firma_dgit',


    ];


}
