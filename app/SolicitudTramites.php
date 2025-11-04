<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class SolicitudTramites extends Model
{
    protected $table = 'solicitud_tramites';

    protected $guarded = [
        'id'
    ];
    // public function solicitud()
    // {
    //     return $this->hasOne('App\Solicitud', 'id', 'id_solicitud');
    // }

    // public function tramites()
    // {
    //     return $this->hasOne('App\Tramites', 'id', 'id_tramite');
    // }
}
