<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class MemorialJerResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array
     */
    
    public function toArray($request)
    {
        return [
            'DESCRIPCION' => $this->motivosMemorial->descripcion,
            'FECHA_PRESENTACION' => $this->fecha_recepcion,
        ];
    }
}
