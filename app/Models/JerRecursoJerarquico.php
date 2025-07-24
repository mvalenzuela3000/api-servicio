<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class JerRecursoJerarquico extends Model
{
    //
    protected $table = 'jerarquico.jer_recursos_jerarquicos';

    public function getFechaVencimientoAttribute($value): ?string
    {
        return $value ? Carbon::parse($value)->format('d/m/Y') : null;
    }

    // public function alzInterposicionJerarquico(): HasOne
    // {
    //     /* "Este modelo pertenece a un alzInterposicionJerarquico. Para encontrarlo, 
    //     usa el valor de la columna id de JerRecursoJerarquico
    //     y búscalo en la columna id_recurso_jerarquico de la tabla alz_interposicion_jerarquicos" */
    //     return $this->hasOne(alzInterposicionJerarquico::class, 'id_recurso_jerarquico', 'id');
    // }

    public function alzInterposicionJerarquico(): BelongsTo
    {
        /* "Este modelo pertenece a un alzInterposicionJerarquico. Para encontrarlo, 
        usa el valor de la columna id de JerRecursoJerarquico
        y búscalo en la columna id_recurso_jerarquico de la tabla alz_interposicion_jerarquicos" */
        return $this->belongsTo(alzInterposicionJerarquico::class, 'id', 'id_recurso_jerarquico');
    }

    public function JerarquicoJerActuacion(): HasMany
    {
        return $this->hasMany(JerarquicoJerActuacion::class, 'id_recurso_jerarquico', 'id');
    }

    public function TipoResolucion() 
    {
        return $this->belongsTo(TipoResolucion::class, 'id_tipo_resolucion', 'id');
    }
}