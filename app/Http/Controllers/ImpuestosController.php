<?php

namespace App\Http\Controllers;

use App\Http\Resources\ImpuestoAlzadaResource;
use App\Models\AlzRecursoAlzada;

class ImpuestosController extends Controller
{
    public function listadoAlzImpuestoAlzNew($tipo, $cadena)
    {
        $recursosAlzada = AlzRecursoAlzada::with([
            'alzActuaciones' => function ($query) {
                $query->select('id_recurso_alzada', 'id_tipo_actuacion', 'fecha_emision', 'id')
                    ->where('estado', '>', 0)->whereIn('id_tipo_actuacion', [
                        3,
                        5,
                        8,
                        9,
                        41,
                        11,
                        19,
                        21,
                        114,
                        500,
                        501,
                        502,
                        503,
                        12,
                        16,
                        56,
                        57,
                        25,
                        31,
                        30,
                        26,
                        28,
                        27,
                        29,
                        61,
                        60,
                        86,
                        58,
                        59,
                        87,
                        85,
                        100
                    ])
                    // ->where([
                    //     ['estado', '>', '0'],
                    //     ['id_tipo_actuacion', '=', '5'],
                    // ])
                    ->orderBy('fecha_emision');
            },
            'alzActuaciones.AlzNotificacionesAsig' => function ($query) {
                $query->select('id', 'id_actuacion', 'fecha_hora_notificacion', 'id_tipo_demandante')
                    ->where('estado', '>', 0)->orderBy('id_tipo_demandante');
            },
            'alzActuaciones.AlzNotificacionesAsig.parTiposDemandantes' => function ($query) {
                $query->select('id', 'descripcion');
            },
            'alzActuaciones.parTiposActuaciones' => function ($query) {
                $query->select('id', 'descripcion');
            },
            'Memorial' => function ($query) {
                // siempre debe estar presente el FK que relaciona el modelo principal con el modelo actual
                $query->select('id_recurso_alzada', 'fecha_recepcion')
                    ->where('id_motivo_memorial', 24)
                ;
            },
            'TipoResolucion' => function ($query) {
                $query->select('id', 'descripcion');
            },
        ]);
        if ($tipo == 1) {
            $recursosAlzada = $recursosAlzada->where('numero_recurso_alzada', base64_decode($cadena));
        }
        if ($tipo == 2) {
            $recursosAlzada = $recursosAlzada->where('razon_social', 'ilike', '%' . base64_decode($cadena) . '%');
        }
        // siempre debe estar presente el FK que relaciona el modelo principal con el modelo actual
        $recursosAlzada = $recursosAlzada
        ->select(
            'id', 
            'numero_recurso_alzada', 
            'fecha_presentacion', 
            'numero_res_alzada', 
            'id_tipo_resolucion')
        ->get();
        return ImpuestoAlzadaResource::collection($recursosAlzada);
    }
}