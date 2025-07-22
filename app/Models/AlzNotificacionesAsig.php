<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AlzNotificacionesAsig extends Model
{
    //
    protected $table = 'alzada.alz_notificaciones';

    public function getFechaHoraNotificacionAttribute($value): ?string
    {
        // Si el valor no es nulo, lo parseamos con Carbon y lo formateamos.
        // El casting previo ya nos da un objeto Carbon, pero es buena práctica verificar.
        return $value ? Carbon::parse($value)->format('d-m-Y') : null;
    }

    public function alzActuaciones(): BelongsTo
    {
        return $this->belongsTo(alzActuaciones::class, 'id_actuacion', 'id');
    }

    public function parTiposDemandantes(): BelongsTo
    {
        return $this->belongsTo(parTiposDemandantes::class, 'id_tipo_demandante', 'id');
    }

    // public function JerarquicoJerActuacion(): BelongsTo {
    //     return $this->belongsTo(JerarquicoJerActuacion::class, 'id_actuacion', 'id');
    // }
}