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
            /* 'TIPO' => match ($this->parTiposActuaciones?->descripcion) {
                'AUTO DE RADICATORIA DEL RECURSO JERARQUICO' => 'FECHA_PRESENTACION_RECURSO_JERARQUICO',
                'ALEGATOS ESCRITOS AT' => 'NOTIFICACION_ADMISION_RECURSO_JERARQUICO',
                // Si ninguna de las anteriores coincide, devuelve la descripción original
                default => $this->parTiposActuaciones?->descripcion,
            }, */
            'TIPO' => $this->parTiposActuaciones?->descripcion,
            'FECHA_EMISION' => $this->fecha_emision,
            'NOTIFICACIONES' => NotificacionResource::collection($this->AlzNotificacionesAsig)
        ];
    }
}