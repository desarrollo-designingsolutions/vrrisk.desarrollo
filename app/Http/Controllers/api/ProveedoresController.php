<?php

namespace App\Http\Controllers\api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Usuarios;
use App\Models\Proveedores;
use App\Models\tipoOrden;
use App\Models\Empresas;
use App\Models\TipoPersona;
use App\Models\TipoActividad;
use App\Models\Profesional;
use App\Models\Log;


class ProveedoresController extends Controller
{
    public function create(Request $request){
        $token = $request->bearerToken();

        $infoUsuario = Usuarios::where('token_web' ,$token)->first();
        if(!$infoUsuario){
            return ['code' => 405, 'message' => 'Session expirada'];
        }

        // validar si ya existe el NIT      
        $proveedorNIT = Proveedores::where('nit', $request->nit)->first();
        if($proveedorNIT != NULL){
            return ['code' => 400, 'message' => 'Este NIT ya se encuentra registrado' ]; 
        }

        $proveedor = new Proveedores;
        $proveedor->nombre = $request->nombre;
        $proveedor->tipo_persona = $request->tipoPersona;
        $proveedor->nit = $request->nit;
        $proveedor->telefono = $request->telefono;
        $proveedor->contacto = $request->contacto;
        $proveedor->ciudad = $request->ciudad;
        $proveedor->correo = $request->correo;
        $proveedor->direccion = $request->direccion;
        $proveedor->actividad = $request->actividad;
        $proveedor->Profesional = $request->Profesional;
        
        $proveedor->save();

        $log = new Log();
        $log->user_id = $infoUsuario->id;
        $log->modulo = 'Proveedor';
        $log->descripcion  = 'Creación de proveedor  datos:'.json_encode($proveedor, true);
        $log->save();

        return ['code' => 200, 'message' => 'Proveedor creado correctamente'];   

    }

    public function edit(Request $request){
        $token = $request->bearerToken();

        $infoUsuario = Usuarios::where('token_web' ,$token)->first();
        if(!$infoUsuario){
            return ['code' => 405, 'message' => 'Session expirada'];
        }

        $proveedor = Proveedores::where('id', $request->id)->first();
        if(!$proveedor){
            return ['code' => 401, 'message' => 'Proveedor no encontrado'];
        }

        $proveedor->nombre = $request->nombre;
        $proveedor->tipo_persona = $request->tipoPersona;
        $proveedor->nit = $request->nit;
        $proveedor->telefono = $request->telefono;
        $proveedor->contacto = $request->contacto;
        $proveedor->ciudad = $request->ciudad;
        $proveedor->correo = $request->correo;
        $proveedor->direccion = $request->direccion;
        $proveedor->actividad = $request->actividad;
        $proveedor->Profesional = $request->Profesional;        
        $proveedor->save();

        $log = new Log();
        $log->user_id = $infoUsuario->id;
        $log->modulo = 'Proveedor';
        $log->descripcion  = 'Actualización  de proveedor  datos:'.json_encode($proveedor, true);
        $log->save();

        return ['code' => 200, 'message' => 'Proveedor actualizado correctamente'];        
    }

    public function  call(Request $request){
        $token = $request->bearerToken();

        $infoUsuario = Usuarios::where('token_web' ,$token)->first();
        if(!$infoUsuario){
            return ['code' => 405, 'message' => 'Session expirada'];
        }
        $proveedores = Proveedores::all();

        return ['code' => 200, 'data'=>$proveedores ];
    }

    public function catalogos (request $request){
        $token = $request->bearerToken();

        $infoUsuario = Usuarios::where('token_web' ,$token)->first();
        if(!$infoUsuario){
            return ['code' => 405, 'message' => 'Session expirada'];
        }

        $catalogos = [];
        $catalogos['tipoPersonas'] = TipoPersona::all();
        $catalogos['actividad'] = TipoActividad::all();
        $catalogos['profesional'] = Profesional::all();

        return ['code' => 200, 'data' => $catalogos];
    }
    public function info(Request $request,  $id){
        $token = $request->bearerToken();

        $infoUsuario = Usuarios::where('token_web' ,$token)->first();
        if(!$infoUsuario){
            return ['code' => 405, 'message' => 'Session expirada'];
        }

        $proveedor = Proveedores::where('id', $id)->first();

        return ['code' => 200, 'data' => $proveedor];
    }
}
