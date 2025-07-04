<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class alzActuaciones extends Model
{
    //
    protected $table = "alzada.alz_actuaciones";

    protected function casts(): array
    {
        return [
            'fecha_emision' => 'datetime:d-m-Y',
        ];
    }
    
    public function AlzRecursoAlzada(): BelongsTo {
        return $this->belongsTo(AlzRecursoAlzada::class, 'id_recurso_alzada', 'id');
    }
    
    //
    public function parTiposActuaciones(): BelongsTo
    {
        return $this->belongsTo(parTiposActuaciones::class, 'id_tipo_actuacion', 'id');
    }    
    //
    public function AlzNotificacionesAsig(): HasMany
    {
        return $this->hasMany(AlzNotificacionesAsig::class, 'id_actuacion', 'id');
    }    
}
