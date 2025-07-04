<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class alzActosImpugnados extends Model
{
    //
    protected $table = 'alzada.alz_actos_impugnados';

    public function AlzRecursoAlzada(): BelongsTo
    {
        return $this->belongsTo(AlzRecursoAlzada::class, 'id_recurso_alzada', 'id');
    }

    public function parTipoActo(): BelongsTo
    {
        return $this->belongsTo(parTipoActo::class, 'id_tipo_acto', 'id');
    }
}
