<?php

/** @var \Laravel\Lumen\Routing\Router $router */

/*
|--------------------------------------------------------------------------
| Application Routes
|--------------------------------------------------------------------------
|
| Here is where you can register all of the routes for an application.
| It is a breeze. Simply tell Lumen the URIs it should respond to
| and give it the Closure to call when that URI is requested.
|
*/

$router->post('/auth/login', [
    // que use nuestro AuthController
    'uses'=> 'AuthController@authenticate'
]);

$router->group(
    ['middleware'=>'jwt.auth'], 
    // pasamos a la variable router de web.php como parametro no propio del closure
    function () use ($router){
        $router->post('/aduana/alzada', [
            'uses'=> 'AlzRecursoAlzadaController@listadoAlzAduanaAlz'
        ]);
        $router->post('/aduana/jerarquico', [
            'uses'=> 'AlzRecursoAlzadaController@listadoJerAduanaJer'
        ]);
        $router->post('/impuestos/alzada', [
            'uses'=> 'ImpuestosController@listadoAlzImpuestoAlz'
        ]);
        $router->post('/impuestos/jerarquico', [
            'uses'=> 'ImpuestosController@listadoJerImpuestoJer'
        ]);
    }
);