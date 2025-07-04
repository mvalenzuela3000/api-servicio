<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class tipoResolucion extends Model
{
    //
    protected $table = 'parametricas.par_tipos_resoluciones';
    public function AlzRecursoAlzada(): HasMany {
        return $this->hasMany(AlzRecursoAlzada::class, 'id_tipo_resolucion', 'id');
    }
}
