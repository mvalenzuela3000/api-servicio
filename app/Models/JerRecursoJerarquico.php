<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class JerRecursoJerarquico extends Model
{
    //
    protected $table = 'jerarquico.jer_recursos_jerarquicos';

    public function getFechaVencimientoAttribute($value): ?string
    {
        return $value ? Carbon::parse($value)->format('d-m-Y') : null;
    }

    public function alzInterposicionJerarquico(): HasMany
    {
        return $this->hasMany(alzInterposicionJerarquico::class, 'id_recurso_jerarquico', 'id');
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