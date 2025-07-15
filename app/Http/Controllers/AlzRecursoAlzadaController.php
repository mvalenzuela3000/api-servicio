<?php

namespace App\Http\Controllers;

use App\Http\Resources\AduanaAlzadaResource;
use App\Http\Resources\ImpuestosAlzadaResource;
use App\Models\AlzRecursoAlzada;
use App\Models\JerRecursosJerarquicos;
use App\Models\parSubadministracionTributaria;
use Illuminate\Http\Request;

class AlzRecursoAlzadaController extends Controller
{
    //
    public function listadoAlzAduanaAlzNew($tipo, $cadena)
    {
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
                    ->where('estado', '>', 0)->whereIn('id_tipo_actuacion', [3,5,8,9,41,
                    11,19,21,114,500,501,502,503,12,16,56,57,25,31,30,26,28,27,29,61,60,86,58,59,87,85,100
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
            'tipoResolucion' => function ($query) {
                $query->select('id', 'descripcion');
            },
        ])->whereRelation('parSubadministracionTributaria', 'id_administracion_tributaria', $idAdministracion)->where('estado', '>', 0);

        if ($tipo == 1) {
            $recursosAlzada = $recursosAlzada->where('numero_recurso_alzada', base64_decode($cadena));
        }
        if ($tipo == 2) {
            $recursosAlzada = $recursosAlzada->where('razon_social', 'ilike', '%' . base64_decode($cadena) . '%');
        }
        $recursosAlzada = $recursosAlzada->select('id', 'numero_recurso_alzada', 'id_subadministracion_tributaria', 'razon_social', 'numero_res_alzada', 'fecha_respuesta_administracion', 'fecha_vencimiento', 'id_tipo_resolucion')
            ->get();
        return AduanaAlzadaResource::collection($recursosAlzada);
    }
//
    public function listadoJerAduanaJerNew($tipo, $cadena)
    {
        $idAdministracion = 2;
        $recursosJerarquico = JerRecursosJerarquicos::first()->get();
        // with([
        // ])->whereRelation('parSubadministracionTributaria', 'id_administracion_tributaria', $idAdministracion)->where('estado', '>', 0);
        // return AduanaAlzadaResource::collection($recursosAlzada);
        return $recursosJerarquico;
    }
    
    public function listadoAlzImpuestoAlzNew($tipo, $cadena)
    {
        $idAdministracion = 2;
        $recursosAlzada = AlzRecursoAlzada::with([
            'alzActuaciones' => function ($query) {
                $query->select('id_recurso_alzada', 'id_tipo_actuacion', 'fecha_emision', 'id')
                    ->where('estado', '>', 0)->whereIn('id_tipo_actuacion', [3,5,8,9,41,
                    11,19,21,114,500,501,502,503,12,16,56,57,25,31,30,26,28,27,29,61,60,86,58,59,87,85,100])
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
            'memoriales' => function ($query) {
                // siempre debe estar presente el FK que relaciona el modelo principal con el modelo actual
                $query->select('id_recurso_alzada', 'fecha_recepcion')
                ->where('id_motivo_memorial', 24)
                ;
            },
            'tipoResolucion' => function ($query) {
                $query->select('id', 'descripcion');
            },
        ]);
        $recursosAlzada = $recursosAlzada->where('numero_recurso_alzada', base64_decode($cadena));
        // siempre debe estar presente el FK que relaciona el modelo principal con el modelo actual
        $recursosAlzada = $recursosAlzada->select('id', 'numero_recurso_alzada', 'fecha_presentacion', 'numero_res_alzada', 'id_tipo_resolucion')
            ->get();
        return ImpuestosAlzadaResource::collection($recursosAlzada);
    }
}