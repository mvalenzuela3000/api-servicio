<?php

namespace App\Http\Controllers;

use App\Http\Resources\AduanaAlzadaResource;
use App\Http\Resources\AduanaJerarquicoResource;
use App\Models\AlzRecursoAlzada;
use App\Models\JerRecursoJerarquico;
use Illuminate\Http\Request;

class AlzRecursoAlzadaController extends Controller
{
    //
    public function listadoAlzAduanaAlz(Request $request)
    {
        $tipo = $request->input('tipo');
        $cadena = $request->input('cadena');
        // estamos haciendo un llamado a todos los AlzRecursoAlzada
        $idAdministracion = 2;
        $recursosAlzada = AlzRecursoAlzada::with([
            'parSubadministracionTributaria' => function ($query) {
                $query->select('id', 'descripcion');
            },
            'alzActosImpugnados' => function ($query) {
                $query->select('id', 'id_tipo_acto', 'numero_acto', 'cite_acto', 'id_recurso_alzada');
            },
            'alzActosImpugnados.parTipoActo' => function ($query) {
                $query->select('id', 'descripcion');
            },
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
                        32,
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
                    ])->orderBy('fecha_emision');
            },
            'alzActuaciones.parTiposActuaciones' => function ($query) {
                $query->select('id', 'descripcion');
            },
            'alzActuaciones.AlzNotificacionesAsig' => function ($query) {
                $query->select('id', 'id_actuacion', 'fecha_hora_notificacion', 'id_tipo_demandante')
                    ->where('estado', '>', 0)->orderBy('id_tipo_demandante');
            },
            'alzActuaciones.AlzNotificacionesAsig.parTiposDemandantes' => function ($query) {
                $query->select('id', 'descripcion');
            },
            'TipoResolucion' => function ($query) {
                $query->select('id', 'descripcion');
            },
        ])->whereRelation('parSubadministracionTributaria', 'id_administracion_tributaria', $idAdministracion)->where('estado', '>', 0);

        if ($tipo == 1) {
            $recursosAlzada = $recursosAlzada->where('numero_recurso_alzada', base64_decode($cadena));
        }
        if ($tipo == 2) {
            $recursosAlzada = $recursosAlzada->where('razon_social', 'ilike', '%' . base64_decode($cadena) . '%');
        }
        $recursosAlzada = $recursosAlzada
            ->select(
                'id', 
                'numero_recurso_alzada', 
                'id_subadministracion_tributaria', 
                'razon_social', 
                'numero_res_alzada', 
                'fecha_respuesta_administracion', 
                'fecha_vencimiento', 
                'id_tipo_resolucion'
            )
            ->get();
        return AduanaAlzadaResource::collection($recursosAlzada);
    }
    //
    public function listadoJerAduanaJer(Request $request)
    {
        $tipo = $request->input('tipo');
        $cadena = $request->input('cadena');
        $recursosJerarquico = JerRecursoJerarquico::with([
            'alzInterposicionJerarquico' => function ($query) {
                $query
                    ->select('id_recurso_jerarquico', 'id_recurso_alzada');
            },
            'alzInterposicionJerarquico.AlzRecursoAlzada' => function ($query) {
                $query
                    ->select('id', 'razon_social');
            },
            // estan saliendo mas alzActuaciones de la que deberian
            'alzInterposicionJerarquico.AlzRecursoAlzada.alzActuaciones' => function ($query) {
                $query
                    ->select('id_recurso_alzada', 'id_tipo_actuacion', 'fecha_emision', 'id')
                    ->where('estado', '>', 0)
                    ->whereIn('id_tipo_actuacion', [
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
                        32,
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
                    ])->orderBy('fecha_emision');
            },
            'alzInterposicionJerarquico.AlzRecursoAlzada.alzActuaciones.parTiposActuaciones' => function ($query) {
                $query
                    ->select(
                        'id',
                        'descripcion'
                    );
            },
            'JerarquicoJerActuacion' => function ($query) {
                $query
                    ->select(
                        'id', //abc
                        'id_recurso_jerarquico',
                        'fecha_emision',
                        'id_tipo_actuacion', //REL
                    );
            },
            'JerarquicoJerActuacion.parTiposActuaciones' => function ($query) {
                $query
                    ->select(
                        'id', //REL
                        'descripcion',
                    );
            },
            'JerarquicoJerActuacion.JerNotificacion' => function ($query) {
                $query
                    ->select(
                        'id_actuacion', //abc
                        'fecha_hora_notificacion',
                        'id_tipo_demandante' //abd
                    );
            },
            'JerarquicoJerActuacion.JerNotificacion.parTiposDemandantes' => function ($query) {
                $query
                    ->select(
                        'id', //abd
                        'descripcion'
                    );
            },
            'TipoResolucion' => function ($query) {
                $query
                    ->select(
                        'id', //xd
                        'descripcion'
                    );
            },
        ])
        ->select(
            'id',
            'numero_recurso_jerarquico',
            'fecha_vencimiento',
            'numero_res_jerarquico',
            'id_tipo_resolucion' //xd
        )
        ->where('numero_recurso_jerarquico', base64_decode($cadena))
        ->get();
        if ($tipo == 1) {
            $recursosJerarquico = $recursosJerarquico->where('numero_recurso_jerarquico', base64_decode($cadena));
        }
        if ($tipo == 2) {
            $recursosJerarquico = $recursosJerarquico->where('razon_social', 'ilike', '%' . base64_decode($cadena) . '%');
        }
        return AduanaJerarquicoResource::collection($recursosJerarquico);
    }
}