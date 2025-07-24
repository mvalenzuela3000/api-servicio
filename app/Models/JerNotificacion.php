<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

class JerNotificacion extends Model
{
    //
    protected $table = 'jerarquico.jer_notificaciones';

    public function getFechaHoraNotificacionAttribute($value): ?string
    {
        return $value ? Carbon::parse($value)->format('d/m/Y') : null;
    }

    public function JerarquicoJerActuacion()
    {
        return $this->belongsTo(JerarquicoJerActuacion::class, 'id_actuacion', 'id');
    }

    public function parTiposDemandantes()
    {
        return $this->belongsTo(parTiposDemandantes::class, 'id_tipo_demandante', 'id');
    }
}