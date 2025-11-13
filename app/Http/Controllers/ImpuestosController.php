<?php

namespace App\Http\Controllers;

use App\Http\Resources\ImpuestoAlzadaResource;
use App\Http\Resources\ImpuestoJerarquicoResource;
use App\Models\AlzRecursoAlzada;
use App\Models\JerRecursoJerarquico;
use Illuminate\Http\Request;

class ImpuestosController extends Controller
{
    public function listadoAlzImpuestoAlz(Request $request)
    {
        $tipo = $request->input('tipo');
        $cadena = $request->input('cadena');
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
                'id_tipo_resolucion'
            )
            ->get();
        return ImpuestoAlzadaResource::collection($recursosAlzada);
        /*$tipo   = $request->input('tipo');
        $cadena = $request->input('cadena');

        $q = AlzRecursoAlzada::query();

        // Filtros
        if ($tipo == 1) {
            $q->where('numero_recurso_alzada', base64_decode($cadena));
        } elseif ($tipo == 2) {
            $q->where('razon_social', 'ilike', '%' . base64_decode($cadena) . '%');
        }

        // Eager loading mínimo/seguro
        $q->with([
            'alzActuaciones' => function ($query) {
                $query->select('id','id_recurso_alzada','id_tipo_actuacion','fecha_emision')
                    ->where('estado', '>', 0)
                    ->whereIn('id_tipo_actuacion', [3,5,8,9,41,11,19,21,114,500,501,502,503,12,16,56,57,25,32,31,30,26,28,27,29,61,60,86,58,59,87,85,100])
                    ->orderBy('fecha_emision');
            },
            'alzActuaciones.AlzNotificacionesAsig' => function ($query) {
                $query->select('id','id_actuacion','fecha_hora_notificacion','id_tipo_demandante')
                    ->where('estado', '>', 0)
                    ->orderBy('id_tipo_demandante');
            },
            'alzActuaciones.AlzNotificacionesAsig.parTiposDemandantes:id,descripcion',
            'alzActuaciones.parTiposActuaciones:id,descripcion',
            'Memorial' => function ($query) {
                $query->select('id','id_recurso_alzada','fecha_recepcion')
                    ->where('id_motivo_memorial', 24);
            },
            'TipoResolucion:id,descripcion',
        ]);

        // Selección de columnas del principal
        $q->select('id','numero_recurso_alzada','fecha_presentacion','numero_res_alzada','id_tipo_resolucion');

        // PAGINAR (o usar cursorPaginate)
        $recursos = $q->paginate(50);

        return ImpuestoAlzadaResource::collection($recursos);*/
    }

    public function listadoJerImpuestoJer(Request $request)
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
            'alzInterposicionJerarquico.AlzRecursoAlzada.Memorial' => function ($query) {
                // siempre debe estar presente el FK que relaciona el modelo principal con el modelo actual
                $query->select('id_recurso_alzada', 'fecha_recepcion', 'id_motivo_memorial')
                    ->whereIn('id_motivo_memorial', [
                        17,
                        18,
                    ]);
            },
            'alzInterposicionJerarquico.AlzRecursoAlzada.Memorial.motivosMemorial' => function ($query) {
                $query->select('id', 'descripcion')
                    ->where('activo', 1)
                    /* ->whereIn('id', [
                    17,
                    18,
                ]) */;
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
            'TipoResolucion' => function ($query) {
                $query
                    ->select(
                        'id', //xd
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
        // dd($recursosJerarquico);
        return ImpuestoJerarquicoResource::collection($recursosJerarquico);
    }
}
