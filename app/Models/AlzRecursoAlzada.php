<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AlzRecursoAlzada extends Model
{
    // 1 parametricaSubAdministracionTributaria tiene N alzadas
    protected $table = 'alzada.alz_recursos_alzada';

    public function parSubadministracionTributaria(): BelongsTo
    {
        return $this->belongsTo(parSubadministracionTributaria::class, 'id_subadministracion_tributaria', 'id');
    }
}
