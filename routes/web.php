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
    'uses'=> 'AlzRecursoAlzadaController@listadoAlzAduanaAlzNew'
]);
$router->get('/aduana/jerarquico/{tipo}/{cadena}', [
    // que use nuestro AuthController
    'uses'=> 'AlzRecursoAlzadaController@listadoJerAduanaJerNew'
]);
$router->get('/impuestos/alzada/{tipo}/{cadena}', [
    // que use nuestro AuthController
    'uses'=> 'AlzRecursoAlzadaController@listadoAlzImpuestoAlzNew'
]);