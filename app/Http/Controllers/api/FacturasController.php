<?php

namespace App\Http\Controllers\api;

use App\Http\Controllers\Controller;
use Illuminate\Http\File;
use Illuminate\Support\Facades\Storage;

use Illuminate\Http\Request;
use Illuminate\Support\Str;
use App\Models\Empresas;
use App\Models\Usuarios;
use App\Models\Ordenes;
use App\Models\OrdenDetalle;
use App\Models\Proveedores;
use App\Models\tipoOrden;
use App\Models\Facturas;
use App\Models\Log;
use DateTime;
use Illuminate\Support\Facades\DB;

class FacturasController extends Controller
{
    public function create(Request $request)
    {
        $token = $request->bearerToken();

        $infoUsuario = Usuarios::first();
        if (!$infoUsuario) {
            return ['code' => 405, 'message' => 'Session expirada'];
        }


        if (isset($request->photo)) {
            $cleanImg = explode(',', $request->photo['img64']);
            $decodeImg = base64_decode($cleanImg[1]);
            $nombreFactura = Str::uuid()->toString() . '.pdf';
            Storage::disk('public')->put($nombreFactura, $decodeImg);
        }

        $nombreOrden = '';
        if (isset($request->orden)) {
            $cleanImgO = explode(',', $request->orden['img64']);
            $decodeImgO = base64_decode($cleanImgO[1]);
            $nombreOrden = Str::uuid()->toString() . '.pdf';
            Storage::disk('public')->put($nombreOrden, $decodeImgO);
        }

        $nombreSeguro = '';
        if (isset($request->seguridad)) {
            $cleanImgS = explode(',', $request->seguridad['img64']);
            $decodeImgS = base64_decode($cleanImgS[1]);
            $nombreSeguro = Str::uuid()->toString() . '.pdf';
            Storage::disk('public')->put($nombreSeguro, $decodeImgS);
        }

        $fecahFactura  = new DateTime($request->fechaFactura);
        $fechaServicio  = new DateTime($request->fechaServicio);


        $fechaPago = null;
        if (isset($request->fechaPago)) {
            $fechaPago  = new DateTime($request->fechaPago);
            $fechaPago  = $fechaPago->format('Y-m-d');
        }

        $factura = new Facturas;
        $factura->proveedor_id = $request->proveedorId;
        $factura->empresa_id = $request->empresaId;
        $factura->no_factura = $request->noFactura;
        $factura->fecha_factura = $fecahFactura->format('Y-m-d');
        $factura->fecha_servicio = $fechaServicio->format('Y-m-d');
        $factura->fecha_pago = $fechaPago;

        $factura->orden_id = $request->ordenId;
        $factura->status = $request->status;
        $factura->path_document = $nombreFactura;

        $factura->path_document_oden = $nombreOrden;
        $factura->path_document_seguro = $nombreSeguro;

        $factura->save();

        $orden = Ordenes::where('id', $request->ordenId)->first();
        $orden->status = 'paid';
        $orden->save();

        $log = new Log();
        $log->user_id = $infoUsuario->id;
        $log->modulo = 'Facturas';
        $log->descripcion  = 'Creación de nueva factura  datos:' . json_encode($factura, true);
        $log->save();

        return ['code' => 200, 'message' => 'Factura agregada correctamente'];
    }

    public function info(Request $request, $id)
    {
        $token = $request->bearerToken();

        $infoUsuario = Usuarios::first();
        if (!$infoUsuario) {
            return ['code' => 405, 'message' => 'Session expirada'];
        }

        $factura = Facturas::where('id', $id)->select("facturas.*", DB::raw("DATE_FORMAT(fecha_factura, '%d/%m/%Y') as fecha_factura"), DB::raw("DATE_FORMAT(fecha_servicio, '%d/%m/%Y') as fecha_servicio"), DB::raw("DATE_FORMAT(fecha_pago, '%d/%m/%Y') as fecha_pago"))->get()->first();

        $array = ['empresa_id' => $factura->empresa_id, 'proveedor_id' => $factura->proveedor_id, 'status' => 'pendiente'];

        $ordenes = Ordenes::where($array)->get();

        $dataOrden = [];
        $arrayCurrent = ['id' => $factura->orden_id];

        $currentOrden = Ordenes::where($arrayCurrent)->first();
        $dataOrden[] = $currentOrden;

        foreach ($ordenes as $ord) {
            foreach ($dataOrden as $row) {
                if ($row->id != $ord->id) {
                    $dataOrden[] = $ord;
                }
            }
        }

        $log = new Log();
        $log->user_id = $infoUsuario->id;
        $log->modulo = 'Facturas';
        $log->descripcion  = 'Consulta de factura con id ' . $id;
        $log->save();

        return ['code' => 200, 'data' => $factura, 'ordenes' => $dataOrden, 'filtros' => $array];
    }

    public function lista(Request $request)
    {
        $token = $request->bearerToken();

        $infoUsuario = Usuarios::first();
        if (!$infoUsuario) {
            return ['code' => 405, 'message' => 'Session expirada'];
        }

        $lista = Facturas::select("facturas.*", DB::raw("DATE_FORMAT(fecha_factura, '%d/%m/%Y') as fecha_factura"), DB::raw("DATE_FORMAT(fecha_servicio, '%d/%m/%Y') as fecha_servicio"))->join('empresas as em', 'em.id', '=', 'facturas.empresa_id')->where('em.status', '=', 'activo')->get();
        $dataInfo = [];


        if ($lista) {
            foreach ($lista as $row) {
                $empresa = Empresas::where('id', $row->empresa_id)->first();
                $proveedor = Proveedores::where('id', $row->proveedor_id)->first();
                $orden = Ordenes::where('id', $row->orden_id)->first();

                $dataInfo[] = [
                    'id' => $row->id,
                    'proveedor_id' => $row->proveedor_id,
                    'proveedor_nombre' => $proveedor->nombre,
                    'empresa_id' => $row->empresa_id,
                    'empresa_nombre' => $empresa->nombre,
                    'no_factura' => $row->no_factura,
                    'fecha_factura' => $row->fecha_factura,
                    'fecha_servicio' => $row->fecha_servicio,
                    'orden_id' => $row->orden_id,
                    'orden_no' => (isset($orden->consecutivo_id)) ? $orden->consecutivo_id : '',
                    'documento' => $row->path_document,
                    'documento_orden' => $row->path_document_oden,
                    'documento_seguro' => $row->path_document_seguro,
                    'status' => $row->status
                ];
            }
        }

        return ['code' => 200, 'data' => $dataInfo];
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

        $catalogo = [];
        $catalogo['empresas'] = $empresas;
        $catalogo['proveedores'] = $proveedores;

        return ['code' => 200, 'data' => $catalogo];
    }

    public function actualizar(Request $request)
    {
        $token = $request->bearerToken();

        $infoUsuario = Usuarios::first();
        if (!$infoUsuario) {
            return ['code' => 405, 'message' => 'Session expirada'];
        }

        $status = $request->status;
        $fechaFactura  = new DateTime($request->fechaFactura);
        $fechaServicio  = new DateTime($request->fechaServicio);

        $fechaPago = Null;

        if (isset($request->fechaPago)) {
            $fechaPago  = new DateTime($request->fechaPago);
            $fechaPago  = $fechaPago->format('Y-m-d');
        }

        $factura =  Facturas::where('id', $request->id)->first();

        $nombreFactura = $factura->path_document;
        $db_fac = $factura->path_document;

        if (isset($request->photo)) {
            $cleanImg = explode(',', $request->photo['img64']);
            $decodeImg = base64_decode($cleanImg[1]);
            $nombreFactura = Str::uuid()->toString() . '.pdf';
            Storage::disk('public')->put($nombreFactura, $decodeImg);
        }

        $nombreOrden = (isset($factura->path_document_oden)) ? $factura->path_document_oden : '';
        if (isset($request->orden)) {
            $cleanImgO = explode(',', $request->orden['img64']);
            $decodeImgO = base64_decode($cleanImgO[1]);
            $nombreOrden = Str::uuid()->toString() . '.pdf';
            Storage::disk('public')->put($nombreOrden, $decodeImgO);
        }

        $nombreSeguro = (isset($factura->path_document_seguro)) ? $factura->path_document_seguro : '';
        if (isset($request->seguridad)) {
            $cleanImgS = explode(',', $request->seguridad['img64']);
            $decodeImgS = base64_decode($cleanImgS[1]);
            $nombreSeguro = Str::uuid()->toString() . '.pdf';
            Storage::disk('public')->put($nombreSeguro, $decodeImgS);
        }

        $orden = $factura->orden_id;
        if (intval($request->ordenId) != $factura->orden_id) {
            // $obj = ['req' => $request->ordenId, 'db' => $factura->orden_id, 'ln' => 147];
            // return $obj;
            $ordenBack = Ordenes::where('id', $factura->orden_id)->first();
            if ($ordenBack) {
                $ordenBack->status = 'pendiente';
                $ordenBack->save();
            }


            $orden = Ordenes::where('id', $request->ordenId)->first();
            $orden->status = 'paid';
            $orden->save();

            $orden = intval($request->ordenId);
        }

        $factura->proveedor_id = $request->proveedorId;
        $factura->empresa_id = $request->empresa_id;
        $factura->no_factura = $request->noFactura;
        $factura->fecha_factura = $fechaFactura->format('Y-m-d');
        $factura->fecha_servicio = $fechaServicio->format('Y-m-d');
        $factura->fecha_pago = $fechaPago;
        $factura->orden_id = $orden;
        $factura->status = $status;

        $factura->path_document_oden = $nombreOrden;
        $factura->path_document_seguro = $nombreSeguro;

        $factura->path_document = $nombreFactura;
        $factura->save();

        $log = new Log();
        $log->user_id = $infoUsuario->id;
        $log->modulo = 'Facturas';
        $log->descripcion  = 'Actualización de factura  datos:' . json_encode($factura, true);
        $log->save();

        return ['code' => 200, 'message' => 'Datos actualizados correctamente', 'nombre_factura' => $nombreFactura, 'pasado' => $db_fac];
    }

    public function ordenesByfilters(Request $request)
    {
        $token = $request->bearerToken();

        $infoUsuario = Usuarios::first();
        if (!$infoUsuario) {
            return ['code' => 405, 'message' => 'Session expirada'];
        }

        $dataOrden = [];

        if (isset($request->facturaId)) {
            $factura = Facturas::where('id', $request->facturaId)->first();
            $arrayCurrent = ['id' => $factura->orden_id];
            $currentOrden = Ordenes::where($arrayCurrent)->first();
            $dataOrden[] = $currentOrden;
        }

        $array = ['empresa_id' => $request->empresaId, 'proveedor_id' => $request->proveedorId, 'status' => 'pendiente'];
        $ordenes = Ordenes::where($array)->get();
        foreach ($ordenes as $ord) {
            $dataOrden[] = $ord;
        }

        return ['code' => 200, 'data' => $dataOrden, 'filtros' => $array];
    }

    public function eliminar(Request $request, $id)
    {
        $token = $request->bearerToken();

        $infoUsuario = Usuarios::first();
        if (!$infoUsuario) {
            return ['code' => 405, 'message' => 'Session expirada'];
        }

        /// revisar si tengo
        $factura = Facturas::where('id', $id)->first();

        $factura->orden_id = null;
        $factura->registro_mensual_id = null;
        $factura->status = 'eliminada';
        $factura->save();

        return ['code' => 200, 'message' => 'Factura elimnada correctamente'];
    }
}
