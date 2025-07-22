<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class alzInterposicionJerarquico extends Model
{
    //
    protected $table = 'alzada.alz_interposiciones_jerarquico';

    // public function JerRecursoJerarquico(): BelongsTo
    // {
    //     return $this->belongsTo(JerRecursoJerarquico::class, 'id_recurso_jerarquico', 'id');
    // }
    public function AlzRecursoAlzada(): BelongsTo
    {
        return $this->belongsTo(AlzRecursoAlzada::class, 'id_recurso_alzada', 'id');
    }
}
