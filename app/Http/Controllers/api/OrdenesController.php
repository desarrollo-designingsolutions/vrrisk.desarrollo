<?php

namespace App\Http\Controllers\api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Empresas;
use App\Models\Usuarios;
use App\Models\Ordenes;
use App\Models\OrdenDetalle;
use App\Models\Proveedores;
use App\Models\tipoOrden;
use App\Models\TipoActividad;
use App\Models\ActividadEspecifica;
use DateTime;
use Illuminate\Support\Facades\DB;
use App\Models\CentroCostos;
use App\Models\Facturas;
use App\Models\Log;
use App\Models\EmpresasFinanciero;

class OrdenesController extends Controller
{
    public function create(Request $request)
    {
        $token = $request->bearerToken();

        $infoUsuario = Usuarios::first();
        if (!$infoUsuario) {
            return ['code' => 405, 'message' => 'Session expirada'];
        }
        $fechaElaboracion  = new DateTime($request->fechaElaboracion);
        $fechaCotizacion  = new DateTime($request->fechaCotizacion);

        $folio = $this->genNoOrden($request->empresa_financiera_id);

        $orden = new Ordenes;
        $orden->empresa_id = $request->empresaId;
        $orden->consecutivo_id = $folio;
        $orden->proveedor_id = $request->proveedorId;
        $orden->fecha_elaboracion = $fechaElaboracion->format('Y-m-d');
        $orden->no_cotizacion = $request->noCotizacion;
        $orden->tipo_orden = $request->tipoOrden;
        $orden->fecha_cotizacion = $fechaCotizacion->format('Y-m-d');
        $orden->status = 'pendiente';
        $orden->actividad_especifica_id = $request->actividad_especifica_id;
        $orden->perfil = $request->perfil;
        $orden->empresa_financiera_id = (isset($request->empresa_financiera_id)) ? $request->empresa_financiera_id : null;

        $orden->centro_costos_id = (isset($request->centro_costo_id)) ? $request->centro_costo_id : null;
        $orden->actividad_id = $request->actividad_id;

        $orden->retencion_ica = $request->retencion_ica;
        $orden->retencion_fuente = $request->retencion_fuente;

        $orden->save();


        foreach ($request->detalle as $row) {
            $detalle = new OrdenDetalle;
            $detalle->orden_id = $orden->id;
            $detalle->horas = $row['horas'];
            $detalle->valor_unitario = $row['valorUnitario'];
            $detalle->valor_total = $row['valorTotal'];
            $detalle->iva = (isset($row['iva'])) ? $row['iva'] : 0;
            $detalle->descripcion = $row['descripcion'];

            $detalle->save();
        }

        $log = new Log();
        $log->user_id = $infoUsuario->id;
        $log->modulo = 'Ordenes';
        $log->descripcion  = 'Creación de nueva orden  datos:' . json_encode($orden, true) . ' -- detalle:' . json_encode($request->detalle);
        $log->save();

        // agregar detalle $orden->id

        return ['code' => 200, 'message' => 'Orden creada correctamente', $orden->id];
    }

    public function edit(Request $request)
    {
        $token = $request->bearerToken();

        $infoUsuario = Usuarios::first();
        if (!$infoUsuario) {
            return ['code' => 405, 'message' => 'Session expirada'];
        }

        $fechaElaboracion  = new DateTime($request->fechaElaboracion);
        $fechaCotizacion  = new DateTime($request->fechaCotizacion);

        $orden = Ordenes::where('id', $request->id)->first();
        $orden->empresa_id = $request->empresaId;
        $orden->proveedor_id = $request->proveedorId;
        $orden->fecha_elaboracion = $fechaElaboracion->format('Y-m-d');
        $orden->no_cotizacion = $request->noCotizacion;
        $orden->tipo_orden = $request->tipoOrden;
        $orden->fecha_cotizacion = $fechaCotizacion->format('Y-m-d');
        $orden->actividad_especifica_id = $request->actividad_especifica_id;
        $orden->perfil = $request->perfil;
        $orden->empresa_financiera_id = (isset($request->empresa_financiera_id)) ? $request->empresa_financiera_id : null;
        $orden->centro_costos_id = (isset($request->centro_costo_id)) ? $request->centro_costo_id : null;
        $orden->actividad_id = $request->actividad_id;
        $orden->retencion_ica = $request->retencion_ica;
        $orden->retencion_fuente = $request->retencion_fuente;

        $orden->save();

        // validar si ya se quito
        $ordenesReq = OrdenDetalle::where('orden_id', $request->id)->get();
        foreach ($ordenesReq as $tmp) {
            $existe = 'no';
            foreach ($request->detalle  as $r) {
                if (isset($r['id']) and $tmp->id == $r['id']) {
                    $existe = 'si';
                }
            }

            if ($existe == 'no') {
                OrdenDetalle::where('id', $tmp->id)->delete();
            }
        }

        foreach ($request->detalle as $row) {

            if (isset($row['id'])) {
                $detalle = OrdenDetalle::where('id', $row['id'])->first();

                $detalle->horas = $row['horas'];
                $detalle->valor_unitario = $row['valor_unitario'];
                $detalle->valor_total = $row['valor_total'];
                $detalle->iva = $row['iva'];
                $detalle->descripcion = $row['descripcion'];

                $detalle->save();
            } else {
                $detalle = new OrdenDetalle;
                $detalle->orden_id = $orden->id;
                $detalle->horas = $row['horas'];
                $detalle->valor_unitario = $row['valor_unitario'];
                $detalle->valor_total = $row['valor_total'];
                $detalle->iva = (isset($row['iva'])) ? $row['iva'] : 0;
                $detalle->descripcion = $row['descripcion'];

                $detalle->save();
            }
        }
        $log = new Log();
        $log->user_id = $infoUsuario->id;
        $log->modulo = 'Ordenes';
        $log->descripcion  = 'Actualización de orden  datos:' . json_encode($orden, true) . ' -- detalle:' . json_encode($request->detalle);
        $log->save();

        return ['code' => 200, 'message' => 'Orden actualizada correctamente'];
    }

    public function  call(Request $request)
    {
        $token = $request->bearerToken();

        $infoUsuario = Usuarios::first();
        if (!$infoUsuario) {
            return ['code' => 405, 'message' => 'Session expirada'];
        }
        $ordenes = Ordenes::select("ordenes.*", DB::raw("DATE_FORMAT(fecha_elaboracion, '%d/%m/%Y') as fecha_elaboracion"), DB::raw("DATE_FORMAT(fecha_cotizacion, '%d/%m/%Y') as fecha_cotizacion"))->join('empresas as em', 'em.id', '=', 'ordenes.empresa_id')->where('em.status', '=', 'activo')->get();

        $lista = [];
        if ($ordenes) {
            foreach ($ordenes as $row) {
                $empresa = Empresas::where('id', $row->empresa_id)->first();
                $proveedor = Proveedores::where('id', $row->proveedor_id)->first();
                $tipoOrden = tipoOrden::where('id', $row->tipo_orden)->first();

                $lista[] = [
                    'id' => $row->id,
                    'empresa_id' => $row->empresa_id,
                    'consecutivo_id' => $row->consecutivo_id,
                    'empresa_nombre' => $empresa->nombre,
                    'proveedor_id' => $row->proveedor_id,
                    'proveedor_nombre' => $proveedor->nombre,
                    'fecha_elaboracion' => $row->fecha_elaboracion,
                    'no_cotizacion' => $row->no_cotizacion,
                    'tipo_orden' => $row->tipo_orden,
                    'tipo_orden_name' => $tipoOrden->nombre,
                    'fecha_cotizacion' => $row->fecha_cotizacion,
                    'status' => $row->status
                ];
            }
        }

        return ['code' => 200, 'data' => $lista];
    }

    public function catalogos(Request $request)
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

        $proveedores = DB::table('proveedores')
            ->orderByRaw('nombre asc')
            ->get();

        $listas = [];
        $listas['empresas'] = $empresas;
        $listas['proveedores'] =  $proveedores;
        $listas['tiposOrden'] = tipoOrden::all();
        $listas['actividadEspecifica'] = ActividadEspecifica::all();
        $listas['actividades'] = TipoActividad::all();


        return ['code' => 200, 'data' => $listas];
    }

    public function info(Request  $request, $id)
    {
        $token = $request->bearerToken();

        $infoUsuario = Usuarios::first();
        if (!$infoUsuario) {
            return ['code' => 405, 'message' => 'Session expirada'];
        }

        $info = [];
        $orden = Ordenes::where('id', $id)->select("ordenes.*", DB::raw("DATE_FORMAT(fecha_elaboracion, '%d/%m/%Y') as fecha_elaboracion"), DB::raw("DATE_FORMAT(fecha_cotizacion, '%d/%m/%Y') as fecha_cotizacion"))->first();
        if (!$orden) {
            return ['code' => 401, 'message' => 'no se encontró información de orden'];
        }

        $centrosCostos = CentroCostos::where('empresa_id', $orden->empresa_financiera_id)->get();
        $info['centrosCostos'] = $centrosCostos;

        $info['orden'] = $orden;
        $detalle = OrdenDetalle::where('orden_id', $orden->id)->get();
        $info['ordenDetalle'] = $detalle;
        return ['code' => 200, 'data' => $info];
    }

    public function ActividadesEspecificas(Request $request, $id = null)
    {

        $token = $request->bearerToken();

        $infoUsuario = Usuarios::first();
        if (!$infoUsuario) {
            return ['code' => 405, 'message' => 'Session expirada'];
        }

        if ($id != null) {
            return ['code' => 200, 'data' => ActividadEspecifica::where('id', $id)->first()];
        } else {
            return ['code' => 200, 'data' => ActividadEspecifica::all()];
        }
    }

    public function AddActividadEspecifica(Request $request)
    {
        $token = $request->bearerToken();

        $infoUsuario = Usuarios::first();
        if (!$infoUsuario) {
            return ['code' => 405, 'message' => 'Session expirada'];
        }

        $actividad = new ActividadEspecifica();
        $actividad->nombre = $request->nombre;
        $actividad->save();


        $log = new Log();
        $log->user_id = $infoUsuario->id;
        $log->modulo = 'Ordenes - Actividades especificas';
        $log->descripcion  = 'Creación de nueva actividad especifica  datos:' . json_encode($actividad, true);
        $log->save();

        return ['code' => 200, 'message' => 'Actividad creada correctamente'];
    }
    public function UpActividadEspecifica(Request $request)
    {
        $token = $request->bearerToken();

        $infoUsuario = Usuarios::first();
        if (!$infoUsuario) {
            return ['code' => 405, 'message' => 'Session expirada'];
        }

        $actividad = ActividadEspecifica::where('id', $request->id)->first();
        $actividad->nombre = $request->nombre;
        $actividad->save();

        $log = new Log();
        $log->user_id = $infoUsuario->id;
        $log->modulo = 'Ordenes - Actividades especificas';
        $log->descripcion  = 'Actualización de actividad especifica  datos:' . json_encode($actividad, true);
        $log->save();

        return ['code' => 200, 'message' => 'Actividad actualizado correctamente'];
    }

    public function EliminarActividadEspecifica(Request $request, $id)
    {
        $actividad = ActividadEspecifica::where('id', $request->id)->delete();
        return ['code' => 200, 'message' => 'Actividad eliminada correctamente'];
    }

    public function eliminar(Request $request, $id)
    {
        $token = $request->bearerToken();

        $infoUsuario = Usuarios::first();
        if (!$infoUsuario) {
            return ['code' => 405, 'message' => 'Session expirada'];
        }

        $orden = Ordenes::where('id', $id)->first();

        //buscar si esta vinculado a una fatura de
        $factura = Facturas::where('orden_id', $orden->id)->first();
        if ($factura) {
            $factura->status = 'pendiente';
            $factura->orden_id = Null;
            $factura->save();
        }

        $orden->status = 'eliminada';
        $orden->save();
        return ['code' => 200, 'message' => 'Orden eliminada correctamente'];
    }

    public function genNoOrden($empresa_id)
    {
        $empresa  = EmpresasFinanciero::where('id', $empresa_id)->first();
        $subNom = substr($empresa->nombre, 0, 2);
        // consultar cantidad de ordenes con el subNom hay en la base de datos
        $init_folios = 0;
        $defaultInsert =  0;
        if ($empresa_id == 1) {
            $init_folios = 647;
        }

        $countFolios = Ordenes::where('consecutivo_id', 'like', '%' . $subNom . '%')->count();

        $currentFolio = ($init_folios + ($countFolios - $defaultInsert)) + 1;

        $folio = $subNom . '-' . $currentFolio;
        return $folio;
    }
}
