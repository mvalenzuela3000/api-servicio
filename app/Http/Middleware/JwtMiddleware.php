<?php

namespace App\Http\Middleware;
// librerias a importar

use App\Models\SegUsuario;
use App\Models\User;
use Closure;
use Exception;
use Firebase\JWT\JWT;
use Firebase\JWT\Key;
use Firebase\JWT\ExpiredException;

class JwtMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return mixed
     */
    public function handle($request, Closure $next)
    {
        // Pre-Middleware Action
        // si el request no trae un header que se llame Authorization
        if (!$request->header('Authorization')) {
            return response()->json([
                'error' => 'Se requiere un token para acceder a este recurso'
            ], 401);
        }

        // en caso de si traerlo
        // Sera un explode de algo vacio, porque en la cabecera Bearer_Authorization, Authorization aparece despues de una cadena vacia.
        $array_token = explode(' ', $request->header('Authorization'));
        // se supone que el token viene en 2da posicion ya que la primera posicion siempre sera la palabra bearer.
        $token = $array_token[1];

        try {
            // asignamos a credentials la decodificacion del token, pasando el token, un objeto new Key con el tipo de codificacion necesario
            $credentials = JWT::decode($token, new Key(env('JWT_SECRET'), 'HS256'));
        } catch (ExpiredException $e) { // es una clase que trae el catch
            return response()->json([
                'error' => 'El token ha expirado'
            ], 400);
        } catch (Exception $e) {
            return response()->json([
                'error' => 'Algo ha ocurrido al decodificar el token'
            ], 400);
        }

        // en caso de que todo este correcto
        // que busque el SegUsuario con su id, osea el id del usuario que se introdujo en el subject del token.
        $user = SegUsuario::find($credentials->sub);
        $request->auth = $user;
        $response = $next($request);
        return $response;
    }
}