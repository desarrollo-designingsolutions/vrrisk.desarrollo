<?php

namespace App\Http\Controllers\api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use DateTime;
use Illuminate\Support\Facades\DB;
use App\Models\Empresas;
use App\Models\Usuarios;
use App\Models\Ordenes;
use App\Models\OrdenDetalle;
use App\Models\Proveedores;
use App\Models\tipoOrden;
use App\Models\Facturas;
use App\Models\Presupuesto;

use App\Models\TipoActividad;
use App\Models\ActividadEspecifica;
use App\Models\PresupuestoAnteriores;
use App\Models\Log;


class ResultadosController extends Controller
{
    //
    public function resultados(Request $request)
    {
        $token = $request->bearerToken();

        $infoUsuario = Usuarios::first();
        if (!$infoUsuario) {
            return ['code' => 405, 'message' => 'Session expirada'];
        }

        $data =  [];

        $data['anoActual'] = $request->ano;
        $data['anoAnterior'] = $request->ano - 1;

        $empresa = Empresas::where('id', $request->empresaId)->first();
        $data['comision_empresa'] = $empresa->comision_empresa;

        $FILTROPRESUPUESTO = ['empresa_id' => $request->empresaId, 'ano' => ($data['anoAnterior'])];

        $empresaPresupuesto = PresupuestoAnteriores::where($FILTROPRESUPUESTO)->first();

        // Crear tabla de presupuestos fijpos 2021 , consultarlos por empresa
        $PresupuestoVr2021 = 0;
        if ($empresaPresupuesto) {
            $PresupuestoVr2021 = $empresaPresupuesto->presupuesto;
        }
        $data['presupuesto2021'] = $PresupuestoVr2021;

        //orden meses

        $ordenMeses = [
            'Enero' => 1,
            'Febrero' => 2,
            'Marzo' => 3,
            'Abril' => 4,
            'Mayo' => 5,
            'Junio' => 6,
            'Julio' => 7,
            'Agosto' => 8,
            'Septiembre' => 9,
            'Octubre' => 10,
            'Noviembre' => 11,
            'Diciembre' => 12,
        ];


        // traer los presupuestos
        $filtroPresupuesto = ['empresa_id' => $request->empresaId, 'ano' => $request->ano, 'status' => 'activo'];
        $presupuestos = Presupuesto::where($filtroPresupuesto)->get();

        $presupuestos = $presupuestos->sortBy(function ($presupuesto) use ($ordenMeses) {
            return $ordenMeses[$presupuesto->mes];
        });

        $presupuestoTotal = 0;
        $presupuestoList = [];
        $totalAporte = 0;
        $totalComision = 0;
        $totalRetencion = 0;
        $totalNeto = 0;

        foreach ($presupuestos as $r) {
            $tmpComision = 0;
            $tmpRetencion = 0;
            $tmpNeto = 0;

            $presupuestoTotal += $r->aporte;
            $tmpComision = ($r->aporte * ($r->comision) / 100);
            $tmpRetencion = ($tmpComision * ($r->retencion) / 100);
            $tmpNeto = ($tmpComision - $tmpRetencion);

            $totalAporte += $r->aporte;
            $totalComision += $tmpComision;
            $totalRetencion += $tmpRetencion;
            $totalNeto += $tmpNeto;

            $tmpRow = [];
            $tmpRow['id'] = $r->id;
            $tmpRow['ano'] = $r->ano;
            $tmpRow['aporte'] = ceil(intval($r->aporte));

            $tmpRow['comision'] = ceil($r->comision);
            $tmpRow['comision_total'] = ceil($tmpComision);

            $tmpRow['retencion'] = ceil($r->retencion);
            $tmpRow['retencion_total'] = ceil($tmpRetencion);

            $tmpRow['netoTotal'] = ceil($tmpNeto);
            $tmpRow['mes'] = $r->mes;
            $tmpRow['created_at'] = $r->created_at;

            $presupuestoList[] = $tmpRow;
        }



        $data['totalPresupuesto'] = $presupuestoTotal;
        $data['totalPresupuestoCurrent'] = $totalNeto;

        $data['presupuestos'] = $presupuestoList;


        $ordenesTotales = Ordenes::where('empresa_id', $request->empresaId)->where('status', '!=', 'eliminada')->where('fecha_elaboracion', 'like', '%' . $request->ano . '%')->get();

        $granTotalActividad = 0;
        $data['valor_costo_total'] = 0;
        $tmpOrder = [];
        foreach ($ordenesTotales as $ord) {
            $proveedor = Proveedores::where('id', $ord->proveedor_id)->first();
            $ActividadEspecifica = ActividadEspecifica::where('id', $ord->actividad_especifica_id)->first();
            $actividad = TipoActividad::where('id', $ord->actividad_id)->first();
            $tipoOrden = tipoOrden::where('id', $ord->tipo_orden)->first();

            $detalleOrden = OrdenDetalle::where('orden_id', $ord->id)->get();

            foreach ($detalleOrden as $detalle) {
                $valor_total_tabla = $detalle->horas * $detalle->valor_unitario;

                $tmpOrder[] = [
                    'id' => $ord->id,
                    'consecutivo_id' => $ord->consecutivo_id,
                    'empresa_id' => $ord->empresa_id,
                    'proveedor_id' => $ord->proveedor_id,
                    'proveedor_nombre' => $proveedor->nombre,
                    'fecha_elaboracion' => $ord->fecha_elaboracion,
                    'no_cotizacion' => $ord->no_cotizacion,
                    'actividad_especifica_id' => $ord->actividad_especifica_id,
                    'actividad_especifica_nombre' => $ActividadEspecifica->nombre,
                    'actividad_id' => $ord->actividad_id,
                    'actividad_nombre' => $actividad->nombre,
                    'tipo_orden' => $ord->tipo_orden,
                    'tipo_orden_nombre' => $tipoOrden->nombre,
                    'fecha_cotizacion' => $ord->fecha_cotizacion,
                    'status' => $ord->status,
                    'horas' => $detalle->horas,

                    'valor_unitario' => $detalle->valor_unitario,
                    'valor_total' => $valor_total_tabla,
                    'iva' => round($detalle->iva),
                    'iva_total' => round($valor_total_tabla * $detalle->iva / 100),
                    'valor_total_actividad' => $detalle->valor_total,
                    'descripcion' => $detalle->descripcion,
                    'perfil' => $ord->perfil
                ];

                $granTotalActividad += $detalle->valor_total;
            }

            $data['valor_costo_total'] = $granTotalActividad;
        }

        $totalOrdenes = DB::table('ordenes as o')
            ->join('orden_detalles as od', 'od.orden_id', '=', 'o.id')
            ->where('o.empresa_id', '=', $request->empresaId)
            ->where('o.fecha_elaboracion', 'like', '%' . $request->ano . '%')
            ->sum('od.valor_total');


        // Presupuesto disponible
        //return $empresa->comision_empresa;
        $comisionVr =  round(($totalNeto  * $empresa->comision_empresa) / 100);  //round(($totalComision * $empresa->comision_empresa) /100);
        $data['presupuestoComisionVr'] = $comisionVr;

        $data['presupuestoTotalTmp'] = $comisionVr + $PresupuestoVr2021;

        $data['presupuestoTotalTotalTmp'] = $PresupuestoVr2021 + $comisionVr;

        $comisionVr = $data['presupuestoTotalTmp'] - $data['valor_costo_total'];

        $data['totalesPresupuesto'] = [
            'totalAporte' => ceil($totalAporte),
            'totalComision' => ceil($totalComision),
            'totalRetencion' => ceil($totalRetencion),
            'presupuesto_disponibl' => $data['presupuestoTotalTmp'],
            'comisionVr' => $comisionVr, //$comisionVr ,
            'totalNeto' => ceil($totalNeto),
            'totala_ordenes' => $data['valor_costo_total'],
            'comision_empresa' => $empresa->comision_empresa
        ];

        $data['ordenes'] = $tmpOrder;

        $whereOrden = ['empresa_id' => $request->empresaId, 'status' => 'pendiente'];
        $FacturasPendientes = DB::table('ordenes')->where('fecha_elaboracion', 'like', '%' . $request->ano . '%')->where($whereOrden)->where('status', '!=', 'eliminada')->get();

        $data['facturasPendientes'] = count($FacturasPendientes);

        $presupuestoNegTotal = 0;
        foreach ($ordenesTotales as $r) {

            $totalOrden = OrdenDetalle::where('orden_id', $r->id)->sum('valor_total');

            $presupuestoNegTotal += $totalOrden;
        }

        $data['presupuestoNeg'] = $presupuestoTotal - $presupuestoNegTotal;
        $data['presupuestoNeg'] = ($data['presupuestoNeg'] > 0) ? 0 : $data['presupuestoNeg'];

        $ordenes = Ordenes::where('empresa_id', $request->empresaId)->where('status', '!=', 'eliminada')->where('fecha_elaboracion', 'like', '%' . $request->ano . '%')->get();
        $data['ordenesCompra'] = count($ordenes);

        $actividades = TipoActividad::all();

        $ordenActividades = [];


        foreach ($actividades as $row) {
            $porcentaje = 0;
            $tmpActividades = [];
            $tmpActividades['actividad'] = $row->nombre;
            $tmpActividades['totalActividad'] = 0;

            $ordenesActividad = Ordenes::where('fecha_elaboracion', 'like', '%' . $request->ano . '%')->where('status', '!=', 'eliminada')->where('actividad_id', $row->id)->where('empresa_id', $request->empresaId)->get();

            foreach ($ordenesActividad  as $row) {
                $detalleOrden = OrdenDetalle::where('orden_id', $row->id)->sum('valor_total');
                $tmpActividades['totalActividad'] += $detalleOrden;
            }

            $calculoPorcentaje = 0;
            //if($totalNeto > 0){
            if ($data['valor_costo_total']  > 0) {
                $calculoPorcentaje = $tmpActividades['totalActividad'] * 100 / $data['valor_costo_total'];
            }
            //}
            $tmpActividades['porcentaje'] = round($calculoPorcentaje, 2);
            $ordenActividades[] = $tmpActividades;
        }
        //$totalNeto

        $data['tablaActividades'] = $ordenActividades;

        $data['granTotalActividad'] = $granTotalActividad;

        $data['reinversion_real']  = 0;

        $suma = $totalNeto + $data['presupuesto2021'];
        if (isset($data['presupuestoTotalTmp']) and $data['presupuestoTotalTmp'] > 0) {
            //$data['reinversion_real']  = round(($granTotalActividad / $data['presupuestoTotalTmp'] ) *100) ;

            //$xPorcent = $granTotalActividad * 100;
            $data['reinversion_real']  = round(($granTotalActividad / $suma) * 100);

            //return [ 'neto vr' => $totalNeto , 'costo total actividades' => $granTotalActividad , 'presupuesto 2021' => $data['presupuesto2021']  ];
        }

        $preProyectada = $suma * $data['comision_empresa'];
        $data['ejecucion_proyectada']  = round($preProyectada / 100);


        $data['ejecucion_real']  = 0;
        if (isset($data['presupuestoTotalTmp'])  and isset($data['valor_costo_total']) and $data['valor_costo_total'] > 0) {
            $data['ejecucion_real']  = round(($suma * $data['reinversion_real']));
        }

        $data['totalEjecucion']  = 0;
        if ($data['ejecucion_proyectada'] > 0) {
            //$data['totalEjecucion']  = round(($data['valor_costo_total']/ $data['reinversion_real'] ) * 100 ) ;
            $data['totalEjecucion']  = round(($data['valor_costo_total'] / $data['ejecucion_proyectada'])  * 100);
        }

        return ['code' => 200, 'data' => $data];
    }
}
