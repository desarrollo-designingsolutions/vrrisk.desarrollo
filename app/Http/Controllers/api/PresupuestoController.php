<?php

namespace App\Http\Controllers\api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Usuarios;
use App\Models\Presupuesto;
use App\Models\Empresas;
use App\Models\Log;

class PresupuestoController extends Controller
{
    public function create(Request $request)
    {
        $token = $request->bearerToken();

        $infoUsuario = Usuarios::first();
        if (!$infoUsuario) {
            return ['code' => 405, 'message' => 'Session expirada'];
        }

        $presupuesto = new Presupuesto;
        $presupuesto->empresa_id = $request->empresaId;
        $presupuesto->ano = $request->ano;
        $presupuesto->mes = $request->mes;
        $presupuesto->aporte = $request->aporte;
        $presupuesto->comision = $request->comision;
        $presupuesto->retencion = $request->retencion;
        $presupuesto->save();

        $log = new Log();
        $log->user_id = $infoUsuario->id;
        $log->modulo = 'Presupuesto';
        $log->descripcion  = 'Creación de presupuesto  datos:' . json_encode($presupuesto, true);
        $log->save();

        return ['code' => 200, 'message' => 'Presupuesto creado correctamente'];
    }

    public function edit(Request $request)
    {
        $token = $request->bearerToken();

        $infoUsuario = Usuarios::first();
        if (!$infoUsuario) {
            return ['code' => 405, 'message' => 'Session expirada'];
        }

        $presupuesto = Presupuesto::where('id', $request->id)->first();
        if (!$presupuesto) {
            return ['code' => 401, 'message' => 'presupuesto no encontrado'];
        }


        $presupuesto->empresa_id = $request->empresaId;
        $presupuesto->ano = $request->ano;
        $presupuesto->mes = $request->mes;
        $presupuesto->aporte = $request->aporte;
        $presupuesto->comision = $request->comision;
        $presupuesto->retencion = $request->retencion;

        $presupuesto->save();

        $log = new Log();
        $log->user_id = $infoUsuario->id;
        $log->modulo = 'Presupuesto';
        $log->descripcion  = 'Actualización de presupuesto  datos:' . json_encode($presupuesto, true);
        $log->save();

        return ['code' => 200, 'message' => 'Presupuesto actualizado correctamente'];
    }

    public function  call(Request $request)
    {
        $token = $request->bearerToken();

        $infoUsuario = Usuarios::first();
        if (!$infoUsuario) {
            return ['code' => 405, 'message' => 'Session expirada'];
        }
        if (isset($request->mes) && isset($request->ano)) {
            $presupuesto = Presupuesto::join('empresas as em', 'em.id', '=', 'presupuestos.empresa_id')->where('ano', $request->ano)->where('mes', $request->mes)->where('presupuestos.status', '=', 'activo')->where('em.status', '=', 'activo')->addSelect('em.nombre')->addSelect('presupuestos.*')->get();
        } else if (isset($request->mes)) {
            $presupuesto = Presupuesto::join('empresas as em', 'em.id', '=', 'presupuestos.empresa_id')->where('mes', $request->mes)->addSelect('em.nombre')->where('presupuestos.status', '=', 'activo')->where('em.status', '=', 'activo')->addSelect('presupuestos.*')->get();
        } else if (isset($request->ano)) {
            $presupuesto = Presupuesto::join('empresas as em', 'em.id', '=', 'presupuestos.empresa_id')->where('ano', $request->ano)->addSelect('em.nombre')->where('presupuestos.status', '=', 'activo')->where('em.status', '=', 'activo')->addSelect('presupuestos.*')->get();
        } else {
            $presupuesto = Presupuesto::join('empresas as em', 'em.id', '=', 'presupuestos.empresa_id')->where('presupuestos.status', '=', 'activo')->where('em.status', '=', 'activo')->addSelect('em.nombre')->addSelect('presupuestos.*')->get();
        }

        return ['code' => 200, 'data' => $presupuesto];
    }


    public function info(Request $request, $id)
    {
        $token = $request->bearerToken();

        $infoUsuario = Usuarios::first();
        if (!$infoUsuario) {
            return ['code' => 405, 'message' => 'Session expirada'];
        }

        $presupuesto = Presupuesto::where('id', $id)->first();

        return ['code' => 200, 'data' => $presupuesto];
    }

    public function cargaMasiva(Request $request)
    {
        $token = $request->bearerToken();

        $infoUsuario = Usuarios::first();
        if (!$infoUsuario) {
            return ['code' => 405, 'message' => 'Session expirada'];
        }

        $error = [];
        $i = 0;

        $obj = $request;

        foreach ($request->archivo as $row) {
            $i += 1;
            $empresa = Empresas::where('nombre', $row['empresa'])->first();
            if (!$empresa) {
                $error[] = ['fila' => $i, 'data' => $row];
            } else {
                $presupuesto = new Presupuesto;
                $presupuesto->empresa_id = $empresa->id;
                $presupuesto->ano = $row['ano'];
                $presupuesto->mes = $row['mes'];
                $presupuesto->aporte = $row['aporte'];
                $presupuesto->comision = $row['comision'];
                $presupuesto->retencion = $row['retencion'];
                $presupuesto->save();
            }
        }

        return ['code' => 200, 'message' => 'Archivo importado correctamente', 'errors' => $error];
    }

    public function delete(Request $request, $id)
    {
        $token = $request->bearerToken();

        $infoUsuario = Usuarios::first();
        if (!$infoUsuario) {
            return ['code' => 405, 'message' => 'Session expirada'];
        }

        $presupuesto = Presupuesto::where('id', $id)->first();
        $presupuesto->status = 'eliminada';
        $presupuesto->save();

        return ['code' => 200, 'message' => 'Presupuesto eliminado correctamente'];
    }
}
