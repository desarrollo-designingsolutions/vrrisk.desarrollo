<?php

namespace App\Http\Controllers\api;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

use Illuminate\Http\Request;
use App\Models\Empresas;
use App\Models\Usuarios;
use App\Models\TipoActividad;
use App\Models\Ciudades;
use Illuminate\Support\Facades\DB;
use App\Models\Presupuesto;
use App\Models\Log;

use \DateTime;

class EmpresaController extends Controller
{
    public function create(Request $request)
    {
        $token = $request->bearerToken();

        $infoUsuario = Usuarios::first();
        if (!$infoUsuario) {
            return ['code' => 405, 'message' => 'Session expirada'];
        }

        // validar si ya existe el NIT
        $empresaNIT = Empresas::where('nit', $request->nit)->first();
        if ($empresaNIT != NULL) {
            return ['code' => 400, 'message' => 'Este NIT ya se encuentra registrado'];
        }

        $nombreLogo = '';

        if (isset($request->photo)) {
            $cleanImg = explode(',', $request->photo['img64']);
            $decodeImg = base64_decode($cleanImg[1]);
            $myme = explode('/', $request->photo['type']);
            $nombreLogo = Str::uuid()->toString() . '.' . $myme[1];
            Storage::disk('public')->put($nombreLogo, $decodeImg);
        }

        $fecha_inicio  = new DateTime($request->fecha_inicio);

        $fecha_fin  = (isset($request->fecha_fin)) ? new DateTime($request->fechaCotizacion) : '';
        //echo $fecha_inicio->format('Y-m-d') ;exit;
        $empresa = new Empresas;
        $empresa->nombre = $request->nombre;
        $empresa->nit = $request->nit;
        $empresa->direccion = $request->direccion;
        $empresa->persona_contacto = $request->persona_contacto;
        $empresa->cargo = $request->cargo;
        $empresa->email = $request->email;
        $empresa->telefono = $request->telefono;
        $empresa->representante = $request->representante;
        $empresa->comision = $request->comision;
        $empresa->comision_empresa = $request->comision_empresa;
        $empresa->codigo_actividad = $request->codigo_actividad;
        $empresa->gerente = $request->gerente;
        $empresa->telefono_gerente = $request->telefono_gerente;
        $empresa->correo_gerente = $request->correo_gerente;

        $empresa->comision = $request->comision;
        $empresa->fecha_inicio = $fecha_inicio->format('Y-m-d');
        $empresa->fecha_fin = (isset($request->fecha_fin)) ? $fecha_fin->format('Y-m-d') : NULL;
        $empresa->cantidad_trabajadores = $request->cantidad_trabajadores;
        $empresa->sedes = $request->sedes;
        $empresa->logo =  $nombreLogo;
        $empresa->ciudades = json_encode($request->ciudades);
        $empresa->save();

        $log = new Log();
        $log->user_id = $infoUsuario->id;
        $log->modulo = 'Empresa';
        $log->descripcion  = 'Creación de empresa  datos:' . json_encode($empresa, true);
        $log->save();

        return ['code' => 200, 'message' => 'Empresa creada correctamente'];
    }

    public function edit(Request $request)
    {
        $token = $request->bearerToken();

        $infoUsuario = Usuarios::first();
        if (!$infoUsuario) {
            return ['code' => 405, 'message' => 'Session expirada'];
        }

        $empresa = Empresas::where('id', $request->id)->first();
        if (!$empresa) {
            return ['code' => 401, 'message' => 'No se enontró empresa'];
        }

        $nombreLogo = '';

        if (isset($request->photo)) {
            $cleanImg = explode(',', $request->photo['img64']);
            $decodeImg = base64_decode($cleanImg[1]);
            $myme = explode('/', $request->photo['type']);
            $nombreLogo = Str::uuid()->toString() . '.' . $myme[1];
            Storage::disk('public')->put($nombreLogo, $decodeImg);
        }

        $fecha_inicio  = new DateTime($request->fecha_inicio);
        $fecha_fin  = (isset($request->fecha_fin)) ? new DateTime($request->fechaCotizacion) : '';

        $empresa->nombre = $request->nombre;
        $empresa->nit = $request->nit;
        $empresa->direccion = $request->direccion;
        $empresa->persona_contacto = $request->persona_contacto;
        $empresa->cargo = $request->cargo;
        $empresa->email = $request->email;
        $empresa->telefono = $request->telefono;
        $empresa->representante = $request->representante;

        $empresa->comision = $request->comision;
        $empresa->comision_empresa = $request->comision_empresa;


        $empresa->codigo_actividad = $request->codigo_actividad;
        $empresa->gerente = $request->gerente;
        $empresa->telefono_gerente = $request->telefono_gerente;
        $empresa->correo_gerente = $request->correo_gerente;

        $empresa->comision = $request->comision;
        $empresa->fecha_inicio = $fecha_inicio->format('Y-m-d');
        $empresa->fecha_fin = (isset($request->fecha_fin)) ? $fecha_fin->format('Y-m-d') : NULL;
        $empresa->cantidad_trabajadores = $request->cantidad_trabajadores;
        $empresa->sedes = $request->sedes;
        $empresa->logo =  $nombreLogo;
        $empresa->ciudades = json_encode($request->ciudades);
        $empresa->save();

        $filter = ['ano' => date('Y'), 'empresa_id' => $empresa->id];
        $presupuestos = Presupuesto::where($filter)->where('status', '=', 'activo')->get();
        foreach ($presupuestos as $row) {
            $row->comision = $request->comision;
            $row->save();
        }

        $log = new Log();
        $log->user_id = $infoUsuario->id;
        $log->modulo = 'Empresa';
        $log->descripcion  = 'Actualización de empresa  datos:' . json_encode($empresa, true);
        $log->save();

        return ['code' => 200, 'message' => 'Empresa actualizada correctamente'];
    }

    public function  call(Request $request)
    {
        $token = $request->bearerToken();

        $infoUsuario = Usuarios::first();
        if (!$infoUsuario) {
            return ['code' => 405, 'message' => 'Session expirada'];
        }

        $empresas = DB::table('empresas')
            ->where('status', '=', 'activo')
            ->orderByRaw('nombre asc')
            ->get();
        $empresas = $empresas;

        return ['code' => 200, 'data' => $empresas];
    }

    public function info(Request $request, $id)
    {
        $token = $request->bearerToken();

        $infoUsuario = Usuarios::first();
        if (!$infoUsuario) {
            return ['code' => 405, 'message' => 'Session expirada'];
        }

        $empresas = Empresas::where('id', $id)->first();
        $ciudades = null;
        if ($empresas->ciudades == null) {
            //return ['ln 147'=> $empresas ];
            $ciudades = Ciudades::all();
        } else {
            $ciudades = json_decode($empresas->ciudades);
            //return ['ln 151'=> $empresas ];
        }

        $empresas->ciudades = $ciudades;
        return ['code' => 200, 'data' => $empresas, 'ciudades' => $ciudades];
    }

    public function catalogos(Request $request)
    {
        $token = $request->bearerToken();

        $infoUsuario = Usuarios::first();
        if (!$infoUsuario) {
            return ['code' => 405, 'message' => 'Session expirada'];
        }

        $actividades = TipoActividad::all();

        return ['code' => 200, 'data' => $actividades];
    }

    public function ciudades(Request $request)
    {
        $token = $request->bearerToken();

        $infoUsuario = Usuarios::first();
        if (!$infoUsuario) {
            return ['code' => 405, 'message' => 'Session expirada'];
        }
        return ['code' => 200, 'data' => Ciudades::all()];
    }

    public function delete(Request $request, $id)
    {
        $token = $request->bearerToken();

        $infoUsuario = Usuarios::first();
        if (!$infoUsuario) {
            return ['code' => 405, 'message' => 'Session expirada'];
        }

        $empresa = Empresas::where('id', $id)->first();
        $empresa->status = 'eliminada';
        $empresa->save();
        return ['code' => 200, 'message' => 'Empresa eliminada correctamente'];
    }
}
