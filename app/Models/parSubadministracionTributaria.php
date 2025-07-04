<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class parSubadministracionTributaria extends Model
{
    //
    protected $table = 'parametricas.par_subadministraciones_tributarias';

    public function AlzRecursoAlzada(): HasMany
    {
        return $this->hasMany(AlzRecursoAlzada::class, 'id_subadministracion_tributaria', 'id');
    }
}
