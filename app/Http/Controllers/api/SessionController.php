<?php

namespace App\Http\Controllers\api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;
use App\Models\Usuarios;
use App\Models\Log;

class SessionController extends Controller
{
    //
    public function index(Request $request){
        $tmpPassword = Crypt::encryptString('holi');
        $tmpdescrypt = Crypt::decryptString($tmpPassword);
        $data = ['code' => 200, 'message' => 'llego', 'encriptado'=>$tmpPassword, 'desencriptado' => $tmpdescrypt ];
        return $data;
    }

    public function autenticar(Request $request){
        $usuario = Usuarios::where('email' , $request->email)->first();

        if(!$usuario){
            return ['code' => 401, 'message' => 'Usuario o contraseña incorrecta'];
        }

        $decrypt = Crypt::decryptString($usuario->password);
        if($request->password != $decrypt){
            return ['code' => 401, 'message' => 'Usuario o contraseña incorrecta'];
        }


        // genera token_web
        $token_web = Str::uuid()->toString();
        $usuario->token_web = $token_web;
        $usuario->save();

        $infoUser = [];
        $infoUser['id'] = $usuario->id;
        $infoUser['nombre'] = $usuario->nombre.' '.$usuario->apellido;
        $infoUser['email'] = $usuario->email;
        $infoUser['token_web'] = $usuario->token_web;
        $infoUser['rol'] = $usuario->rol_id;

        $log = new Log();
        $log->user_id = $usuario->id;
        $log->modulo = 'Login';
        $log->descripcion  = 'Inicio de sesión';
        $log->save();

        return ['code' => 200, 'data' => $infoUser];
    }

    public function MasterMind(request $request){
        $tmpPassword = Crypt::encryptString('admin');

        $usuario = new Usuarios;
        $usuario->nombre = 'Omar';
        $usuario->apellido = 'Caballero';
        $usuario->email = 'ing.omarkaballero@gmail.com';
        $usuario->password = $tmpPassword;
        $usuario->token_web = '';
        $usuario->rol_id = 1;
        $usuario->save();

        return "creado";
    }



}
