<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class alzActuaciones extends Model
{
    //
    protected $table = "alzada.alz_actuaciones";

    public function getFechaEmisionAttribute($value): ?string
    {
        // Si el valor no es nulo, lo parseamos con Carbon y lo formateamos.
        // El casting previo ya nos da un objeto Carbon, pero es buena práctica verificar.
        return $value ? Carbon::parse($value)->format('d-m-Y') : null;
    }
    
    public function AlzRecursoAlzada(): BelongsTo {
        return $this->belongsTo(AlzRecursoAlzada::class, 'id_recurso_alzada', 'id');
    }
    
    //
    public function parTiposActuaciones(): BelongsTo
    {
        return $this->belongsTo(parTiposActuaciones::class, 'id_tipo_actuacion', 'id');
    }    
    //
    public function AlzNotificacionesAsig(): HasMany
    {
        return $this->hasMany(AlzNotificacionesAsig::class, 'id_actuacion', 'id');
    }    
}
