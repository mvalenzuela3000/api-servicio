<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class ImpuestosAlzadaResource extends JsonResource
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
            'N° EXPEDIENTE' => $this->numero_recurso_alzada,
            'FECHA INTERPOSICION' => $this->fecha_presentacion,
        ];
    }
}
