<?php

namespace App\Http\Resources;

use App\Models\AlzRecursoAlzada;
use Illuminate\Http\Resources\Json\JsonResource;

class ImpuestoJerarquicoResource extends JsonResource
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
            'NUMERO_EXPEDIENTE_AGIT' => $this->numero_recurso_jerarquico,
            'RECURRENTE' => $this->alzInterposicionJerarquico->AlzRecursoAlzada->razon_social,
            'FECHAS_PRESENTACION_RECURSO_JERARQUICO' => MemorialJerResource::collection($this->alzInterposicionJerarquico->AlzRecursoAlzada->Memorial),
            // 'RECURRENTE' => $this->alzInterposicionJerarquico->first()->AlzRecursoAlzada->razon_social,
            'ACTUACIONES_ALZADA' => ActuacionResource::collection($this->alzInterposicionJerarquico->AlzRecursoAlzada->alzActuaciones),
            'NRO_RESOLUCION_RECURSO_JERARQUICO' => $this->numero_res_jerarquico,
            // 'FECHA_EMISION_RESOLUCION_REC_JERARQUICO' => $this->fecha_vencimiento,
            'FORMA_RESOLUCION_REC_JERARQUICO' => $this->TipoResolucion?->descripcion,
            'ACTUACIONES_JERARQUICO' => ActuacionJerResource::collection($this->JerarquicoJerActuacion),
        ];
    }
}
