<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class JerarquicoJerActuacion extends Model
{
    //
    protected $table = 'jerarquico.jer_actuaciones';

    public function getFechaEmisionAttribute($value): ?string
    {
        return $value ? Carbon::parse($value)->format('d/m/Y') : null;
    }

    public function JerRecursoJerarquico(): BelongsTo
    {
        return $this->belongsTo(JerRecursoJerarquico::class, 'id_recurso_jerarquico', 'id');
    }

    public function parTiposActuaciones()
    {
        return $this->belongsTo(parTiposActuaciones::class, 'id_tipo_actuacion', 'id');
    }

    // public function AlzNotificacionesAsig(): HasMany
    // {
    //     return $this->hasMany(AlzNotificacionesAsig::class, 'id_actuacion', 'id');
    // }

    public function JerNotificacion(): HasMany
    {
        return $this->hasMany(JerNotificacion::class, 'id_actuacion', 'id');
    }
}