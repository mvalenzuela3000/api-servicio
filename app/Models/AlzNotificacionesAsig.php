<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AlzNotificacionesAsig extends Model
{
    //
    protected $table = 'alzada.alz_notificaciones';

    protected function casts(): array
    {
        return [
            // 'fecha_hora_notificacion' => 'datetime',
            'fecha_hora_notificacion' => 'datetime:d-m-Y',
        ];
    }

    // protected $casts = [
    //     'fecha_hora_notificacion' => 'date:d/m/Y',
    // ];

    public function alzActuaciones(): BelongsTo {
        return $this->belongsTo(alzActuaciones::class, 'id_actuacion', 'id');
    }

    public function parTiposDemandantes(): BelongsTo {
        return $this->belongsTo(parTiposDemandantes::class, 'id_tipo_demandante', 'id');
    }
}
