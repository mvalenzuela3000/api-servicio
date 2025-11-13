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
            'FECHA_PRESENTACION_MEMORIAL_DE_RESPUESTA_AL_RECURSO' => $this->Memorial->first()?->fecha_recepcion,
            'NRO_RESOLUCION_RECURSO_ALZADA' => $this->numero_res_alzada,
            'FORMA_RESOLUCION_RECURSO_ALZADA' => $this->alzActuaciones->where('id_tipo_actuacion', 11)?->first()?->AlzNotificacionesAsig->count() > 0 ? $this->TipoResolucion?->descripcion : ''
        ];
        /*// 1) Actuaciones: proyectar a un arreglo mínimo
        $actuaciones = $this->whenLoaded('alzActuaciones', function () {
            return $this->alzActuaciones->map(function ($a) {
                return [
                    'id'            => $a->id,
                    'id_tipo'       => $a->id_tipo_actuacion,
                    'tipo'          => $a->relationLoaded('parTiposActuaciones')
                        ? optional($a->parTiposActuaciones)->descripcion
                        : null,
                    'fecha_emision' => $a->fecha_emision,
                    // contamos notificaciones sin serializarlas completas
                    'notificaciones_count' => $a->relationLoaded('AlzNotificacionesAsig')
                        ? $a->AlzNotificacionesAsig->count()
                        : 0,
                ];
            });
        });

        // 2) Memorial (hasMany/hasOne filtrado por id_motivo_memorial=24):
        // null-safe: puede no existir
        $fechaMemorial = null;
        if ($this->relationLoaded('Memorial')) {
            $m = is_iterable($this->Memorial) ? $this->Memorial->first() : $this->Memorial;
            $fechaMemorial = $m ? $m->fecha_recepcion : null;
        }

        // 3) Forma de resolución: usar colecciones ya cargadas
        $tieneNotificacionResolucion = false;
        if ($this->relationLoaded('alzActuaciones')) {
            $resol = $this->alzActuaciones->firstWhere('id_tipo_actuacion', 11);
            if ($resol && $resol->relationLoaded('AlzNotificacionesAsig')) {
                $tieneNotificacionResolucion = $resol->AlzNotificacionesAsig->isNotEmpty();
            }
        }
        $formaResolucion = $tieneNotificacionResolucion
            ? optional($this->TipoResolucion)->descripcion
            : '';

        return [
            'NRO_EXPEDIENTE_ARIT'                          => $this->numero_recurso_alzada,
            'FECHA_INTERPOSICION_RECURSO_ALZADA'           => $this->fecha_presentacion,
            'ACTUACIONES'                                  => $actuaciones,
            'FECHA_PRESENTACION_MEMORIAL_DE_RESPUESTA_AL_RECURSO' => $fechaMemorial,
            'NRO_RESOLUCION_RECURSO_ALZADA'                => $this->numero_res_alzada,
            'FORMA_RESOLUCION_RECURSO_ALZADA'              => $formaResolucion,
        ];*/
    }
}
