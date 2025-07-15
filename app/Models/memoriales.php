<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class memoriales extends Model
{
    //
    protected $table = "comunes.memoriales";

    public function alzRecursoAlzada(): BelongsTo {
        return $this->belongsTo(AlzRecursoAlzada::class, 'id_recurso_alzada', 'id');
    }
    
    public function getFechaRecepcionAttribute($value): ?string
    {
        return $value ? Carbon::parse($value)->format('d-m-Y') : null;
    }
}
