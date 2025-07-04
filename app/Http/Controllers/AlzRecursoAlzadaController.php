<?php

namespace App\Http\Controllers;

use App\Http\Resources\AduanaAlzadaResource;
use App\Models\AlzRecursoAlzada;
use App\Models\parSubadministracionTributaria;
use Illuminate\Http\Request;

class AlzRecursoAlzadaController extends Controller
{
    //
    public function listadoAlzAduanaAlzNew($tipo, $cadena) {
        // ini_set('memory_limit', '512M');
        // $viewData = [];
        // $viewData['tipo'] = $tipo;
        // $viewData['cadena'] = $cadena;
        // return response()->json($viewData);
        // $recursoAlzada = AlzRecursoAlzada::all();
        // $recursoAlzada = AlzRecursoAlzada::paginate(10);

        // $recursoAlzada = parSubadministracionTributaria::all();

        // estamos haciendo un llamado a todos los AlzRecursoAlzada
        // y a las id con su descripcion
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
                    11,19,21,114,500,501,502,503,12,16,56,57,25,31,30,26,28,27,29,61,60,86,58,59,87,85,100])->orderBy('fecha_emision');
            },
            'alzActuaciones.parTiposActuaciones' => function ($query) {
                $query->select('descripcion', 'id');
            },
            'alzActuaciones.AlzNotificacionesAsig' => function ($query) {
                $query->select('id', 'id_actuacion', 'fecha_hora_notificacion', 'id_tipo_demandante')
                    ->where('estado', '>', 0)->orderBy('id_tipo_demandante');
            },
            'alzActuaciones.AlzNotificacionesAsig.parTiposDemandantes' => function ($query) {
                $query->select('id', 'descripcion');
            },
            'tipoResolucion'=>function($query){
                $query->select('id','descripcion');
            },
        ])->whereRelation('parSubadministracionTributaria', 'id_administracion_tributaria', $idAdministracion)->where('estado', '>', 0);

        if($tipo==1){
            $recursosAlzada=$recursosAlzada->where('numero_recurso_alzada',base64_decode($cadena));
        }
        if($tipo==2){
            $recursosAlzada=$recursosAlzada->where('razon_social','ilike','%'.base64_decode($cadena).'%');
        }
        $recursosAlzada=$recursosAlzada->select('id', 'numero_recurso_alzada', 'id_subadministracion_tributaria', 'razon_social', 'numero_res_alzada', 'fecha_respuesta_administracion', 'fecha_vencimiento', 'id_tipo_resolucion')
            ->get();
            // ->paginate(3);
        return AduanaAlzadaResource::collection($recursosAlzada);

        // ])->select('id','razon_social','id_subadministracion_tributaria')->paginate(1);
        // ])->select('id', 'razon_social', 'id_subadministracion_tributaria')->get();
        // ])->paginate(1);
        // return response()->json(["recursosAlzada" => $recursosAlzada]);
    }
}
