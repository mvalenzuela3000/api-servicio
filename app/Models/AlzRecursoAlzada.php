<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class AlzRecursoAlzada extends Model
{
    // 1 parametricaSubAdministracionTributaria tiene N alzadas
    protected $table = 'alzada.alz_recursos_alzada';

    protected function casts(): array
    {
        return [
            'fecha_vencimiento' => 'datetime:d-m-Y',
            'fecha_respuesta_administracion' => 'datetime:d-m-Y',
        ];
    }

    // definimos que un recurso de alzada pertenece a una par. Subadministracion Tributaria
    public function parSubadministracionTributaria(): BelongsTo
    {
        return $this->belongsTo(parSubadministracionTributaria::class, 'id_subadministracion_tributaria', 'id');
    }
    // 
    public function alzActosImpugnados(): HasMany
    {
        return $this->hasMany(alzActosImpugnados::class, 'id_recurso_alzada', 'id');
    }
    // 
    public function alzActuaciones(): HasMany
    {
        return $this->hasMany(alzActuaciones::class, 'id_recurso_alzada', 'id');
    }
    // 
    public function tipoResolucion(): BelongsTo
    {
        return $this->belongsTo(tipoResolucion::class, 'id_tipo_resolucion', 'id');
    }


}
