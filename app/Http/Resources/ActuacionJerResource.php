<?php

namespace App\Http\Resources;

use App\Models\AlzRecursoAlzada;
use Illuminate\Http\Resources\Json\JsonResource;

class ActuacionJerResource extends JsonResource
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
            'TIPO' => $this->parTiposActuaciones?->descripcion,
            'FECHA_NOTIFICACION' => $this->fecha_emision,
            'NOTIFICACIONES' => JerNotificacionResource::collection($this->JerNotificacion)
        ];
    }
}