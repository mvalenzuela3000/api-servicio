<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class AduanaAlzadaResource extends JsonResource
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
            'EXPEDIENTE' => $this->numero_recurso_alzada,
            'ADMINISTRACION_TRIBUTARIA' => $this->parSubadministracionTributaria->descripcion,
            'RECURRENTE' => $this->razon_social,
            'ACTO_ADMINISTRATIVO_IMPUGNADO' => ActosImpugnadosResource::collection($this->alzActosImpugnados),
            'ACTUACIONES' => ActuacionResource::collection($this->alzActuaciones),
            'FECHA_RESPUESTA_AL_RECURSO_DE_ALZADA' => $this->fecha_respuesta_administracion,
            'FECHA_ESTIMADA_PARA_LA_EMISISON_DE_LA_RESOLUCION_DEL_RECURSO_DE_ALZADA' => $this->fecha_vencimiento,
            'NRO_RESOLUCION_ALZADA' => $this->numero_res_alzada,
            'DETERMINACION_ASUMIDA_EN_LA_RESOLUCION_DE_ALZADA' => $this->alzActuaciones->where('id_tipo_actuacion', 11)?->first()?->AlzNotificacionesAsig->count() > 0 ? $this->tipoResolucion?->descripcion : ''
        ];
    }
}
