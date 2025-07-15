<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class ActuacionResource extends JsonResource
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
            // 'id' => $this->parTiposActuaciones?->id,
            // 'FECHA_EMISION' => $this->fecha_emision->format('d/m/Y'),
            'FECHA_EMISION' => $this->fecha_emision,
            'NOTIFICACIONES' => NotificacionResource::collection($this->AlzNotificacionesAsig)
        ];
    }
}
