<?php

namespace App\Http\Controllers;

use App\Models\SegUsuario;
use Firebase\JWT\JWT;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    //
    private $request;

    public function __construct(Request $request)
    {
        $this->request = $request;
    }

    public function jwt(SegUsuario $user)
    {
        $payload = [
            // issue for token
            "iss" => "api-youtube-jwt",
            // subject
            "sub" => $user->id,
            // tiempo cuando fue creado el jwt
            "iat" => time(),
            // tiempo de expiracion del jwt
            "exp" => time() + 60 * 60
        ];
        return JWT::encode($payload, env('JWT_SECRET'), 'HS256');
    }
    // esto es una guarda en caso de que no exista el correo
    public function authenticate(SegUsuario $user)
    {
        // valida la request del objeto que invoca este metodo para ver si tiene el email y password 
        $this->validate($this->request, [
            'login' => 'required',
            'password' => 'required'
        ]);
        // compara el login que viene de la bd con la de la request
        $user = SegUsuario::where('login', $this->request->input('login'))->first();
        // el correo existe?
        if (!$user) {
            return response()->json([
                'error' => "El 'usuario' no existe"
            ], 400);
        }
        // si la pass que estoy pasando es igual a la que tengo en la bd
        if (Hash::check($this->request->input('password'), $user->password)) 
        // && ($this->request->input('activo') >1 ))
        {
            return response()->json([
                'token' => $this->jwt($user)
            ], 200);
        }
        return response()->json([
            'error' => 'El usuario o el password estan incorrectos.',
            'msg' => $user,
            'msg2' => $this->request->input('password'),
        ], 400);
    }
}