<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class parTiposDemandantes extends Model
{
    //
    protected $table = "parametricas.par_tipos_demandante";

    public function AlzNotificacionesAsig(): HasMany {
        return $this->hasMany(AlzNotificacionesAsig::class, 'id_tipo_demandante','id');
    }

    public function JerNotificacion() 
    {
        return $this->hasMany(JerNotificacion::class, 'id_tipo_demandante', 'id');
    }
}
