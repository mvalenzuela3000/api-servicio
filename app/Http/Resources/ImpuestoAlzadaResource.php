<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class ImpuestoAlzadaResource extends JsonResource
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
            'NRO_EXPEDIENTE_ARIT' => $this->numero_recurso_alzada,
            'FECHA_INTERPOSICION_RECURSO_ALZADA' => $this->fecha_presentacion,
            'ACTUACIONES' => ActuacionResource::collection($this->alzActuaciones),
            // 'PRESENTACION' => MemorialResource::collection($this->Memorial),
            'FECHA_PRESENTACION_MEMORIAL_DE_RESPUESTA_AL_RECURSO' => $this->Memorial->first()->fecha_recepcion,
            'NRO_RESOLUCION_RECURSO_ALZADA' => $this->numero_res_alzada,
            'FORMA_RESOLUCION_RECURSO_ALZADA' => $this->alzActuaciones->where('id_tipo_actuacion', 11)?->first()?->AlzNotificacionesAsig->count() > 0 ? $this->TipoResolucion?->descripcion : ''
        ];
    }
}
