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

$router->get('/', function () use ($router) {
    return $router->app->version();
});

$router->get('/aduana/alzada/{tipo}/{cadena}', [
    // que use nuestro AuthController
    'uses'=> 'AlzRecursoAlzadaController@listadoAlzAduanaAlz'
]);
$router->get('/aduana/jerarquico/{tipo}/{cadena}', [
    // que use nuestro AuthController
    'uses'=> 'AlzRecursoAlzadaController@listadoJerAduanaJer'
]);
$router->get('/impuestos/alzada/{tipo}/{cadena}', [
    // que use nuestro AuthController
    'uses'=> 'ImpuestosController@listadoAlzImpuestoAlz'
]);
$router->get('/impuestos/jerarquico/{tipo}/{cadena}', [
    // que use nuestro AuthController
    'uses'=> 'ImpuestosController@listadoJerImpuestoJer'
]);