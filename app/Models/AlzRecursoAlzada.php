<?php

namespace App\Models;

use Carbon\Carbon;
use DateTimeInterface;
use Illuminate\Database\Eloquent\Model;

use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class AlzRecursoAlzada extends Model
{
    // 1 parametricaSubAdministracionTributaria tiene N alzadas
    protected $table = 'alzada.alz_recursos_alzada';

    // protected function casts(): array
    // {
    //     return [
    //         // 'fecha_vencimiento' => 'datetime:d/m/Y',
    //         // 'fecha_respuesta_administracion' => 'datetime:d/m/Y',
    //         'fecha_vencimiento' => 'date',
    //         'fecha_respuesta_administracion' => 'date',
    //     ];
    // }

    public function getFechaVencimientoAttribute($value): ?string
    {
        // Si el valor no es nulo, lo parseamos con Carbon y lo formateamos.
        // El casting previo ya nos da un objeto Carbon, pero es buena práctica verificar.
        return $value ? Carbon::parse($value)->format('d/m/Y') : null;
    }

    /**
     * Formatea el atributo fecha_respuesta_administracion para la salida.
     */
    public function getFechaRespuestaAdministracionAttribute($value): ?string
    {
        return $value ? Carbon::parse($value)->format('d/m/Y') : null;
    }
    public function getFechaPresentacionAttribute($value): ?string
    {
        return $value ? Carbon::parse($value)->format('d/m/Y') : null;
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
    public function TipoResolucion(): BelongsTo
    {
        return $this->belongsTo(TipoResolucion::class, 'id_tipo_resolucion', 'id');
    }

    public function Memorial(): HasMany {
        return $this->hasMany(Memorial::class, 'id_recurso_alzada', 'id');
    }
    // ok
    public function alzInterposicionJerarquico(): HasMany {
        return $this->hasMany(alzInterposicionJerarquico::class, 'id_recurso_alzada', 'id');
    }
}
