<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class AduanaJerarquicoResource extends JsonResource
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
            'EXPEDIENTE' => $this->numero_recurso_jerarquico,
            /* no sirve xd, se usa un collection si o si
            'alzInterposicionJerarquico' => $this->alzInterposicionJerarquico->id_recurso_jerarquico, */
            // 'ALZ_INTERPOSICION_JERARQUICO' => InterposicionJerarquicoResource::collection($this->alzInterposicionJerarquico),
            // no sirve
            /* 'RECURRENTE' => $this->alzInterposicionJerarquico->AlzRecursoAlzada->razon_social, */
            'RECURRENTE' => $this->alzInterposicionJerarquico->map->AlzRecursoAlzada->pluck('razon_social'),
            'ACTUACIONES_ALZADA' => ActuacionResource::collection($this->alzInterposicionJerarquico->map->AlzRecursoAlzada->map->alzActuaciones->map),
            'ACTUACIONES_JERARQUICO' => ActuacionResource::collection($this->JerarquicoJerActuacion),
            'FECHA_ESTIMADA_PARA_LA_EMISION_DE_LA_RESOLUCION_DEL_RECURSO_JERARQUICO' => $this->fecha_vencimiento,
            'NRO_RESOLUCION_JERARQUICA' => $this->numero_res_jerarquico,
            'DETERMINACION_ASUMIDA_EN_LA_RESOLUCION_JERARQUICA' => $this->TipoResolucion?->descripcion,
        ];
    }
}