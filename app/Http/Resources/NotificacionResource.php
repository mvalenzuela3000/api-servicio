<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class NotificacionResource extends JsonResource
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
            'DESTINO' => $this->parTiposDemandantes?->descripcion,
            // 'FECHA_NOTIFICACION' => $this->fecha_hora_notificacion->format('d-m-Y'),
            'FECHA_NOTIFICACION' => $this->fecha_hora_notificacion,
        ];
    }
}
