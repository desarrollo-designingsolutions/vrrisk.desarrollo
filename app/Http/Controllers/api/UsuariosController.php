<?php

namespace App\Http\Controllers\api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;
use App\Models\Usuarios;
use Illuminate\Support\Facades\Log;

use Illuminate\Support\Facades\Mail;
use App\Mail\TestEmail;
use App\Models\User;

class UsuariosController extends Controller
{
    public function create(Request $request){
        $token = $request->bearerToken();

        $infoUsuario = Usuarios::where('token_web' ,$token)->first();
        if(!$infoUsuario){
            return ['code' => 405, 'message' => 'Session expirada'];
        }

        $tmpPassword = Crypt::encryptString('admin');

        // valida si ya existe el correo
        $isEmail = Usuarios::where('email' , $request->email)->first();
        if($isEmail){
            return ['code' => 401, 'message' => 'Este correo ya se encuentra registrado'];
        }

        $tmpPassword  = Crypt::encryptString($request->password);
        $usuario = new Usuarios;
        $usuario->nombre = $request->nombre;
        $usuario->apellido = $request->apellido;
        $usuario->email = $request->email;
        $usuario->password = $tmpPassword;
        $usuario->token_web = '';
        $usuario->rol_id = $request->rol;
        $usuario->save();

        $log = new Log();
        $log->user_id = $infoUsuario->id;
        $log->modulo = 'Usuarios';
        $log->descripcion  = 'Alta de usuario  datos:'.json_encode($usuario, true);
        $log->save();
        return ['code'=> 200, 'message' => 'Usuario creado correctamente'];
    }

    public function edit(Request $request){
        $token = $request->bearerToken();

        $infoUsuario = Usuarios::where('token_web' ,$token)->first();
        if(!$infoUsuario){
            return ['code' => 405, 'message' => 'Session expirada'];
        }

        $usuario = Usuarios::where('id' , $request->id)->first();
        if(!$usuario){
            return ['code'=> 401, 'message' => 'No se encontró usuario'];
        }

        $usuario->nombre = $request->nombre;
        $usuario->apellido = $request->apellido;
        $usuario->email = $request->email;
        $usuario->rol_id = $request->rol_id;
        $usuario->save();

        $log = new Log();
        $log->user_id = $infoUsuario->id;
        $log->modulo = 'Usuarios';
        $log->descripcion  = 'Actualización de usuario  datos:'.json_encode($usuario, true);
        $log->save();

        return ['code'=> 200, 'message' => 'Usuario actualizado correctamente'];
    }

    public function call(Request $request){
        $token = $request->bearerToken();
        Log::info('DEBUG headers', [
        'authorization_header' => $request->header('Authorization'),
        'all_headers' => $request->headers->all(),
        'server_auth' => $request->server('HTTP_AUTHORIZATION'),
        'server_redirect_auth' => $request->server('REDIRECT_HTTP_AUTHORIZATION'),
        'bearer' => $token,
    ]);
        $infoUsuario = Usuarios::where('token_web' ,$token)->first();
        if(!$infoUsuario){
            return ['code' => 405, 'message' => 'Session expirada'];
        }
        $usuarios = Usuarios::all();

        return ['code' => 200, 'data'=>$usuarios ];
    }

    public function detalle(Request $request, $usuarioId){
        $token = $request->bearerToken();

        $infoUsuario = Usuarios::where('token_web' ,$token)->first();
        if(!$infoUsuario){
            return ['code' => 405, 'message' => 'Session expirada'];
        }

        return ['code'=>200 , 'data' => Usuarios::find($usuarioId)];
    }

    public function changePassword(Request $request){

        $info = Usuarios::where('email', $request->email)->first();

        $tmpPassword  = Crypt::encryptString($request->password);
        $info->password = $tmpPassword;
        $info->save();

        return ['coed' => 200, 'message'=> 'contraseña actualizada'];
    }

    public function refreshPassword(Request $request){
        $token = $request->bearerToken();

        $infoUsuario = Usuarios::where('token_web' ,$token)->first();
        if(!$infoUsuario){
            return ['code' => 405, 'message' => 'Session expirada'];
        }

        $usuario = Usuarios::where('id', $request->id)->first();

        $tmpPassword  = Crypt::encryptString($request->password);
        $usuario->password = $tmpPassword;
        $usuario->save();

        return ['code' => 200, 'message'=> 'Contraseña actualizada'];
    }

    public function envioCorreo(Request $request){

        $user = Usuarios::where('email',$request->email)->first();

        if(!$user){
            return ['code' => 200 , 'message' => 'En breve recibiras un correo con los pasos para recuperar tu contraseña'];
        }

        $password = Str::random(8);
        $tmpPassword  = Crypt::encryptString($password);
        $user->password = $tmpPassword;
        $user->save();


        $obj = ['name' => $user->nombre.' '.$user->apellido, 'password' => $password ];
        Mail::to($user->email)->send( new TestEmail($obj) );

        return ['code' => 200 , 'message' => 'En breve recibiras un correo con los pasos para recuperar tu contraseña'];
    }

    public function delete($id){
        $user = Usuarios::find($id);
        $user->delete();
        return ['code' => 200 , 'message' => 'Usuario eliminado con éxito'];
    }
}
