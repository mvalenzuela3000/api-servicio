<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class parTipoActo extends Model
{
    //
    protected $table = "parametricas.par_tipos_actos";

    public function alzActosImpugnados(): HasMany {
        return $this->hasMany(alzActosImpugnados::class, 'id_tipo_acto', 'id');
    }
}
