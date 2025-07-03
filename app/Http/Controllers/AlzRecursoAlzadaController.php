<?php

namespace App\Http\Controllers;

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

        $recursoAlzada = AlzRecursoAlzada::with([
            'parSubadministracionTributaria' => function ($query) {
                $query->select('id', 'descripcion');
            }
        ])->select('id','razon_social')->paginate(1);
        // ])->select('id','razon_social','id_subadministracion_tributaria')->paginate(1);
        // ])->get();
        return response()->json(["recursoAlzada" => $recursoAlzada]);
    }
}
