<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class ActosImpugnadosResource extends JsonResource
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
            'TIPO' => $this->parTipoActo->descripcion,
            'NUMERO' => $this->numero_acto,
            'CITE' => $this->cite_acto
        ];
    }
}
