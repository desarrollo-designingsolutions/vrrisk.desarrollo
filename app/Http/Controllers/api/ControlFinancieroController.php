<?php

namespace App\Http\Controllers\api;

use App\Http\Controllers\Controller;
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
use App\Models\FormasPagos;
use App\Models\Categorias;
use App\Models\Bancos;
use App\Models\CentroCostos;
use App\Models\ClientesProveedores;
use App\Models\EmpresasFinanciero;
use Illuminate\Support\Facades\Log as LogLaravel;
use App\Models\SubCategorias;
use App\Models\SubCategoriasItems;
use App\Models\ControlFinanciero;
use App\Models\PlanteamientosEmpresa;
use Illuminate\Support\Facades\DB;
use App\Models\Log;
use DateTime;


class ControlFinancieroController extends Controller
{
    public function Clientes(Request $request)
    {
        $token = $request->bearerToken();

        $infoUsuario = Usuarios::first();
        if (!$infoUsuario) {
             return ['code' => 405, 'message' => 'Session expirada'];
     }

        $cuentas = ClientesProveedores::all();
        return ['code' => 200, 'data' => $cuentas];
    }

    public function ClienteDetalle(Request $request, $id)
    {
        $token = $request->bearerToken();

        $infoUsuario = Usuarios::first();
        if (!$infoUsuario) {
             return ['code' => 405, 'message' => 'Session expirada'];
        }

        $cuentas = ClientesProveedores::where('id', $id)->first();
        return ['code' => 200, 'data' => $cuentas];
    }

    public function eliminarCentroCosto(Request $request, $id)
    {
        $token = $request->bearerToken();

        $infoUsuario = Usuarios::first();
        if (!$infoUsuario) {
             return ['code' => 405, 'message' => 'Session expirada'];
        }

        $centroC = CentroCostos::where('id', $id)->first();
        $centroC->status = 'eliminada';
        $centroC->save();

        return ['code' => 200, 'message' => 'Centro de costos eliminado correctamente'];
    }

    public function ClienteNuevo(Request $request)
    {
        $token = $request->bearerToken();

        $infoUsuario = Usuarios::first();
        if (!$infoUsuario) {
             return ['code' => 405, 'message' => 'Session expirada'];
        }

        if (!$request->nombre) {
            return ['code' => 401, 'messge' => 'Debe ingresar nombre'];
        }

        $cuenta = new ClientesProveedores();
        $cuenta->nombre = $request->nombre;
        $cuenta->telefono = (isset($request->telefono)) ? $request->telefono : '';
        $cuenta->correo = (isset($request->correo)) ? $request->correo : '';
        $cuenta->observaciones = (isset($request->observaciones)) ? $request->observaciones : '';
        $cuenta->saldo_inicial = 0;
        $cuenta->ano = date('Y');
        $cuenta->nit = $request->nit;
        $cuenta->direccion = $request->direccion;
        $cuenta->persona_contacto = $request->persona_contacto;
        $cuenta->save();

        $log = new Log();
        $log->user_id = $infoUsuario->id;
        $log->modulo = 'Clientes';
        $log->descripcion  = 'Alta de cliente  datos:' . json_encode($cuenta, true);
        $log->save();

        return ['code' => 200, 'message' => 'Cuenta creada correctamente'];
    }

    public function ActualizarCliente(Request $request)
    {
        $token = $request->bearerToken();

        $infoUsuario = Usuarios::first();
        if (!$infoUsuario) {
            return ['code' => 405, 'message' => 'Session expirada'];
        }

        if (!$request->nombre) {
            return ['code' => 401, 'message' => 'Debe ingresar nombre'];
        }

        $cuenta = ClientesProveedores::where('id', $request->id)->first();

        $cuenta->nombre = $request->nombre;
        $cuenta->telefono = (isset($request->telefono)) ? $request->telefono : '';
        $cuenta->correo = (isset($request->correo)) ? $request->correo : '';
        $cuenta->observaciones = (isset($request->observaciones)) ? $request->observaciones : '';
        $cuenta->saldo_inicial = 0;
        $cuenta->ano = date('Y');
        $cuenta->nit = $request->nit;
        $cuenta->direccion = $request->direccion;
        $cuenta->persona_contacto = $request->persona_contacto;
        $cuenta->save();

        $log = new Log();
        $log->user_id = $infoUsuario->id;
        $log->modulo = 'Clientes';
        $log->descripcion  = 'Actualización de cliente  datos:' . json_encode($cuenta, true);
        $log->save();

        return ['code' => 200, 'message' => 'Cuenta actualizada correctamente'];
    }

    public function categoria(Request $request)
    {
        $token = $request->bearerToken();

        $infoUsuario = Usuarios::first();
        if (!$infoUsuario) {
            return ['code' => 405, 'message' => 'Session expirada'];
        }
        $categoria = Categorias::whereIn('id', [1, 2])->get();
        return ['code' => 200, 'data' => $categoria];
    }

    public function subcategoria(Request $request)
    {
        $token = $request->bearerToken();

        $infoUsuario = Usuarios::first();
        if (!$infoUsuario) {
            return ['code' => 405, 'message' => 'Session expirada'];
        }

        $subcategoria = SubCategorias::all();
        return ['code' => 200, 'data' => $subcategoria];
    }

    public function SubcategoriaCategoria(Request $request, $categoriaId)
    {
        $token = $request->bearerToken();

        $infoUsuario = Usuarios::first();
        if (!$infoUsuario) {
            return ['code' => 405, 'message' => 'Session expirada'];
        }

        $subcategoria = SubCategorias::where('categoria_id', $categoriaId)->get();
        return ['code' => 200, 'data' => $subcategoria];
    }

    public function AllItems(Request $request)
    {
        $token = $request->bearerToken();

        $infoUsuario = Usuarios::first();
        if (!$infoUsuario) {
            return ['code' => 405, 'message' => 'Session expirada'];
        }

        $items = SubCategoriasItems::all();
        $cuentas = [];
        if ($items) {
            //return $items;
            foreach ($items as $row) {
                $tmpItem = [];

                $subcategoria = SubCategorias::where('id', $row->subcategoria_id)->first();
                if (!isset($subcategoria->categoria_id)) {
                    return $row;
                }
                $categoria = Categorias::where('id', $subcategoria->categoria_id)->first();

                $tmpItem['id'] = $row->id;
                $tmpItem['categoria_id'] = $categoria->id;
                $tmpItem['categoria_nombre'] = $categoria->nombre;
                $tmpItem['subcategoria_id'] = $subcategoria->id;
                $tmpItem['subcategoria_nombre'] = $subcategoria->nombre;
                $tmpItem['subcategoria_item_id'] = $row->id;
                $tmpItem['subcategoria_item_nombre'] = $row->nombre;
                $cuentas[] = $tmpItem;
            }
        }

        return ['code' => 200, 'data' => $cuentas];
    }

    public function DetalleItem(Request $request, $id)
    {
        $token = $request->bearerToken();

        $infoUsuario = Usuarios::first();
        if (!$infoUsuario) {
            return ['code' => 405, 'message' => 'Session expirada'];
        }

        $item = SubCategoriasItems::where('id', $id)->first();

        $tmpItem = [];

        $subcategoria = SubCategorias::where('id', $item->subcategoria_id)->first();
        if (!isset($subcategoria->categoria_id)) {
            return $item;
        }
        $categoria = Categorias::where('id', $subcategoria->categoria_id)->first();
        $subcategorias = SubCategorias::where('categoria_id', $subcategoria->categoria_id)->get();
        $tmpItem['id'] = $item->id;
        $tmpItem['categoria_id'] = $categoria->id;
        $tmpItem['categoria_nombre'] = $categoria->nombre;
        $tmpItem['subcategoria_id'] = $subcategoria->id;
        $tmpItem['subcategoria_nombre'] = $subcategoria->nombre;
        $tmpItem['subcategoria_item_id'] = $item->id;
        $tmpItem['subcategoria_item_nombre'] = $item->nombre;
        $tmpItem['subcategorias'] = $subcategorias;

        return ['code' => 200, 'data' => $tmpItem];
    }

    public function items(Request $request, $id)
    {
        $token = $request->bearerToken();

        $infoUsuario = Usuarios::first();
        if (!$infoUsuario) {
            return ['code' => 405, 'message' => 'Session expirada'];
        }

        if (!$id) {
            return ['code' => 401, 'message' => "Debes ingresar la subcategoría"];
        }
        $items = SubCategoriasItems::where('subcategoria_id', $id)->get();
        return ['code' => 200, 'data' => $items];
    }

    public function addItem(Request $request)
    {
        $token = $request->bearerToken();

        $infoUsuario = Usuarios::first();
        if (!$infoUsuario) {
            return ['code' => 405, 'message' => 'Session expirada'];
        }

        $item = new SubCategoriasItems;
        $item->subcategoria_id = $request->subcategoria_id;
        $item->nombre = $request->nombre;
        $item->save();

        $log = new Log();
        $log->user_id = $infoUsuario->id;
        $log->modulo = 'Subcategoria';
        $log->descripcion  = 'Nueva de subcategoría  datos:' . json_encode($item, true);
        $log->save();

        return ['code' => 200, 'message' => 'Cuenta agregada correctamente'];
    }

    public function updateItem(Request $request)
    {
        $token = $request->bearerToken();

        $infoUsuario = Usuarios::first();
        if (!$infoUsuario) {
            return ['code' => 405, 'message' => 'Session expirada'];
        }

        $item = SubCategoriasItems::where('id', $request->id)->first();
        $item->subcategoria_id = $request->subcategoria_id;
        $item->nombre = $request->nombre;
        $item->save();

        $log = new Log();
        $log->user_id = $infoUsuario->id;
        $log->modulo = 'Subcategoria';
        $log->descripcion  = 'Actualización de subcategoría  datos:' . json_encode($item, true);
        $log->save();

        return ['code' => 200, 'message' => 'Cuenta actualizada correctamente'];
    }

    public function NuevoRegistroMensual(Request $request)
    {
        $token = $request->bearerToken();

        $infoUsuario = Usuarios::first();
        if (!$infoUsuario) {
            return ['code' => 405, 'message' => 'Session expirada'];
        }

        if (isset($request->fecha_pago)) {
            $fecahPago  = new DateTime($request->fecha_pago);
        }

        if (isset($request->fecha_registro)) {
            $fecha_registro  = new DateTime($request->fecha_registro);
        }
        //Revisar si ya tiene planteamiento la empresa
        // $planteamiento = PlanteamientosEmpresa::where('empresa_id', $request->empresas_financiero_id)->first();

        // if (!$planteamiento) {
        //     return ['code' => 400, 'message' => 'No se pudo registrar el movimiento ya que no cuenta con planteamiento de metas esta empresa', 'data' => $planteamiento];
        // }


        $pago = new ControlFinanciero();
        $pago->subcategoria_id = $request->subcategoria_id;
        $pago->subcategoria_item_id = $request->subcategoria_item_id;
        //$pago->planb_cuenta_id = $request->planb_cuenta_id;
        $pago->articulo = $request->articulo;
        $pago->formas_pago_id = $request->formas_pago_id;
        $pago->banco_id = $request->banco_id;
        $pago->centro_costo_id = $request->centro_costo_id;
        $pago->cliente_proveedor_id = $request->cliente_proveedor_id;
        $pago->valor = $request->valor;
        $pago->valor_total = $request->valor_total;
        $pago->reteiva = $request->reteiva;
        $pago->iva = $request->iva;
        $pago->fecha_pago = (isset($fecahPago)) ? $fecahPago->format('Y-m-d') : null;
        $pago->fecha_registro = (isset($fecha_registro)) ? $fecha_registro->format('Y-m-d') : null;
        $pago->mes = $request->mes;
        $pago->ano = $request->ano;
        $pago->empresas_financiero_id = $request->empresas_financiero_id;
        $pago->retencion_ica = $request->retencion_ica;
        $pago->retencion_fuente = $request->retencion_fuente;

        //$pago->acumulado = $request->acumulado;
        $pago->save();

        //mandar ejecutar la actualizacion de datos de planteamiento de metas
        $acumulados = $this->triggerCalculoPlaneacion($pago->ano, $request->empresas_financiero_id);
        $log = new Log();
        $log->user_id = $infoUsuario->id;
        $log->modulo = 'Control financiero';
        $log->descripcion  = 'Nueva movimiento  datos:' . json_encode($pago, true);
        $log->save();
        //return $acumulados;
        return ['code' => 200, 'message' => 'Movimiento agregado correctamente '];
    }

    public function triggerCalculoPlaneacion($year, $empresaId)
    {

        //Mes en curso
        $mesCurrent = intval(date('n'));
        $data = [];
        for ($x = 1; $x <= $mesCurrent; $x++) {


            if ($x  != 1) {

                $monthCalculate = $x - 1;
                $monthNo = $this->numberToMeses($monthCalculate);
                $monthNo = $this->convierteMesNum($monthNo);
                $month = $this->numberToMeses($monthCalculate);

                $ordenes = Ordenes::where('fecha_elaboracion', 'like', '%' . $year . '-' . $monthNo . '%')
                    ->where('empresa_financiera_id', $empresaId)
                    ->where('status', '!=', 'eliminada')
                    ->get();

                $totalOrdenes = 0;
                if ($ordenes) {

                    foreach ($ordenes as $row) {

                        $totalOrden = OrdenDetalle::where('orden_id', $row->id)->sum('valor_total');

                        $totalOrdenes += $totalOrden;
                    }
                }


                $whereObj = ['ano' => $year, 'mes' => $month, 'empresas_financiero_id' => $empresaId];
                $movimientos = ControlFinanciero::where($whereObj)->join('centro_costos as cc', 'cc.id', '=', 'control_financiero.centro_costo_id')->where('cc.status', '=', 'activo')->get();

                //Sacamos suma de costos e ingresos
                $ingresos = 0;
                $costos = 0;
                foreach ($movimientos as $row) {
                    $subcategorias_clasificacion = SubCategorias::where('id', $row->subcategoria_id)->first();
                    if ($subcategorias_clasificacion->categoria_id == 1) {
                        $ingresos += $row->valor;
                    }

                    if ($subcategorias_clasificacion->categoria_id == 2) {
                        $costos += $row->valor;
                    }
                }

                $costos += $totalOrdenes;

                //Consultamos base de planeacion mes anterior
                $filtroPlanteamiento = ['empresa_id' => $empresaId, 'ano' => $year, 'mes' => $month];
                $config = PlanteamientosEmpresa::where($filtroPlanteamiento)->first();

                LogLaravel::info('DEBUG calculos', [
                    'ingresos' => $ingresos,
                    'config' => $config,
                    'costos' => $costos,
                    'year' => $year,
                    'month' => $month,
                    'empresaId' => $empresaId,
                ]);


                //Con este dato se actualiza el mes current del for datos del mes pasado
                $nuevoSaldoInicial  = 0;
                $nuevoSaldoInicial = ($ingresos + $config->saldo_inicial) - $costos;
                //return ['ingreso' => $ingresos, 'costo' => $costos, 'saldo'=> $nuevoSaldoInicial];
                //Mes en curso del for

                $monthCurrent = $this->numberToMeses($x);

                //Consultamos base de planeacion mes anterior
                $filtroPlanteamientoCurrent = ['empresa_id' => $empresaId, 'ano' => $year, 'mes' => $monthCurrent];
                $configCurrent = PlanteamientosEmpresa::where($filtroPlanteamientoCurrent)->first();
                if ($configCurrent) {
                    //print_r($configCurrent);exit;
                    $configCurrent->saldo_inicial = $nuevoSaldoInicial;
                    $configCurrent->save();
                } else {
                    //return $nuevoSaldoInicial;
                    $planeacion  = new PlanteamientosEmpresa();
                    $planeacion->empresa_id  = $config->empresa_id;
                    $planeacion->mes  = $monthCurrent;
                    $planeacion->ano  = $config->ano;
                    $planeacion->ingreso_meta  = $config->ingreso_meta;
                    $planeacion->costo_gasto_meta  = $config->costo_gasto_meta;
                    $planeacion->saldo_inicial  = $nuevoSaldoInicial;
                    $planeacion->save();
                }

                //Si existe configuración inserta
                //return $nuevoSaldoInicial;
            }
        }

        //Si es enero no calcula diciembre de año pasado; Dentro de un ciclo si llega a enro ahi para de calcular

        return ['ln 372' => $data];
    }

    public function numberToMeses($number)
    {
        switch ($number) {
            case 1:
                return "Enero";
                break;
            case 2:
                return "Febrero";
                break;
            case 3:
                return "Marzo";
                break;
            case 4:
                return "Abril";
                break;
            case 5:
                return "Mayo";
                break;
            case 6:
                return "Junio";
                break;
            case 7:
                return "Julio";
                break;
            case 8:
                return "Agosto";
                break;
            case 9:
                return "Septiembre";
                break;
            case 10:
                return "Octubre";
                break;
            case 11:
                return "Noviembre";
                break;
            case 12:
                return "Diciembre";
                break;
        }
    }

    public function ListaMovimientos(Request $request)
    {
        $token = $request->bearerToken();

        $infoUsuario = Usuarios::first();
        if (!$infoUsuario) {
            return ['code' => 405, 'message' => 'Session expirada'];
        }

        $movimientos = [];
        $consulta = ControlFinanciero::where('control_financiero.status', '!=', 'eliminada')->join('centro_costos as cc', 'cc.id', '=', 'control_financiero.centro_costo_id')->where('cc.status', '=', 'activo')->select("control_financiero.*", DB::raw("DATE_FORMAT(fecha_pago, '%d/%m/%Y') as fecha_pago"), DB::raw("DATE_FORMAT(fecha_registro, '%d/%m/%Y') as fecha_registro"))->get();
        foreach ($consulta as $row) {

            $tmp = [];
            $subcategorias_clasificacion = SubCategorias::where('id', $row->subcategoria_id)->first();
            $plan_cuentas =  SubCategoriasItems::where('id', $row->subcategoria_item_id)->first();
            $formaPago = FormasPagos::where('id', $row->formas_pago_id)->first();
            $banco = Bancos::where('id', $row->banco_id)->first();
            $centroCosto = CentroCostos::where('id', $row->centro_costo_id)->first();
            $cliente = Proveedores::where('id', $row->cliente_proveedor_id)->first();

            $tmp['id'] = $row->id;
            $tmp['clasificacion'] = $subcategorias_clasificacion->nombre;
            $tmp['plan_cuentas'] = $plan_cuentas->nombre;
            $tmp['forma_pago'] = $formaPago->nombre;
            $tmp['banco'] = $banco->nombre;
            $tmp['cc'] = $centroCosto->nombre;
            $tmp['cli_pro'] = $cliente->nombre;
            $tmp['fecha_pago'] = $row->fecha_pago;
            $tmp['valor'] = $row->valor;
            $tmp['valor_total'] = $row->valor_total;
            $tmp['iva'] = $row->iva;
            $tmp['fecha_registro'] = $row->fecha_registro;
            $tmp['articulo'] = $row->articulo;

            $movimientos[] = $tmp;
        }
        return ['code' => 200, 'data' => $movimientos];
    }

    public function DetalleMovimiento(Request $request, $movimientoId)
    {
        $token = $request->bearerToken();

        $infoUsuario = Usuarios::first();
        if (!$infoUsuario) {
            return ['code' => 405, 'message' => 'Session expirada'];
        }

        $movimiento = ControlFinanciero::where('control_financiero.id', $movimientoId)->join('centro_costos as cc', 'cc.id', '=', 'control_financiero.centro_costo_id')->where('cc.status', '=', 'activo')->select("control_financiero.*", DB::raw("DATE_FORMAT(fecha_pago, '%d/%m/%Y') as fecha_pago"), DB::raw("DATE_FORMAT(fecha_registro, '%d/%m/%Y') as fecha_registro"))->first();
        $items = SubCategoriasItems::where('subcategoria_id', $movimiento->subcategoria_id)->get();

        $CentroCostos = CentroCostos::where('empresa_id', $movimiento->empresas_financiero_id)->get();

        return ['code' => 200, 'data' => $movimiento, 'planCuentas' => $items, 'CentroCostos' => $CentroCostos];
    }

    public function ActualizarMovimiento(Request $request)
    {
        $token = $request->bearerToken();

        $infoUsuario = Usuarios::first();
        if (!$infoUsuario) {
            return ['code' => 405, 'message' => 'Session expirada'];
        }

        $pago = ControlFinanciero::where('id', $request->id)->first();
        if (!$pago) {
            return ['code' => 401, 'message' => 'No se encontró movimiento'];
        }

        if (isset($request->fecha_pago)) {
            $fecahPago  = new DateTime($request->fecha_pago);
        }

        if (isset($request->fecha_registro)) {
            $fecha_registro  = new DateTime($request->fecha_registro);
        }

        $pago->subcategoria_id = $request->subcategoria_id;
        $pago->subcategoria_item_id = $request->subcategoria_item_id;
        $pago->planb_cuenta_id = (isset($request->planb_cuenta_id)) ? $request->planb_cuenta_id : 0;
        $pago->articulo = $request->articulo;
        $pago->formas_pago_id = $request->formas_pago_id;
        $pago->banco_id = $request->banco_id;
        $pago->centro_costo_id = $request->centro_costo_id;
        $pago->cliente_proveedor_id = $request->cliente_proveedor_id;
        $pago->valor = $request->valor;
        $pago->valor_total = $request->valor_total;
        $pago->reteiva = $request->reteiva;
        $pago->iva = $request->iva;
        $pago->fecha_pago = (isset($fecahPago)) ? $fecahPago->format('Y-m-d') : null;
        $pago->fecha_registro = (isset($fecha_registro)) ? $fecha_registro->format('Y-m-d') : null;
        $pago->mes = $request->mes;
        $pago->ano = $request->ano;
        $pago->empresas_financiero_id = $request->empresas_financiero_id;
        $pago->retencion_ica = $request->retencion_ica;
        $pago->retencion_fuente = $request->retencion_fuente;

        //$pago->acumulado = $request->acumulado;
        $pago->save();

        $acumulados = $this->triggerCalculoPlaneacion($pago->ano, $request->empresas_financiero_id);

        $log = new Log();
        $log->user_id = $infoUsuario->id;
        $log->modulo = 'Control financiero';
        $log->descripcion  = 'Actualización movimiento  datos:' . json_encode($pago, true);
        $log->save();
        return ['code' => 200, 'message' => 'Movimiento actualizado correctamente '];
    }

    public function catalogos(Request $request)
    {
        $token = $request->bearerToken();

        $infoUsuario = Usuarios::first();
        if (!$infoUsuario) {
            return ['code' => 405, 'message' => 'Session expirada'];
        }

        $cat = [];
        $subcategoria = SubCategorias::all();
        $cat['clasificacion'] = $subcategoria;

        $cat['formasPago'] = FormasPagos::all();
        $cat['bancos'] = Bancos::all();
        $cat['CentroCostos'] = CentroCostos::all();
        $clientes = Proveedores::orderBy('nombre', 'ASC')->get();
        $cat['empresas'] = EmpresasFinanciero::all();

        foreach ($clientes as $key => $value) {

            $cat['Clientes'][$key]['label'] = $value['nombre'];
            $cat['Clientes'][$key]['value'] = '' . $value['id'] . '';
        }

        return ['code' => 200, 'data' => $cat];
    }

    public function MovimientosFiltro(Request $request)
    {
        $token = $request->bearerToken();

        $infoUsuario = Usuarios::first();
        if (!$infoUsuario) {
            return ['code' => 405, 'message' => 'Session expirada'];
        }

        $movimientos = [];
        $filtro = ['ano' => $request->ano, 'empresas_financiero_id' => $request->empresa_id, 'mes' => $request->mes, 'control_financiero.status' => 'activo'];
        $consulta = ControlFinanciero::where($filtro)->join('centro_costos as cc', 'cc.id', '=', 'control_financiero.centro_costo_id')->where('cc.status', '=', 'activo')->select("control_financiero.*", DB::raw("DATE_FORMAT(fecha_pago, '%d/%m/%Y') as fecha_pago"), DB::raw("DATE_FORMAT(fecha_registro, '%d/%m/%Y') as fecha_registro"))->get();

        // if(count($consulta) == 0){
        //     return ['code'=> 400, 'message'=> 'No hay datos disponibles para este mes' ];
        // }

        // Ordenes
        $ordenes = Ordenes::where('fecha_elaboracion', 'like', '%' . $request->ano . '-' . $this->convierteMesNum($request->mes) . '%')
            ->where('empresa_financiera_id', $request->empresa_id,)
            ->where('status', '!=', 'eliminada')
            ->select("ordenes.*", DB::raw("DATE_FORMAT(fecha_elaboracion, '%d/%m/%Y') as fecha_elaboracion"), DB::raw("DATE_FORMAT(fecha_cotizacion, '%d/%m/%Y') as fecha_cotizacion"))->get();

        $listaOrdenes = [];
        $totalOrdenes = 0;
        $totalOrdenesAsignada = 0;
        if ($ordenes) {

            foreach ($ordenes as $row) {
                $empresa = Empresas::where('id', $row->empresa_id)->first();
                $proveedor = Proveedores::where('id', $row->proveedor_id)->first();
                $tipoOrden = tipoOrden::where('id', $row->tipo_orden)->first();

                $totalOrden = OrdenDetalle::where('orden_id', $row->id)->sum('valor_total');

                $factura = Facturas::where('orden_id', $row->id)->select("facturas.*", DB::raw("DATE_FORMAT(fecha_pago, '%d/%m/%Y') as fecha_pago"))->first();

                $centroCosto = CentroCostos::where('id', $row->centro_costos_id)->first();

                if ($request->empresa_id == $row->empresa_financiera_id) {
                    $totalOrdenesAsignada += $totalOrden;
                }
                $totalOrdenes += $totalOrden;

                $listaOrdenes[] = [
                    'id' => $row->id,
                    'consecutivo_id' => $row->consecutivo_id,
                    'empresa_id' => $row->empresa_id,
                    'empresa_nombre' => $empresa?->nombre,
                    'proveedor_id' => $row->proveedor_id,
                    'proveedor_nombre' => $proveedor->nombre,
                    'fecha_elaboracion' => $row->fecha_elaboracion,
                    'no_cotizacion' => $row->no_cotizacion,
                    'tipo_orden' => $row->tipo_orden,
                    'tipo_orden_name' => $tipoOrden->nombre,
                    'fecha_cotizacion' => $row->fecha_cotizacion,
                    'valor' => $totalOrden,
                    'fecha_pago_factura' => (isset($factura->fecha_pago)) ? $factura->fecha_pago : '',
                    'no_factura' => (isset($factura->no_factura)) ? $factura->no_factura : '',
                    'id_factura' => (isset($factura->id)) ? $factura->id : '',
                    'status' => $row->status,
                    'centro_costos' => $centroCosto
                ];
            }
        }

        // ingresos id 1
        // costos id 2
        $costos = 0;
        $ingresos = 0;

        if (count($consulta) > 0) {
            foreach ($consulta as $row) {
                $tmp = [];
                $subcategorias_clasificacion = SubCategorias::where('id', $row->subcategoria_id)->first();
                $plan_cuentas =  SubCategoriasItems::where('id', $row->subcategoria_item_id)->first();
                $formaPago = FormasPagos::where('id', $row->formas_pago_id)->first();
                $banco = Bancos::where('id', $row->banco_id)->first();
                $centroCosto = CentroCostos::where('id', $row->centro_costo_id)->first();
                $cliente = Proveedores::where('id', $row->cliente_proveedor_id)->first();
                //return $subcategorias_clasificacion;
                if ($subcategorias_clasificacion->categoria_id == 1) {
                    $ingresos += $row->valor;
                }

                if ($subcategorias_clasificacion->categoria_id == 2) {
                    $costos += $row->valor;
                }

                //Checa si hay factura
                $factura = Facturas::where('registro_mensual_id', $row->id)->first();

                if ($factura) {
                    $tmp['factura'] = $factura;
                }

                $tmp['id'] = $row->id;
                $tmp['clasificacion'] = $subcategorias_clasificacion->nombre;
                $tmp['plan_cuentas'] = $plan_cuentas->nombre;
                $tmp['forma_pago'] = $formaPago->nombre;
                $tmp['banco'] = $banco->nombre;
                $tmp['cc'] = $centroCosto->nombre;
                $tmp['cli_pro'] = $cliente->nombre;
                $tmp['fecha_pago'] = $row->fecha_pago;
                $tmp['valor'] = $row->valor;
                $tmp['valor_total'] = $row->valor_total;
                $tmp['fecha_registro'] = $row->fecha_registro;
                $tmp['articulo'] = $row->articulo;
                $tmp['category_id'] = $subcategorias_clasificacion->categoria_id;
                $movimientos[] = $tmp;
            }
        }

        //return $totalOrdenes;
        $costos += $totalOrdenesAsignada;

        // $subcategoriasIngreso = SubCategorias::where('categoria_id',1)->get();
        // $subcategoriasEgresos = SubCategorias::where('categoria_id',2)->get();

        // $filtroIngreso = ['ano' => $request->ano, 'mes'=> $request->mes];
        // $filtroGasto = ['ano' => $request->ano, 'mes'=> $request->mes];
        //$consulta = ControlFinanciero::where($filtro)->get();

        $filtroPlanteamiento = ['empresa_id' => $request->empresa_id, 'ano' => $request->ano, 'mes' => $request->mes];
        $config = PlanteamientosEmpresa::where($filtroPlanteamiento)->first();

        // Planteamiento de metas
        $acumulado = 0;
        if (isset($config->saldo_inicial)) {
            $acumulado = ($ingresos + $config->saldo_inicial);
        }

        $objetivoResultado = 0;
        if (isset($config['ingreso_meta']) and isset($config['costo_gasto_meta'])) {
            $objetivoResultado =  $config['ingreso_meta'] - $config['costo_gasto_meta'];
        }


        $ingresoMetaDiff  = 0;
        if (isset($config['ingreso_meta']) and  $config['ingreso_meta'] > 0) {
            $ingresoMetaDiff  = round((($ingresos * 100) / $config['ingreso_meta'])) - 100; //ingreso retenido % de diferencia
        }
        $costoGastoDiff = 0;
        if (isset($config['costo_gasto_meta']) and  $config['costo_gasto_meta'] > 0) {
            $costoGastoDiff = round((($config['costo_gasto_meta'] - $costos) * 100) / $config['costo_gasto_meta']); // Costos / Gastos Realizados % de diferencia
        }

        $realizado_planeacion = $ingresos  - $costos;
        $resultadoDiff = 0;
        if ($objetivoResultado > 0) {
            $resultadoDiff = round((($objetivoResultado - $realizado_planeacion) / $objetivoResultado) * 100);
        }

        //round(  ( ( $objetivoResultado - $realizado_planeacion  )  / $objetivoResultado ) * 100 ); // Realizado  % de diferencia

        // Analisis
        $anualIngresoMeta = DB::table('planteamientos_empresa')
            ->where('empresa_id', '=', $request->empresa_id)
            ->where('ano', '=', $request->ano)
            ->sum('ingreso_meta');

        $anualCostoMeta = DB::table('planteamientos_empresa')
            ->where('empresa_id', '=', $request->empresa_id)
            ->where('ano', '=', $request->ano)
            ->sum('costo_gasto_meta');

        $ingresosAnual = DB::table('control_financiero as cf')
            ->join('subcategorias as s', 's.id', '=', 'cf.subcategoria_id')
            ->where('cf.ano', '=', $request->ano)
            ->where('cf.empresas_financiero_id', '=', $request->empresa_id)
            ->where('s.categoria_id', '=', 1)
            ->sum('cf.valor');

        $costoAnual = DB::table('control_financiero as cf')
            ->join('subcategorias as s', 's.id', '=', 'cf.subcategoria_id')
            ->where('cf.ano', '=', $request->ano)
            ->where('cf.empresas_financiero_id', '=', $request->empresa_id)
            ->where('s.categoria_id', '=', 2)
            ->sum('cf.valor');

        // rentabilidad Meta de
        $rentabilidadMeta = 0;
        if ($anualIngresoMeta > 0 and $anualCostoMeta > 0 and $anualIngresoMeta > 0) {
            $rentabilidadMeta = round((($anualIngresoMeta - $anualCostoMeta)  / $anualIngresoMeta) * 100);
        }

        // rentabilidad Datos
        $rentabilidadMovimientos = 0;
        if ($ingresosAnual > 0 and $costoAnual > 0 and $ingresosAnual > 0) {
            $rentabilidadMovimientos = round((($ingresosAnual - $costoAnual)  / $ingresosAnual) * 100);
        }

        $gananciaPerdida = $ingresosAnual - $costoAnual;
        $gananciaPerdidaMeta = $anualIngresoMeta - $anualCostoMeta;

        // Porcentaje realizado
        $ingresosErrorMax = 0;
        if ($ingresosAnual > 0 and $anualIngresoMeta > 0) {
            $ingresosErrorMax = round(($ingresosAnual / $anualIngresoMeta) * 100);
        }

        $costosErrorMax = 0;
        if ($costoAnual > 0 and $anualCostoMeta > 0) {
            $costosErrorMax = round(($costoAnual / $anualCostoMeta) * 100);
        }

        $gananciaPerdidaErrorMax = 0;
        if ($gananciaPerdidaMeta > 0 and $gananciaPerdida  > 0) {
            $gananciaPerdidaErrorMax =  round(($gananciaPerdida / $gananciaPerdidaMeta) * 100);
        }


        //Error OBtenido
        $ingresoErrorObtenido =  round($ingresosErrorMax - 100);
        $costoErrorObtenido =  round($costosErrorMax - 100);
        $gananciaErrorObtenido =  round($gananciaPerdidaErrorMax - 100);

        $tmpAcumulado = 0;
        if (isset($config->saldo_inicial)) {
            $tmpAcumulado = ($ingresos + $config->saldo_inicial) - $costos;
        }

        $planeacion = [
            'ingreso' => $ingresos,
            'costos' => $costos,
            'acumulado' => $tmpAcumulado,
            'resultado' => $ingresos - $costos,
            'ingresoMetaDiff' => $ingresoMetaDiff,
            'ingresoMeta' => (isset($config['ingreso_meta'])) ? $config['ingreso_meta'] : 0,
            'saldo_inicial' => (isset($config['saldo_inicial'])) ? $config['saldo_inicial'] : 0,
            'costo_gasto_meta' => (isset($config['costo_gasto_meta'])) ? $config['costo_gasto_meta'] : 0,
            'costoGastoDiff' => $costoGastoDiff,
            'movimientos' => $movimientos,
            'objetivoResultado' => $objetivoResultado,
            'resultadoDiff' => $resultadoDiff,
            'realizado_planeacion' => $realizado_planeacion,

            'ingresoMetaAnual' => $anualIngresoMeta,
            'anualCostoMeta' => $anualCostoMeta,
            'ingresosAnual' => $ingresosAnual,
            'costoAnual' => $costoAnual,

            'gananciaPerdidaMeta' => $gananciaPerdidaMeta,
            'gananciaPerdida' => $gananciaPerdida,

            'rentabilidadMeta' => $rentabilidadMeta,
            'rentabilidadMovimientos' => $rentabilidadMovimientos,

            'ingresosErrorMax' => $ingresosErrorMax,
            'costosErrorMax' => $costosErrorMax,
            'gananciaPerdidaErrorMax' => $gananciaPerdidaErrorMax,

            'ingresoErrorObtenido' => $ingresoErrorObtenido,
            'costoErrorObtenido' => $costoErrorObtenido,
            'gananciaErrorObtenido' => $gananciaErrorObtenido,

            'ordenes' => $listaOrdenes,
            'totalOrden' => $totalOrdenes
        ];


        return ['code' => 200, 'data' => $planeacion];
    }

    public function convierteMesNum($mes)
    {
        switch ($mes) {
            case 'Enero':
                return "01";
                break;
            case 'Febrero':
                return "02";
                break;
            case 'Marzo':
                return "03";
                break;
            case 'Abril':
                return "04";
                break;
            case 'Mayo':
                return "05";
                break;
            case 'Junio':
                return "06";
                break;
            case 'Julio':
                return "07";
                break;
            case 'Agosto':
                return "08";
                break;
            case 'Septiembre':
                return "09";
                break;
            case 'Octubre':
                return "10";
                break;
            case 'Noviembre':
                return "11";
                break;
            case 'Diciembre':
                return "12";
                break;
        }
    }

    public function listaEmpresas(Request $request)
    {
        $token = $request->bearerToken();

        $infoUsuario = Usuarios::first();
        if (!$infoUsuario) {
            return ['code' => 405, 'message' => 'Session expirada'];
        }

        $empresas = EmpresasFinanciero::all();
        return ['code' => 200, 'data' => $empresas];
    }

    public function agregarEmpresa(Request $request)
    {
        $token = $request->bearerToken();
        $infoUsuario = Usuarios::first();
        if (!$infoUsuario) {
            return ['code' => 405, 'message' => 'Session expirada'];
        }

        if (isset($request->photo)) {
            $cleanImg = explode(',', $request->photo['img64']);
            $decodeImg = base64_decode($cleanImg[1]);
            $myme = explode('/', $request->photo['type']);
            $nombreLogo = Str::uuid()->toString() . '.' . $myme[1];
            Storage::disk('public')->put($nombreLogo, $decodeImg);
        }

        $empresa = new EmpresasFinanciero();
        $empresa->nombre = $request->nombre;
        $empresa->nit = $request->nit;
        $empresa->direccion = $request->direccion;
        $empresa->correo = $request->correo;
        $empresa->telefono = $request->telefono;
        if (isset($request->photo)) {
            $empresa->logo =  $nombreLogo;
            $empresa->nombreLogo =  $request->nombreLogo;
        }
        $empresa->save();

        $log = new Log();
        $log->user_id = $infoUsuario->id;
        $log->modulo = 'Control financiero';
        $log->descripcion  = 'Nueva empresa  datos:' . json_encode($empresa, true);
        $log->save();
        return ['code' => 200, 'message' => 'Empresa agregada correctamente'];
    }

    public function detalleEmpresa(Request $request, $id)
    {
        $token = $request->bearerToken();

        $infoUsuario = Usuarios::first();
        if (!$infoUsuario) {
            return ['code' => 405, 'message' => 'Session expirada'];
        }

        $empresa = EmpresasFinanciero::where('id', $id)->first();
        return ['code' => 200, 'data' => $empresa];
    }

    public function actualizarEmpresa(Request $request)
    {
        $token = $request->bearerToken();
        $infoUsuario = Usuarios::first();
        if (!$infoUsuario) {
            return ['code' => 405, 'message' => 'Session expirada'];
        }
        if (isset($request->photo)) {
            $cleanImg = explode(',', $request->photo['img64']);
            $decodeImg = base64_decode($cleanImg[1]);
            $myme = explode('/', $request->photo['type']);
            $nombreLogo = Str::uuid()->toString() . '.' . $myme[1];
            Storage::disk('public')->put($nombreLogo, $decodeImg);
        }

        $empresa = EmpresasFinanciero::where('id', $request->id)->first();
        $empresa->nombre = $request->nombre;
        $empresa->nit = $request->nit;
        $empresa->direccion = $request->direccion;
        $empresa->correo = $request->correo;
        $empresa->telefono = $request->telefono;
        if (isset($request->photo)) {
        $empresa->logo =  $nombreLogo;
        $empresa->nombreLogo =  $request->nombreLogo;
        }
        $empresa->save();

        $log = new Log();
        $log->user_id = $infoUsuario->id;
        $log->modulo = 'Control financiero';
        $log->descripcion  = 'Actualización empresa  datos:' . json_encode($empresa, true);
        $log->save();
        return ['code' => 200, 'message' => 'Empresa actualizada correctamente'];
    }

    public function Planteamientos(Request $request)
    {
        $token = $request->bearerToken();

        $infoUsuario = Usuarios::first();
        if (!$infoUsuario) {
            return ['code' => 405, 'message' => 'Session expirada'];
        }

        $objArray = ['empresa_id' => $request->empresa_id, 'ano' => $request->ano];
        $rows = PlanteamientosEmpresa::where($objArray)->get();
        return ['code' => 200, 'data' => $rows];
    }

    public function NuevoPlanteamiento(Request $request)
    {
        $token = $request->bearerToken();

        $infoUsuario = Usuarios::first();
        if (!$infoUsuario) {
            return ['code' => 405, 'message' => 'Session expirada'];
        }

        $row = new PlanteamientosEmpresa();

        $row->empresa_id = $request->empresa_id;
        $row->mes = $request->mes;
        $row->ano = $request->ano;
        $row->saldo_inicial = $request->saldo_inicial;
        $row->ingreso_meta = $request->ingreso_meta;
        $row->costo_gasto_meta = $request->costo_gasto_meta;
        $row->save();

        $log = new Log();
        $log->user_id = $infoUsuario->id;
        $log->modulo = 'Control financiero - planteamiento';
        $log->descripcion  = 'Nueva planteamiento empresa  datos:' . json_encode($row, true);
        $log->save();

        return ['code' => 200, 'message' => 'Datos guardados correctamente'];
    }

    public function InfoPlanteamiento(Request $request, $id)
    {
        $token = $request->bearerToken();

        $infoUsuario = Usuarios::first();
        if (!$infoUsuario) {
            return ['code' => 405, 'message' => 'Session expirada'];
        }

        $detail = PlanteamientosEmpresa::where('id', $id)->first();

        return ['code' => 200, 'data' => $detail];
    }

    public function EditarPlanteamiento(Request $request)
    {
        $token = $request->bearerToken();

        $infoUsuario = Usuarios::first();
        if (!$infoUsuario) {
            return ['code' => 405, 'message' => 'Session expirada'];
        }

        $row = PlanteamientosEmpresa::where('id', $request->id)->first();

        $row->empresa_id = $request->empresa_id;
        $row->mes = $request->mes;
        $row->ano = $request->ano;
        $row->saldo_inicial = $request->saldo_inicial;
        $row->ingreso_meta = $request->ingreso_meta;
        $row->costo_gasto_meta = $request->costo_gasto_meta;
        $row->save();

        $log = new Log();
        $log->user_id = $infoUsuario->id;
        $log->modulo = 'Control financiero - planteamiento';
        $log->descripcion  = 'Acualización planteamiento empresa  datos:' . json_encode($row, true);
        $log->save();

        return ['code' => 200, 'message' => 'Datos actualizados correctamente'];
    }

    public function EliminarPlanteamiento(Request $request, $id)
    {
        $token = $request->bearerToken();

        $infoUsuario = Usuarios::first();
        if (!$infoUsuario) {
            return ['code' => 405, 'message' => 'Session expirada'];
        }

        $row = PlanteamientosEmpresa::where('id', $id)->delete();
        $log = new Log();
        $log->user_id = $infoUsuario->id;
        $log->modulo = 'Control financiero - planteamiento';
        $log->descripcion  = 'Eliminación planteamiento empresa  datos:' . json_encode($row, true);
        $log->save();
        return ['code' => 200, 'message' => 'Datos eliminado correctamente'];
    }

    public function FacturasPendientes(Request $request)
    {
        $token = $request->bearerToken();

        $infoUsuario = Usuarios::first();
        if (!$infoUsuario) {
            return ['code' => 405, 'message' => 'Session expirada'];
        }

        $facturas = Facturas::all();

        $lista = [];

        foreach ($facturas as $row) {
            $tmp = [];
            $orden = Ordenes::where('id', $row->orden_id)->first();
            $empresa = Empresas::where('id', $row->empresa_id)->first();
            $proveedor = Proveedores::where('id', $row->proveedor_id)->first();

            $total_orden = DB::table('orden_detalles')
                ->where('orden_id', '=', $row->orden_id)
                ->sum('valor_total');

            $tmp['factura_id'] =  $row->id;
            $tmp['proveedor_id'] =  $row->proveedor_id;
            $tmp['empresa_id'] =  $row->empresa_id;
            $tmp['no_factura'] =  $row->no_factura;
            $tmp['fecha_factura'] =  $row->fecha_factura;
            $tmp['fecha_servicio'] =  $row->fecha_servicio;
            $tmp['orden_id'] =  $row->orden_id;
            $tmp['path_document'] =  $row->path_document;
            $tmp['nombre_empresa'] = $empresa->nombre;
            $tmp['nombre_proveedor'] = $proveedor->nombre;
            $tmp['total_orden'] = $total_orden;
            $tmp['noOrden'] = $row->orden_id;
            $lista[] = $tmp;
        }

        return ['code' => 200, 'data' => $lista];
    }

    public function AsignaFactura(Request $request)
    {
        $token = $request->bearerToken();

        $infoUsuario = Usuarios::first();
        if (!$infoUsuario) {
            return ['code' => 405, 'message' => 'Session expirada'];
        }

        $factura = Facturas::where('id', $request->facturaId)->first();

        $factura->registro_mensual_id = $request->id;
        $factura->status = 'aprobado';
        $factura->save();
        return ['code' => 200, 'message' => 'Factura asignada correctamente'];
    }

    public function filtroCentroCostos(Request $request, $empresa_id)
    {
        $token = $request->bearerToken();

        $infoUsuario = Usuarios::first();
        if (!$infoUsuario) {
            return ['code' => 405, 'message' => 'Session expirada'];
        }

        $centroCostos = CentroCostos::where('empresa_id', $empresa_id)->where('status', '=', 'activo')->get();

        return ['code' => 200, 'data' => $centroCostos];
    }

    public function  nuevoCentroCosto(Request $request)
    {
        $token = $request->bearerToken();

        $infoUsuario = Usuarios::first();
        if (!$infoUsuario) {
            return ['code' => 405, 'message' => 'Session expirada'];
        }

        $centro = new CentroCostos();
        $centro->empresa_id = $request->empresa_id;
        $centro->nombre = $request->nombre;
        $centro->save();

        $log = new Log();
        $log->user_id = $infoUsuario->id;
        $log->modulo = 'Control financiero - centro costos';
        $log->descripcion  = 'Nueva centro de costos empresa  datos:' . json_encode($centro, true);
        $log->save();

        return ['code' => 200, 'message' => 'Centro de gastos agregado correctamente'];
    }

    public function  actualizaCentroCosto(Request $request)
    {
        $token = $request->bearerToken();

        $infoUsuario = Usuarios::first();
        if (!$infoUsuario) {
            return ['code' => 405, 'message' => 'Session expirada'];
        }

        $centro =  CentroCostos::where('id', $request->id)->first();
        $centro->empresa_id = $request->empresa_id;
        $centro->nombre = $request->nombre;
        $centro->save();

        $log = new Log();
        $log->user_id = $infoUsuario->id;
        $log->modulo = 'Control financiero - centro costos';
        $log->descripcion  = 'Actualizacioó centro de costos empresa  datos:' . json_encode($centro, true);
        $log->save();

        return ['code' => 200, 'message' => 'Centro de gastos actualizados correctamente'];
    }

    public function  infoCentroCosto(Request $request, $id)
    {
        $token = $request->bearerToken();

        $infoUsuario = Usuarios::first();
        if (!$infoUsuario) {
            return ['code' => 405, 'message' => 'Session expirada'];
        }

        $centro =  CentroCostos::where('id', $id)->first();

        return ['code' => 200, 'data' => $centro];
    }

    public function eliminar(Request $request, $id)
    {

        $token = $request->bearerToken();

        $infoUsuario = Usuarios::first();
        if (!$infoUsuario) {
            return ['code' => 405, 'message' => 'Session expirada'];
        }

        // revisar si esta ligado a una orden de
        $movimiento = ControlFinanciero::where('id', $id)->first();

        $orden = Ordenes::where('empresa_financiera_id', $movimiento->empresas_financiero_id)->first();

        if ($orden) {
            $orden->empresa_financiera_id = null;
            $orden->centro_costos_id = null;
            $orden->save();
        }

        $movimiento->status = 'eliminada';
        $movimiento->save();

        $log = new Log();
        $log->user_id = $infoUsuario->id;
        $log->modulo = 'Control financiero';
        $log->descripcion  = 'Eliminacion movimiento empresa  datos:' . json_encode($movimiento, true);
        $log->save();

        return ['code' => 200, 'message' => 'Movimiento eliminado correctamente'];
    }

    public function deleteItem($id)
    {
        $item = SubCategoriasItems::find($id);
        $item->delete();
        return ['code' => 200, 'message' => 'Cuenta eliminada con éxito'];
    }
}
