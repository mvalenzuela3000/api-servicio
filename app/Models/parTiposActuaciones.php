<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class parTiposActuaciones extends Model
{
    //
    protected $table = "parametricas.par_tipos_actuaciones";

    public function alzActuaciones(): HasMany
    {
        return $this->hasMany(alzActuaciones::class, 'id_tipo_actuacion', 'id');
    }

    public function JerarquicoJerActuacion()
    {
        return $this->hasMany(JerarquicoJerActuacion::class, 'id_tipo_actuacion', 'id');
    }
}
