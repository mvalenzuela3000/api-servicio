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
            // 'fecha_emision' => 'datetime:d-m-Y',
            'fecha_notifica' => 'datetime:d-m-Y',
        ];
    }

    public function alzActuaciones(): BelongsTo {
        return $this->belongsTo(alzActuaciones::class, 'id_actuacion', 'id');
    }

    public function parTiposDemandantes(): BelongsTo {
        return $this->belongsTo(parTiposDemandantes::class, 'id_tipo_demandante', 'id');
    }
}
