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
use App\Models\Facturas;
use App\Models\FormasPagos;
use App\Models\Categorias;
use App\Models\Bancos;
use App\Models\CentroCostos;
use App\Models\ClientesProveedores;
use App\Models\EmpresasFinanciero;

use App\Models\SubCategorias;
use App\Models\SubCategoriasItems;
use App\Models\ControlFinanciero;
use App\Models\PlanteamientosEmpresa;
use Illuminate\Support\Facades\DB;
use App\Models\Log;
use Carbon\Carbon;
use PhpOffice\PhpSpreadsheet\Calculation\MathTrig\Round;

class GraficasApiController extends Controller
{
    public function Mensual(Request $request)
    {
        $token = $request->bearerToken();

        $infoUsuario = Usuarios::first();
        if (!$infoUsuario) {
             return ['code' => 405, 'message' => 'Session expirada'];
        }

        $resp = [];
        $ingresosTitulo = [];
        $ingresosDatos = [];
        $gastosTitulo = [];
        $gastosDatos = [];

        $sqlIngreso = "select  sum(valor) ingreso from control_financiero  ";
        $sqlIngreso .= " where status != 'eliminada' and  subcategoria_id in (select id from subcategorias where  categoria_id = 1) and empresas_financiero_id = ? and mes = ? and ano = ? ";
        $datosIngresos = DB::select($sqlIngreso, [$request->empresa_id, $request->mes, $request->ano]);
        $resp['Ingresos'] = 0;
        $resp['IngresosRM'] = 0;
        if ($datosIngresos) {
            $resp['Ingresos'] = intval($datosIngresos[0]->ingreso);
        }

        $sqlIngresoM = "select * from planeacion_financiera where empresa_id = ? and mes = ? and ano = ? limit 1";
        $datosIngresosM = DB::select($sqlIngresoM, [$request->empresa_id, $request->mes, $request->ano]);
        $resp['IngresosM'] = 0;
        $resp['GastosM'] = 0;
        if ($datosIngresosM) {
            $resp['IngresosM'] = intval($datosIngresosM[0]->general_meta) + intval($datosIngresosM[0]->arl_meta);
            $resp['GastosM'] = intval($datosIngresosM[0]->out_meta);
        }

        $sqlGastos = "select sum(valor) gasto from control_financiero";
        $sqlGastos .= " where status != 'eliminada' and subcategoria_id in (select id from subcategorias where categoria_id = 2) and empresas_financiero_id = ? and mes = ? and ano = ? ";
        $datosGastos = DB::select($sqlGastos, [$request->empresa_id, $request->mes, $request->ano]);
        $resp['Gastos'] = 0;
        $resp['GastosRM'] = 0;
        if ($datosGastos) {
            $resp['Gastos'] = intval($datosGastos[0]->gasto);
        }

        $resp['GananciaPerdida'] = $resp['Ingresos'] - $resp['Gastos'];
        $resp['GananciaPerdidaM'] = $resp['IngresosM'] - $resp['GastosM'];
        $resp['GananciaPerdidaRM'] = 0;

        $rentabilidad = 0;
        $rentabilidadRM = 0;

        if ($resp['Ingresos'] > 0) {
            $rentabilidad =  ($resp['GananciaPerdida'] * 100) / $resp['Ingresos'];
            $rentabilidadRM = $resp['IngresosM'] > 0 ?  ($resp['GananciaPerdidaM'] * 100) / $resp['IngresosM'] : 0;
        }
        $resp['Rentabilidad'] = round($rentabilidad);
        $resp['RentabilidadRM'] = round($rentabilidadRM);
        $resp['IngresosRM'] = $resp['IngresosM'] > 0 ? round(($resp['Ingresos'] * 100 / $resp['IngresosM']) - 100) : 0;
        $resp['GananciaPerdidaRM'] = $resp['GananciaPerdidaM'] > 0 ? round(($resp['GananciaPerdida'] * 100 / $resp['GananciaPerdidaM']) - 100) : 0;
        $resp['GastosRM'] = $resp['GastosM'] > 0 ? round(($resp['Gastos'] * 100 / $resp['GastosM']) - 100) * (-1) : 0;

        $sqlDivIngreso = "select sum(valor) ingreso, sub.nombre as nombre_ingreso from control_financiero ";
        $sqlDivIngreso .= "inner join subcategorias sub on sub.id=control_financiero.subcategoria_id";
        $sqlDivIngreso .= " where status != 'eliminada' and subcategoria_id in (select id from subcategorias where categoria_id = 1) and empresas_financiero_id = ? and mes = ? and ano = ? ";
        $sqlDivIngreso .= "group by sub.nombre";
        $datosDivIngresos = DB::select($sqlDivIngreso, [$request->empresa_id, $request->mes, $request->ano]);

        if ($datosDivIngresos) {
            foreach ($datosDivIngresos as  $value) {
                array_push($ingresosTitulo, $value->nombre_ingreso);
                array_push($ingresosDatos, $value->ingreso);
            }
        }

        $sqlDivGastos = "select sum(valor) gastos, sub.nombre as nombre_ingreso from control_financiero ";
        $sqlDivGastos .= "inner join subcategorias sub on sub.id=control_financiero.subcategoria_id";
        $sqlDivGastos .= " where status != 'eliminada' and subcategoria_id in (select id from subcategorias where categoria_id = 2) and empresas_financiero_id = ? and mes = ? and ano = ? ";
        $sqlDivGastos .= "group by sub.nombre";
        $datosDivGastos = DB::select($sqlDivGastos, [$request->empresa_id, $request->mes, $request->ano]);

        if ($datosDivGastos) {
            foreach ($datosDivGastos as $value) {
                array_push($gastosTitulo, $value->nombre_ingreso);
                array_push($gastosDatos, $value->gastos);
            }
        }

        return ['code' => 200, 'data' => $resp, "ingresos" => [$ingresosTitulo, $ingresosDatos], "gastos" => [$gastosTitulo, $gastosDatos]];
    }

    public function Anual(Request $request)
    {
        $token = $request->bearerToken();

        $infoUsuario = Usuarios::first();
        if (!$infoUsuario) {
             return ['code' => 405, 'message' => 'Session expirada'];
        }

        $resp = [];
        $title = [];
        $data = [];

        $informe = new InformesApiController();

        $fecha_busqueda = $request->ano . "-" . $informe->convierteMesNum($request->mes);

        $sqlFacturacion = "select sum(valor) ingresos from control_financiero  where status != 'eliminada' and  subcategoria_id in (1,2,4 ) and empresas_financiero_id = ? and mes = ? and ano = ? ";
        $datosFacturacion = DB::select($sqlFacturacion, [$request->empresa_id, $request->mes, $request->ano]);
        $resp['Facturacion'] = 0;
        if ($datosFacturacion) {
            $resp['Facturacion'] = intval($datosFacturacion[0]->ingresos);
        }

        $sqlIngreso = "select sum(valor) ingreso from control_financiero";
        $sqlIngreso .= " where status != 'eliminada' and subcategoria_id in (select id from subcategorias where categoria_id = 1) and empresas_financiero_id = ? ";
        $sqlIngreso .= "and fecha_pago like '%" . $fecha_busqueda . "%'";
        $datosIngresos = DB::select($sqlIngreso, [$request->empresa_id]);
        $resp['Ingresos'] = 0;
        if ($datosIngresos) {
            $resp['Ingresos'] = intval($datosIngresos[0]->ingreso);
        }
        array_push($title[0], "Ingresos");
        array_push($data[0], $resp['Ingresos']);

        $sqlGastos = "select sum(valor) gasto from control_financiero";
        $sqlGastos .= " where status != 'eliminada' and subcategoria_id in (select id from subcategorias where categoria_id = 2) and empresas_financiero_id = ? ";
        $sqlGastos .= "and fecha_pago like '%" . $fecha_busqueda . "%'";
        $datosGastos = DB::select($sqlGastos, [$request->empresa_id]);
        $resp['Gastos'] = 0;
        if ($datosGastos) {
            $resp['Gastos'] = intval($datosGastos[0]->gasto);
        }

        array_push($title[0], "Gastos");
        array_push($data[0], $resp['Gastos']);

        $resp['GananciaPerdida'] = $resp['Ingresos'] - $resp['Gastos'];

        array_push($title[0], "Ganancia/Perdida");
        array_push($data[0], $resp['GananciaPerdida']);

        $rentabilidad = 0;

        if ($resp['Ingresos'] > 0) {
            $rentabilidad =  ($resp['GananciaPerdida'] * 100) / $resp['Facturacion'];
        }
        $resp['Rentabilidad'] = round($rentabilidad);


        return ['code' => 200, 'title' => $title, 'data' => $data];
    }
}
