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

class InformesApiController extends Controller
{
    public function InformeGeneral(Request $request){
        $token = $request->bearerToken();
        $actualMonth = Carbon::now()->format('m');
        //$actualMonth = 12;

        $infoUsuario = Usuarios::where('token_web' ,$token)->first();
        if(!$infoUsuario){
            return ['code' => 405, 'message' => 'Session expirada'];
        }

        $arrayMonth = [
            ['month' => 'Enero', 'numberMonth' => 1],
            ['month' => 'Febrero', 'numberMonth' => 2],
            ['month' => 'Marzo', 'numberMonth' => 3],
            ['month' => 'Abril', 'numberMonth' => 4],
            ['month' => 'Mayo', 'numberMonth' => 5],
            ['month' => 'Junio', 'numberMonth' => 6],
            ['month' => 'Julio', 'numberMonth' => 7],
            ['month' => 'Agosto', 'numberMonth' => 8],
            ['month' => 'Septiembre', 'numberMonth' => 9],
            ['month' => 'Octubre', 'numberMonth' => 10],
            ['month' => 'Noviembre', 'numberMonth' => 11],
            ['month' => 'Diciembre', 'numberMonth' => 12],
        ];

        $lista  = [];

        $totales = [];
        $totales['acumulado_saldo_inicial'] = 0;
        $totales['acumulado_facturacion'] = 0;
        $totales['acumulado_ingresos'] = 0;
        $totales['acumulado_gastos'] = 0;
        $totales['acumulado_gasto_pagado'] = 0;
        $totales['acumulado_gananciaPerdida'] = 0;
        $totales['acumulado_total'] = 0;
        $totales['acumulado_rentabilidad'] = 0;
        $totales['acumulado_cuentaRecibir'] =0;
        $totales['acumulado_cuentaPagar'] = 0;
        $totales['acumulado_necesidadCaja'] = 0;
        $AcumuladoTmp = 0;
        foreach($arrayMonth as $month){
            if($month['numberMonth'] <= $actualMonth){

                $resp= [];
                $resp['mes'] = $month;
                //Saldo Inicial
                if($month['month'] == 'Enero'){
                    $filtro = ['empresa_id'=> $request->empresa_id, 'ano' => $request->ano, 'mes' => $month['month'] ];
                    $planteamiento = PlanteamientosEmpresa::where($filtro)->first();

                    $saldo_inicial = 0;
                    if($planteamiento){
                        $saldo_inicial = $planteamiento->saldo_inicial;
                    }

                    $resp['SaldoInicial'] = $saldo_inicial;
                }else{
                    $resp['SaldoInicial'] = $AcumuladoTmp;
                    $AcumuladoTmp = 0;
                }

                $fecha_busqueda = $request->ano."-".$this->convierteMesNum($month['month']);

                $filtro = ['ano' => $request->ano, 'empresas_financiero_id'=> $request->empresa_id, 'mes'=> $month['month'], 'status' => 'activo'];
                $consulta = ControlFinanciero::where($filtro)->get();

                $sqlFacturacion = "select sum(valor) ingresos from control_financiero  where status != 'eliminada' and  subcategoria_id in (1,2,4 ) and empresas_financiero_id = ? and mes = ? and ano = ? ";
                $datosFacturacion = DB::select($sqlFacturacion, [$request->empresa_id, $month['month'], $request->ano]);
                $resp['Facturacion'] = 0;
                if($datosFacturacion){
                    $resp['Facturacion'] = intval($datosFacturacion[0]->ingresos);
                }


                $sqlIngreso = "select sum(valor) ingreso from control_financiero";
                $sqlIngreso .= " where status != 'eliminada' and subcategoria_id in (select id from subcategorias where categoria_id = 1) and empresas_financiero_id = ? ";
                $sqlIngreso .= "and fecha_pago like '%".$fecha_busqueda."%'";
                $datosIngresos = DB::select($sqlIngreso,[$request->empresa_id]);
                $resp['Ingresos'] = 0;
                if($datosIngresos){
                    $resp['Ingresos'] = intval($datosIngresos[0]->ingreso) ;
                }

                $sqlIngresoPagado = "select  sum(valor) ingreso from control_financiero  ";
                $sqlIngresoPagado .= " where status = 'activo' and fecha_pago like '%".$fecha_busqueda."%' and empresas_financiero_id = ? and mes = ? and ano = ? ";

                $datosIngresosPagado = DB::select($sqlIngresoPagado,[$request->empresa_id, $month['month'], $request->ano]);
                $resp['IngresosPagado'] = 0;
                if($datosIngresos){
                    $resp['IngresosPagado'] = intval($datosIngresosPagado[0]->ingreso) ;
                }




                $sqlCostos = "select sum(valor) costos from control_financiero  where status != 'eliminada' and  subcategoria_id in (select id from subcategorias where  categoria_id = 2) and empresas_financiero_id = ? and mes = ? and ano = ? ";
                $datosCostos = DB::select($sqlCostos, [$request->empresa_id, $month['month'], $request->ano]);
                $resp['Gastos_control'] = 0;
                if($datosCostos){
                    $resp['Gastos_control'] = intval($datosCostos[0]->costos);
                }

                $sqlCostosPago = "select sum(valor) costos from control_financiero  where status != 'eliminada' and  subcategoria_id in (select id from subcategorias where  categoria_id = 2) and empresas_financiero_id = ? and mes = ? and ano = ? and fecha_pago like '%".$fecha_busqueda."%'";
                $datosCostosPago = DB::select($sqlCostosPago, [$request->empresa_id, $month['month'], $request->ano]);
                $resp['Gastos_control_pago'] = 0;
                if($datosCostos){
                    $resp['Gastos_control_pago'] = intval($datosCostosPago[0]->costos);
                }

                $sqlOrdenes = "select (select sum(valor_total) from orden_detalles where orden_id = o.id) total_orden ";
                $sqlOrdenes .= "from ordenes o ";
                $sqlOrdenes .= " left join facturas f on f.orden_id = o.id ";
                $sqlOrdenes .= "where o.`fecha_elaboracion` like '%".$fecha_busqueda."%' and ";
                $sqlOrdenes .="o.`empresa_financiera_id` = ? and o.status != 'eliminada' ";
                $ordenes = DB::select($sqlOrdenes, [ $request->empresa_id  ]);

                $total_orden = 0;
                foreach($ordenes as $ord){
                    $total_orden += $ord->total_orden;
                }


                $sqlOrdenesPago = "select (select sum(valor_total) from orden_detalles where orden_id = o.id) total_orden ";
                $sqlOrdenesPago .= "from ordenes o ";
                $sqlOrdenesPago .= " left join facturas f on f.orden_id = o.id ";
                $sqlOrdenesPago .= "where o.`fecha_elaboracion` like '%".$fecha_busqueda."%' and ";
                $sqlOrdenesPago .="o.`empresa_financiera_id` = ? and o.status != 'eliminada' and f.fecha_pago like '%".$fecha_busqueda."%' ";
                $ordenesPago = DB::select($sqlOrdenesPago, [ $request->empresa_id  ]);

                $total_orden_pago = 0;
                foreach($ordenesPago as $ord){
                    $total_orden_pago += $ord->total_orden;
                }


                $resp['Gastos'] = $total_orden + $resp['Gastos_control'];
                $resp['Gastos_pago'] = $total_orden_pago + $resp['Gastos_control_pago'];


                $resp['GananciaPerdida'] = $resp['Facturacion'] - $resp['Gastos'];
                $rentabilidad = 0;

                //Gasto Pagado



                if($resp['Ingresos'] > 0){
                    $rentabilidad =  ($resp['GananciaPerdida'] * 100) / $resp['Facturacion'] ;
                }
                $resp['Rentabilidad'] =round($rentabilidad);

                // Cuentas a recibir
                $sqlCuentaRecibir = "select sum(valor) costos from control_financiero  ";
                $sqlCuentaRecibir .= "where status != 'eliminada' and fecha_pago is null and subcategoria_id in (select id from subcategorias where  categoria_id = 1) ";
                $sqlCuentaRecibir .= "and empresas_financiero_id = ? and mes = ? and ano = ?";
                $datosCuentaRecibir = DB::select($sqlCuentaRecibir, [$request->empresa_id, $month['month'], $request->ano]);

                $CuentaRecibir = 0;
                if($datosCuentaRecibir){
                    $CuentaRecibir = round($datosCuentaRecibir[0]->costos);
                }

                $resp['CuentaRecibir'] =round($CuentaRecibir);

                // Cuentas a Pagar
                $sqlCuentaPagar = "select sum(valor) costos from control_financiero  ";
                $sqlCuentaPagar .="where status != 'eliminada' and  fecha_pago is null and subcategoria_id in (select id from subcategorias where  categoria_id = 2) ";
                $sqlCuentaPagar .="and empresas_financiero_id = ? and mes = ? and ano = ?";
                $datosCuentaPagar = DB::select($sqlCuentaPagar, [$request->empresa_id, $month['month'], $request->ano]);
                $CuentaPagar = 0;
                if($datosCuentaPagar){
                    $CuentaPagar = round($datosCuentaPagar[0]->costos);
                }
                $resp['CuentasPagar'] = $CuentaPagar;

                $resp['Acumulado'] =round($resp['GananciaPerdida']) + round($resp['SaldoInicial']);
                $AcumuladoTmp = $resp['Acumulado'];

                //Cuentas por pagar
                //$resp['CuentasPagar']  = 0;
                $sqlCuentasPagar = "select  (select sum(valor_total)  from orden_detalles where orden_id = o.id) total_orden ";
                $sqlCuentasPagar.= "from ordenes o join facturas f on f.orden_id = o.id ";
                $sqlCuentasPagar  .= "where o.fecha_elaboracion like '%".$fecha_busqueda."%' and o.empresa_financiera_id = ? and o.status != 'eliminada' and f.fecha_pago is null";
                $datosCuentasPagar = DB::select($sqlCuentasPagar , [ $request->empresa_id  ]);
                $resp['OrdenesPenientePagar'] = 0;
                if($datosCuentasPagar){
                    $resp['OrdenesPenientePagar'] = intval($datosCuentasPagar[0]->total_orden);
                }

                $sqlCuentasPagarSinFactura = "select  (select sum(valor_total)  from orden_detalles where orden_id = o.id) total_orden ";
                $sqlCuentasPagarSinFactura.= "from ordenes o left join facturas f on f.orden_id = o.id ";
                $sqlCuentasPagarSinFactura  .= "where o.fecha_elaboracion like '%".$fecha_busqueda."%' and o.empresa_financiera_id = ? and o.status != 'eliminada' and f.fecha_pago is null";
                $datosCuentasPagarSinFactura = DB::select($sqlCuentasPagarSinFactura , [ $request->empresa_id  ]);
                $resp['OrdenesPenientePagarSinFactura'] = 0;
                if($datosCuentasPagarSinFactura){
                    $resp['OrdenesPenientePagar'] += intval($datosCuentasPagarSinFactura[0]->total_orden);
                }


                $resp['CuentasPagar'] += $resp['OrdenesPenientePagar'];

                //$resp['NecesidadCaja'] =round($resp['CuentaRecibir']) - round($resp['CuentasPagar']);
                //$resp['NecesidadCaja'] = $resp['SaldoInicial'];

                $resp['NecesidadCaja'] = (round($resp['SaldoInicial']) + round($resp['Facturacion']) - $resp['Gastos']) >= 0 ? 0 : (round($resp['SaldoInicial']) + round($resp['Facturacion']) - $resp['Gastos']);


                $totales['acumulado_saldo_inicial'] += $saldo_inicial;
                $totales['acumulado_facturacion'] += $resp['Facturacion'];
                $totales['acumulado_ingresos'] += $resp['Ingresos'];
                $totales['acumulado_total'] = $resp['Acumulado'];
                $totales['acumulado_gastos'] += $resp['Gastos'];
                $totales['acumulado_gananciaPerdida'] += $resp['GananciaPerdida'];
                //$totales['acumulado_rentabilidad'] += $resp['rentabilidad'];
                $totales['acumulado_cuentaRecibir'] += $resp['CuentaRecibir'];
                $totales['acumulado_cuentaPagar'] += $resp['CuentasPagar'];
                $totales['acumulado_necesidadCaja'] += $resp['NecesidadCaja'];
                $totales['acumulado_gasto_pagado'] += $resp['Gastos_pago'];
                //$totales['Gastos_control_pago'] += $resp['Facturacion'];
                $totales['acumulado_rentabilidad'] = $totales['acumulado_facturacion'] > 0 ? round(($totales['acumulado_gananciaPerdida'] * 100) / $totales['acumulado_facturacion']) : 0;

                $lista[] = $resp;
            }

        }



        return['code'=>200, 'data' => $lista, 'totales' => $totales];

    }

    public function CentroCostos(Request $request){
        $token = $request->bearerToken();

        $infoUsuario = Usuarios::where('token_web' ,$token)->first();
        if(!$infoUsuario){
            return ['code' => 405, 'message' => 'Session expirada'];
        }

        $arrayMonth = ['Enero','Febrero' ,'Marzo','Abril', 'Mayo','Junio','Julio','Agosto','Septiembre','Octubre','Noviembre','Diciembre'];

        $lista  = [];
        $totales['acumulado_saldo_inicial'] = 0;
        $totales['acumulado_ingresos'] = 0;
        $totales['acumulado_gastos'] = 0;
        $totales['acumulado_gananciaPerdida'] = 0;
        $totales['acumulado_total'] = 0;
        $totales['acumulado_rentabilidad'] = 0;

        foreach($arrayMonth as $month){
            $resp= [];
            $filtro = ['empresa_id'=> $request->empresa_id, 'ano' => $request->ano, 'mes' => $month ];
            $planteamiento = PlanteamientosEmpresa::where($filtro)->first();
            $saldo_inicial = 0;
            if($planteamiento){
                //$saldo_inicial = $planteamiento->saldo_inicial;
            }

            $fecha_busqueda = $request->ano."-".$this->convierteMesNum($month);


            $sqlOrdenes = "select o.id , (select sum(valor_total) total_orden from orden_detalles where orden_id = o.id  ) total_orden  from ordenes o ";
            $sqlOrdenes .= "where empresa_financiera_id = ? ";
            $sqlOrdenes .= "and centro_costos_id = ? and o.status != 'eliminada' and fecha_elaboracion like '%".$fecha_busqueda."%' ";

            $ordenes = DB::select($sqlOrdenes, [ $request->empresa_id, $request->centro_costos_id  ]);
            $resp['Ordenes']             = 0;
            foreach($ordenes as $orden){
                $resp['Ordenes'] += $orden->total_orden;
            }



            $resp['mes'] = $month;
            $resp['saldo_inicial'] = $saldo_inicial;

            $sqlIngresos = "select sum(valor) ingresos from control_financiero  where status =  'activo' ";
            $sqlIngresos .= "and  subcategoria_id in (select id from subcategorias where  categoria_id = 1) ";
            $sqlIngresos .="and empresas_financiero_id = ? and mes = ? and ano = ? and centro_costo_id = ? ";
            $datosIngresos = DB::select($sqlIngresos, [$request->empresa_id, $month, $request->ano, $request->centro_costos_id]);
            $ingresos = 0;
            if($datosIngresos){
                $ingresos = round($datosIngresos[0]->ingresos);
            }
            $resp['ingresos'] = $ingresos;

            $resp['acumulado'] =round($ingresos) + round($saldo_inicial);

            $sqlCostos = "select sum(valor) costos from control_financiero  ";
            $sqlCostos .= "where status = 'activo' and  subcategoria_id in (select id from subcategorias where  categoria_id = 2) ";
            $sqlCostos .= "and empresas_financiero_id = ? and mes = ? and ano = ? and centro_costo_id = ?";
            $datosCostos = DB::select($sqlCostos, [$request->empresa_id, $month, $request->ano, $request->centro_costos_id]);
            $costos = 0;
            if($datosCostos){
                $costos = round($datosCostos[0]->costos);
            }
            $resp['gastos_v']=intval($datosCostos[0]->costos);
            $resp['gastos_o']=$sqlOrdenes;
             $resp['gastos'] = $costos + $resp['Ordenes'];
            $resp['gananciaPerdida'] = $resp['ingresos'] - $resp['gastos'];

            $rentabilidad = 0;
            if($ingresos > 0){
                $rentabilidad =  ($resp['gananciaPerdida'] * 100) / $resp['ingresos'];
            }
            $resp['rentabilidad'] =round($rentabilidad);
            $totales['acumulado_saldo_inicial'] += $resp['saldo_inicial'] ;
            $totales['acumulado_ingresos'] += $resp['ingresos'];
            $totales['acumulado_gastos'] += $resp['gastos'];
            $totales['acumulado_total'] +=$resp['acumulado'];


            $lista[] = $resp;
        }

        $totales['acumulado_gananciaPerdida'] = $totales['acumulado_ingresos'] - $totales['acumulado_gastos'];
        $totales['acumulado_rentabilidad'] = 0;
        if($totales['acumulado_ingresos'] > 0){
            $totales['acumulado_rentabilidad'] = round(($totales['acumulado_gananciaPerdida'] * 100) / $totales['acumulado_ingresos']);
        }


        return['code'=>200, 'data' => $lista, 'totales' => $totales];
    }

    public function ClientesProveedores(Request $request){
        $token = $request->bearerToken();

        $infoUsuario = Usuarios::where('token_web' ,$token)->first();
        if(!$infoUsuario){
            return ['code' => 405, 'message' => 'Session expirada'];
        }

        $arrayMonth = ['Enero','Febrero' ,'Marzo','Abril', 'Mayo','Junio','Julio','Agosto','Septiembre','Octubre','Noviembre','Diciembre'];

        $lista  = [];
        $totales['acumulado_saldo_inicial'] = 0;
        $totales['acumulado_ingresos'] = 0;
        $totales['acumulado_gastos'] = 0;
        $totales['acumulado_gananciaPerdida'] = 0;
        $totales['acumulado_total'] = 0;
        $totales['acumulado_rentabilidad'] = 0;

        foreach($arrayMonth as $month){
            $resp= [];
            $filtro = ['empresa_id'=> $request->empresa_id, 'ano' => $request->ano, 'mes' => $month ];
            $planteamiento = PlanteamientosEmpresa::where($filtro)->first();
            $saldo_inicial = 0;
            if($planteamiento){
                $saldo_inicial = $planteamiento->saldo_inicial;
            }

            $fecha_busqueda = $request->ano."-".$this->convierteMesNum($month);
            $sqlOrdenes = "select o.id, o.empresa_id, (select sum(valor_total) from orden_detalles where orden_id = o.id) total_orden, ";
            $sqlOrdenes .= "o.consecutivo_id ,o.empresa_financiera_id, o.status orden_status from `ordenes` o  ";
            $sqlOrdenes .= "where o.`fecha_elaboracion` like '%".$fecha_busqueda."%' and o.`empresa_financiera_id` = ".$request->empresa_id." and   o.proveedor_id = ". $request->cliente_proveedor_id." and o.status != 'eliminada'";

            $ordenes = DB::select($sqlOrdenes);
            $resp['Ordenes']             = 0;
            if($ordenes){

                foreach($ordenes as $row){
                    //Total Ordenes
                    $resp['Ordenes']    += $row->total_orden;

                }
            }


            $resp['mes'] = $month;
            $resp['saldo_inicial'] = 0; //$saldo_inicial;

            $sqlIngresos = "select sum(valor) ingresos from control_financiero  where status != 'eliminada' and  subcategoria_id in (select id from subcategorias where  categoria_id = 1) and empresas_financiero_id = ? and mes = ? and ano = ? and cliente_proveedor_id = ? ";
            $datosIngresos = DB::select($sqlIngresos, [$request->empresa_id, $month, $request->ano, $request->cliente_proveedor_id]);

            $ingresos = 0;
            if($datosIngresos){
                $ingresos = round($datosIngresos[0]->ingresos);
            }

            $resp['ingresos'] = $ingresos;

            $resp['acumulado'] =round($ingresos) + round($resp['saldo_inicial']);

            if($month == 'Febrero'){
                //return [$ingresos, $resp['saldo_inicial']];
            }

            $sqlCostos = "select sum(valor) costos from control_financiero  where status != 'eliminada' and  subcategoria_id in (select id from subcategorias where  categoria_id = 2) and empresas_financiero_id = ? and mes = ? and ano = ? and cliente_proveedor_id = ? ";
            $datosCostos = DB::select($sqlCostos, [$request->empresa_id, $month, $request->ano, $request->cliente_proveedor_id]);
            $costos = 0;
            if($datosCostos){
                $costos = round($datosCostos[0]->costos);
            }
            $resp['gastos'] = $costos + $resp['Ordenes'];
            $resp['gananciaPerdida'] = $resp['ingresos'] - $resp['gastos'];

            $rentabilidad = 0;
            if($ingresos > 0){
                $rentabilidad =  ($resp['gananciaPerdida'] * 100) / $resp['ingresos'];
            }
            $resp['rentabilidad'] =round($rentabilidad);

            $totales['acumulado_saldo_inicial'] += $resp['saldo_inicial'] ;
            $totales['acumulado_ingresos'] += $resp['ingresos'];
            $totales['acumulado_gastos'] += $resp['gastos'];
            $totales['acumulado_total'] +=$resp['acumulado'];

            $lista[] = $resp;
        }

        $totales['acumulado_gananciaPerdida'] = $totales['acumulado_ingresos'] - $totales['acumulado_gastos'];
        $totales['acumulado_rentabilidad'] = 0;
        if($totales['acumulado_ingresos'] > 0){
            $totales['acumulado_rentabilidad'] = round(($totales['acumulado_gananciaPerdida'] * 100) / $totales['acumulado_ingresos']);
        }


        return['code'=>200, 'data' => $lista, 'totales' => $totales];
    }

    public function ClientesProveedoresMovimientos(Request $request){
        $token = $request->bearerToken();

        $infoUsuario = Usuarios::where('token_web' ,$token)->first();
        if(!$infoUsuario){
            return ['code' => 405, 'message' => 'Session expirada'];
        }
        $month = $request->mes;
        $movimientos = [];
        $fecha_busqueda = $request->ano."-".$this->convierteMesNum($month);
        $sqlOrdenes = "select o.*, (select sum(valor_total) from orden_detalles where orden_id = o.id) total_orden, ";
        $sqlOrdenes .= "o.consecutivo_id ,o.empresa_financiera_id, o.status orden_status from `ordenes` o  ";
        $sqlOrdenes .= "where o.`fecha_elaboracion` like '%".$fecha_busqueda."%' and o.`empresa_financiera_id` = ? and o.status != 'eliminada'";

        $ordenes = DB::select($sqlOrdenes, [ $request->empresa_id  ]);

        $resp['Ordenes']             = 0;
        $lista = [];
        $total_ordenes = 0;
        if($ordenes){
            foreach($ordenes as $row){
                //Total Ordenes
                $total_ordenes   += $row->total_orden;
                $empresa = Empresas::where('id' , $row->empresa_id)->first();
                $proveedor = Proveedores::where('id' , $row->proveedor_id)->first();
                $tipoOrden = tipoOrden::where('id' , $row->tipo_orden)->first();

                $listatmp=[];
                $listatmp['id']                 = $row->id;
                $listatmp['empresa_id']         = $row->empresa_id;
                $listatmp['consecutivo_id']     = $row->consecutivo_id;
                $listatmp['empresa_nombre']     = $empresa?->nombre;
                $listatmp['proveedor_id']       = $row->proveedor_id;
                $listatmp['proveedor_nombre']   = $proveedor->nombre;
                $listatmp['proveedor_id']       = $row->proveedor_id;
                $listatmp['fecha_elaboracion']  = $row->consecutivo_id;
                $listatmp['no_cotizacion']      = $row->consecutivo_id;
                $listatmp['tipo_orden']         = $row->consecutivo_id;
                $listatmp['tipo_orden_name']    = $tipoOrden->nombre;
                $listatmp['total_orden']        = $row->total_orden;
                $listatmp['fecha_cotizacion']   = $row->fecha_cotizacion;
                $listatmp['status']             = $row->status;

                $lista[] = $listatmp;
            }
        }

        $movimientos['Ordenes'] = $lista;
        $movimientos['Total_ordenes'] = $total_ordenes;

        //Ingresos
        $sqlIngresos = "select * from control_financiero  where status != 'eliminada'
        and  subcategoria_id in (select id from subcategorias where  categoria_id = 1)
        and empresas_financiero_id = ? and mes = ? and ano = ? and cliente_proveedor_id = ? ";
        $datosIngresos = DB::select($sqlIngresos, [$request->empresa_id, $month, $request->ano, $request->cliente_proveedor_id]);
        ///return $datosIngresos;
        $movimientos_ingreso = [];
        $total_ingresos = 0;
        foreach($datosIngresos as $row){

            $tmp =[];
            $subcategorias_clasificacion = SubCategorias::where('id', $row->subcategoria_id)->first();
            $plan_cuentas =  SubCategoriasItems::where('id', $row->subcategoria_item_id)->first();
            $formaPago = FormasPagos::where('id', $row->formas_pago_id)->first();
            $banco = Bancos::where('id', $row->banco_id)->first();
            $centroCosto = CentroCostos::where('id', $row->centro_costo_id)->first();
            $cliente= Proveedores::where('id', $row->cliente_proveedor_id)->first();

            $tmp['id'] =$row->id;
            $tmp['clasificacion'] =$subcategorias_clasificacion->nombre;
            $tmp['plan_cuentas'] =$plan_cuentas->nombre;
            $tmp['forma_pago'] =$formaPago->nombre;
            $tmp['banco'] =$banco->nombre;
            $tmp['cc'] =$centroCosto->nombre;
            $tmp['cli_pro'] =$cliente->nombre;
            $tmp['fecha_pago'] =$row->fecha_pago;
            $tmp['valor'] =$row->valor;
            $tmp['fecha_registro'] =$row->created_at;
            $tmp['id_proveedor'] =$cliente->id;
            $tmp['proveedor_name'] =$cliente->id;
            $tmp['fecha_registro'] =$row->created_at;
            $tmp['articulo'] =$row->articulo;

            $movimientos_ingreso[] = $tmp;

        }

        $movimientos['Ingresos'] = $lista;
        $movimientos['Total_ingresos'] = $total_ingresos;

        $sqlCostos = "select * from control_financiero  where status != 'eliminada' and  subcategoria_id in (select id from subcategorias where  categoria_id = 2) and empresas_financiero_id = ? and mes = ? and ano = ? and cliente_proveedor_id = ? ";
        $datosCostos = DB::select($sqlCostos, [$request->empresa_id, $month, $request->ano, $request->cliente_proveedor_id]);

        $movimientos_costos = [];
        foreach($datosCostos as $row){

            $tmp =[];
            $subcategorias_clasificacion = SubCategorias::where('id', $row->subcategoria_id)->first();
            $plan_cuentas =  SubCategoriasItems::where('id', $row->subcategoria_item_id)->first();
            $formaPago = FormasPagos::where('id', $row->formas_pago_id)->first();
            $banco = Bancos::where('id', $row->banco_id)->first();
            $centroCosto = CentroCostos::where('id', $row->centro_costo_id)->first();
            $cliente= Proveedores::where('id', $row->cliente_proveedor_id)->first();

            $tmp['id'] =$row->id;
            $tmp['clasificacion'] =$subcategorias_clasificacion->nombre;
            $tmp['plan_cuentas'] =$plan_cuentas->nombre;
            $tmp['forma_pago'] =$formaPago->nombre;
            $tmp['banco'] =$banco->nombre;
            $tmp['cc'] =$centroCosto->nombre;
            $tmp['cli_pro'] =$cliente->nombre;
            $tmp['fecha_pago'] =$row->fecha_pago;
            $tmp['valor'] =$row->valor;
            $tmp['fecha_registro'] =$row->created_at;
            $tmp['proveedor_id'] =$cliente->id;
            $tmp['proveedor_nombre'] =$cliente->nombre;
            $tmp['fecha_registro'] =$row->created_at;
            $tmp['articulo'] =$row->articulo;
            $movimientos_costos[] = $tmp;
        }

        $movimientos['Costos'] = $lista;
        $movimientos['Total_costos'] = $movimientos_costos;

        return $movimientos;
    }

    public function FormasPago(Request $request){
        $token = $request->bearerToken();

        $infoUsuario = Usuarios::where('token_web' ,$token)->first();
        if(!$infoUsuario){
            return ['code' => 405, 'message' => 'Session expirada'];
        }

        $arrayMonth = ['Enero','Febrero' ,'Marzo','Abril', 'Mayo','Junio ','Julio','Agosto','Septiembre','Octubre','Noviembre','Diciembre'];
        $formasPago =FormasPagos::all();

        $lista = [];

        foreach($formasPago as $tipo)    {
            $resp =[];
            $resp['formas_pago_id'] = $tipo->id;
            $resp['nombre'] = (isset($tipo->nombre))?$tipo->nombre: '';
            $resp['total'] = 0;
            foreach($arrayMonth as $month){
                $respTmp = [];
                $respTmp['mes'] = $month;
                $filtro = ['mes' => $month, 'empresas_financiero_id' => $request->empresa_id , 'ano'=> $request->ano, 'formas_pago_id' => $tipo->id];
                $movimiento = ControlFinanciero::where($filtro)->where('status', '!=', 'eliminada'  )->sum('valor');
                $respTmp['amount'] = round($movimiento);
                $resp['movimientos'][] = $respTmp;
                $resp['total'] += $respTmp['amount'];
            }

            $lista[] = $resp;
        }

        return['code'=>200, 'data' => $lista];
    }

    public function AlDia(Request $request){
        $token = $request->bearerToken();

        $infoUsuario = Usuarios::where('token_web' ,$token)->first();
        if(!$infoUsuario){
            return ['code' => 405, 'message' => 'Session expirada'];
        }

        $DiasMes = $this->UltimoDia($request->ano, $request->mes);
        $numberMes = $this->MesStringToNumber($request->mes);


        $lista =[];

        $totalIngreso  = 0;
        $totalGasto  = 0;
        $Resultado  = 0;
        for($x=1; $x <= round($DiasMes); $x++){

            $resp= [];
            $resp['dia'] = $x;
            $diaCurrent = $this->formatoDia($x);
            $armaFecha= $request->ano.'-'.$numberMes.'-'.$diaCurrent;

            //ingreso
            $sqlIngresos = "select sum(valor) ingresos from control_financiero  ";
            $sqlIngresos .="where status != 'eliminada' and  subcategoria_id in ";
            $sqlIngresos .="(select id from subcategorias where  categoria_id = 1) and empresas_financiero_id = ? and fecha_pago = ? ";
            $datosIngresos = DB::select($sqlIngresos, [$request->empresa_id,$armaFecha ]);

            $ingresos = 0;
            if($datosIngresos){
                $ingresos = round($datosIngresos[0]->ingresos);
            }
            $resp['ingresos'] = $ingresos;
            $totalIngreso += round($ingresos);

            //ordenes de


            $sqlOrdenes = "select o.id, o.empresa_id, (select sum(valor_total) from orden_detalles where orden_id = o.id) total_orden, ";
            $sqlOrdenes .= "o.consecutivo_id ,o.empresa_financiera_id, o.status orden_status from `ordenes` o  ";
            $sqlOrdenes .= "where o.`fecha_elaboracion` = '".$armaFecha."' and o.`empresa_financiera_id` = ? and o.status != 'eliminada'";

            $ordenes = DB::select($sqlOrdenes, [ $request->empresa_id  ]);
            $resp['Ordenes']             = 0;
            if($ordenes){

                foreach($ordenes as $row){
                    //Total Ordenes
                    $resp['Ordenes']    += $row->total_orden;

                }
            }
            //costo
            $sqlCostos = "select sum(valor) costos from control_financiero  ";
            $sqlCostos .="where status != 'eliminada' and  subcategoria_id in ";
            $sqlCostos .="(select id from subcategorias where  categoria_id = 2) and empresas_financiero_id = ? and fecha_pago = ? ";
            $datosCostos = DB::select($sqlCostos, [$request->empresa_id,$armaFecha ]);
            $costos = 0;

            if($datosCostos){
                $costos = round($datosCostos[0]->costos);
            }
            $resp['gastos'] = $costos + $resp['Ordenes'];
            $totalGasto += round($resp['gastos']);
            $resp['gananciaPerdida'] = $resp['ingresos'] - $resp['gastos'];

            $Resultado += round($resp['gananciaPerdida']);
            $lista[] = $resp;
        }

        $tmp = [];
        $tmp['totalIngreso'] = $totalIngreso;
        $tmp['totalGasto'] = $totalGasto;
        $tmp['resultado'] = $Resultado;
        return['code'=>200, 'data' => $lista, 'final' => $tmp ];
    }

    public function PagosRecibirPagar(Request $request){

       $token = $request->bearerToken();

        $infoUsuario = Usuarios::where('token_web' ,$token)->first();
        if(!$infoUsuario){
            return ['code' => 405, 'message' => 'Session expirada'];
        }

        $resp= [];
        //ingreso
        if(isset($request->mes)){
            $sqlIngresos = "select *, DATEDIFF(NOW(),fecha_registro) AS dias_transcurridos  from control_financiero  where status != 'eliminada' and  fecha_pago is null  and subcategoria_id in (select id from subcategorias where  categoria_id = 1) and empresas_financiero_id = ? and ano = ? and mes = ?";
            $datosIngresos = DB::select($sqlIngresos, [$request->empresa_id, $request->ano, $request->mes ]);

        }else{
            $sqlIngresos = "select *, DATEDIFF(NOW(),fecha_registro) AS dias_transcurridos  from control_financiero  where status != 'eliminada' and  fecha_pago is null  and subcategoria_id in (select id from subcategorias where  categoria_id = 1) and empresas_financiero_id = ? and ano = ? order by mes desc";
            $datosIngresos = DB::select($sqlIngresos, [$request->empresa_id, $request->ano ]);
        }


        $resp['totalIngreso'] = 0;
        $movimientosIngreso = [];
        if($datosIngresos){
            foreach($datosIngresos as  $row){
                $tmp =[];
                    $subcategorias_clasificacion = SubCategorias::where('id', $row->subcategoria_id)->first();
                    $plan_cuentas =  SubCategoriasItems::where('id', $row->subcategoria_item_id)->first();
                    $formaPago = FormasPagos::where('id', $row->formas_pago_id)->first();
                    $banco = Bancos::where('id', $row->banco_id)->first();
                    $centroCosto = CentroCostos::where('id', $row->centro_costo_id)->first();
                    $cliente= Proveedores::where('id', $row->cliente_proveedor_id)->first();


                    //Checa si hay factura
                    $factura = Facturas::where('registro_mensual_id', $row->id)->first();

                    if($factura){
                        $tmp['factura'] = $factura;
                    }

                   // $resp['totalIngreso'] += $row->valor;
                    $resp['totalIngreso'] += $row->valor_total;

                    $tmp['id'] =$row->id;
                    $tmp['clasificacion'] =$subcategorias_clasificacion->nombre;
                    $tmp['plan_cuentas'] =$plan_cuentas->nombre;
                    $tmp['forma_pago'] =$formaPago->nombre;
                    $tmp['banco'] =$banco->nombre;
                    $tmp['cc'] =$centroCosto->nombre;
                    $tmp['cli_pro'] =$cliente->nombre;
                    $tmp['fecha_pago'] =$row->fecha_pago;
                    $tmp['valor'] =$row->valor;
                    $tmp['valor_total'] =$row->valor_total;
                    $tmp['days'] =$row->dias_transcurridos;
                    $tmp['fecha_registro'] =$row->created_at;
                    $tmp['articulo'] =$row->articulo;
                    $tmp['category_id'] = $subcategorias_clasificacion->categoria_id ;

                    $movimientosIngreso[] = $tmp;
            }
        }

        $resp['ingresos'] = $movimientosIngreso;

        //costo
        if(isset($request->mes)){
            $sqlCostos = "select *, DATEDIFF(NOW(),fecha_registro) AS dias_transcurridos from control_financiero  where status != 'eliminada' and  subcategoria_id in (select id from subcategorias where  categoria_id = 2) and empresas_financiero_id = ?  and ano = ?  and fecha_pago is null and mes = ? ";
            $datosCostos = DB::select($sqlCostos, [$request->empresa_id,$request->ano, $request->mes ]);
        }else{
            $sqlCostos = "select *, DATEDIFF(NOW(),fecha_registro) AS dias_transcurridos from control_financiero  where status != 'eliminada' and  subcategoria_id in (select id from subcategorias where  categoria_id = 2) and empresas_financiero_id = ?  and ano = ?  and fecha_pago is null order by mes desc";
            $datosCostos = DB::select($sqlCostos, [$request->empresa_id,$request->ano ]);
        }

        $resp['totalGastos'] = 0;
        $movimientosGastos = [];
        if($datosCostos!=null){
            foreach($datosCostos as  $row){

                $tmp =[];
                $subcategorias_clasificacion = SubCategorias::where('id', $row->subcategoria_id)->first();
                $plan_cuentas =  SubCategoriasItems::where('id', $row->subcategoria_item_id)->first();
                $formaPago = FormasPagos::where('id', $row->formas_pago_id)->first();
                $banco = Bancos::where('id', $row->banco_id)->first();
                $centroCosto = CentroCostos::where('id', $row->centro_costo_id)->first();
                $cliente= Proveedores::where('id', $row->cliente_proveedor_id)->first();


                //Checa si hay factura
                $factura = Facturas::where('registro_mensual_id', $row->id)->first();

                if($factura){
                    $tmp['factura'] = $factura;
                }

                $resp['totalGastos'] += $row->valor;

                $tmp['id'] =$row->id;
                $tmp['clasificacion'] =$subcategorias_clasificacion->nombre;
                $tmp['plan_cuentas'] =$plan_cuentas->nombre;
                $tmp['forma_pago'] =$formaPago->nombre;
                $tmp['banco'] =$banco->nombre;
                $tmp['cc'] =$centroCosto->nombre;
                $tmp['cli_pro'] =$cliente->nombre;
                $tmp['fecha_pago'] =$row->fecha_pago;
                $tmp['valor'] =$row->valor;
                $tmp['days'] =$row->dias_transcurridos;
                $tmp['fecha_registro'] =$row->created_at;
                $tmp['articulo'] =$row->articulo;
                $tmp['category_id'] = $subcategorias_clasificacion->categoria_id ;

                $movimientosGastos[] = $tmp;
            }
        }

        $resp['gastos'] = $movimientosGastos;

        //Ordenes pendientes
        $sqlPagos = "SELECT *, DATEDIFF(NOW(),fecha_elaboracion) AS dias_transcurridos
             FROM ordenes o
             WHERE empresa_financiera_id = ".$request->empresa_id."
               AND status != 'eliminada'";

        if(isset($request->mes)){
            $sqlPagos .= " AND fecha_elaboracion LIKE '%".$request->ano ."-".$this->convierteMesNum($request->mes)."%'";
        } else {
            $sqlPagos .= " AND fecha_elaboracion LIKE '%".$request->ano ."%'";
        }

        $sqlPagos .= " AND NOT EXISTS (
                  SELECT 1
                  FROM facturas f
                  WHERE f.orden_id = o.id
              )";// ignora las ordenes con facturas asociadas

        $ordenes = DB::select($sqlPagos);




        $resp['totalOrdenes'] = 0;
        $listaOrdenes = [];

        if($ordenes!=null){

            foreach($ordenes as $row){
                $statusFactura = 'pendiente';
                $tmp = [];
                $empresa = Empresas::where('id' , $row->empresa_id)->first();
                $proveedor = Proveedores::where('id' , $row->proveedor_id)->first();
                $tipoOrden = tipoOrden::where('id' , $row->tipo_orden)->first();
                $totalOrden = OrdenDetalle::where('orden_id', $row->id )->sum('valor_total');
                $factura = Facturas::where('orden_id', $row->id )->first();

                if($factura  ){
                    if(!empty($factura->fecha_pago) and $row->status == 'paid'){
                        $statusFactura = 'pagado';
                    }
                }


                $tmp['id'] = $row->id;
                $tmp['consecutivo_id'] = $row->consecutivo_id;
                $tmp['empresa_id'] = $row->empresa_id;
                $tmp['empresa_nombre'] = $empresa?->nombre;
                $tmp['proveedor_id'] = $row->proveedor_id;
                $tmp['proveedor_nombre'] = $proveedor->nombre;
                $tmp['fecha_elaboracion'] = $row->fecha_elaboracion;
                $tmp['no_cotizacion'] = $row->no_cotizacion;
                $tmp['tipo_orden'] = $row->tipo_orden;
                $tmp['tipo_orden_name'] = $tipoOrden->nombre;
                $tmp['fecha_cotizacion'] = $row->fecha_cotizacion;
                $tmp['factura'] = $factura ;
                $tmp['days'] =$row->dias_transcurridos;
                $tmp['estado_orden'] = $statusFactura ;
                $tmp['totalOrden'] = $totalOrden;
                $tmp['status'] = $row->status;
                if($statusFactura == 'pendiente'){
                    $resp['totalOrdenes'] +=  $totalOrden;
                    $listaOrdenes[] = $tmp;
                }

            }
        }

        $resp['ordenes'] = $listaOrdenes;
        $resp['SumaOrdenesMovPag'] = round($resp['totalOrdenes'] + $resp['totalGastos'] );

        //Facturas pendientes
        if(isset($request->mes)){
            $sqlPagos =  "select facturas.*, DATEDIFF(NOW(),fecha_factura) AS dias_transcurridos from facturas inner join ordenes on ordenes.id = facturas.orden_id WHERE facturas.fecha_factura LIKE '%".$request->ano ."-".$this->convierteMesNum($request->mes)."%' and ordenes.empresa_financiera_id = ".$request->empresa_id." and facturas.fecha_pago IS NULL and facturas.status != 'eliminada'";
            $facturas = DB::select($sqlPagos);
        }else{
            $sqlPagos =  "select facturas.*, DATEDIFF(NOW(),fecha_factura) AS dias_transcurridos from facturas inner join ordenes on ordenes.id = facturas.orden_id WHERE facturas.fecha_factura LIKE '%".$request->ano ."%' and ordenes.empresa_financiera_id = ".$request->empresa_id." and facturas.fecha_pago IS NULL and facturas.status != 'eliminada'";
            $facturas = DB::select($sqlPagos);
        }

        $resp['totalFactura'] = 0;
        $listaFacturas = [];

        if($facturas!=null){

            foreach($facturas as $row){
                $statusFactura = 'pendiente';
                $tmp = [];
                $empresa = Empresas::where('id' , $row->empresa_id)->first();
                $proveedor = Proveedores::where('id' , $row->proveedor_id)->first();
                $totalOrden = OrdenDetalle::where('orden_id', $row->orden_id )->sum('valor_total');

                $resp['totalFactura'] += $totalOrden;

                $tmp['id'] = $row->id;
                $tmp['no_factura'] = $row->no_factura;
                $tmp['empresa_nombre'] = $empresa?->nombre;
                $tmp['proveedor_nombre'] = $proveedor->nombre;
                $tmp['days'] =$row->dias_transcurridos;
                $tmp['valor'] =$totalOrden;
                $tmp['status'] = $row->status;
                $listaFacturas[] = $tmp;

            }
        }

        $resp['facturas'] = $listaFacturas;

        return ['code' => 200, 'data' => $resp ];
    }

    public function PlaneacionFinanciera(Request $request){
        $update =[];
        $filtro = ['empresa_id'=> $request->empresa_id,'ano'=> $request->ano, 'mes'=> $request->mes ];
        $planeacion = DB::table('planeacion_financiera')->where($filtro)->first();

        if($request->tipo == 'arl'){
            if($planeacion){

                DB::table('planeacion_financiera')
                    ->where($filtro)
                    ->update(['arl_meta' => $request->resp, 'updated_at' => new \DateTime() ]);
            }else{

                $insert = ['empresa_id'=> $request->empresa_id,'ano'=> $request->ano, 'mes'=> $request->mes, 'arl_meta' => $request->resp ,'created_at' => new \DateTime()];
                DB::table('planeacion_financiera')->insert($insert);
            }

            return ['code' => 200, 'message' => 'dato guardado correctamente' ];

        }

        if($request->tipo == 'general'){
            if($planeacion){

                DB::table('planeacion_financiera')
                    ->where($filtro)
                    ->update(['general_meta' => $request->resp, 'updated_at' => new \DateTime() ]);
            }else{

                $insert = ['empresa_id'=> $request->empresa_id,'ano'=> $request->ano, 'mes'=> $request->mes, 'general_meta' => $request->resp ,'created_at' => new \DateTime()];
                DB::table('planeacion_financiera')->insert($insert);
            }

            return ['code' => 200, 'message' => 'dato guardado correctamente' ];

        }

        if($request->tipo == 'ingreso'){
            if($planeacion){

                DB::table('planeacion_financiera')
                    ->where($filtro)
                    ->update(['in_meta' => $request->resp, 'updated_at' => new \DateTime() ]);
            }else{

                $insert = ['empresa_id'=> $request->empresa_id,'ano'=> $request->ano, 'mes'=> $request->mes, 'in_meta' => $request->resp ,'created_at' => new \DateTime()];
                DB::table('planeacion_financiera')->insert($insert);
            }

            return ['code' => 200, 'message' => 'dato guardado correctamente' ];

        }

        if($request->tipo == 'costo'){
            if($planeacion){
                DB::table('planeacion_financiera')
                    ->where($filtro)
                    ->update(['out_meta' => $request->resp, 'updated_at' => new \DateTime() ]);
            }else{
                $insert = ['empresa_id'=> $request->empresa_id,'ano'=> $request->ano, 'mes', $request->mes, 'out_meta' => $request->resp ,'created_at' => new \DateTime()];
                DB::table('planeacion_financiera')->insert($insert);
            }

            return ['code' => 200, 'message' => 'dato guardado correctamente' ];
        }

    }

    function UltimoDia($anho,$mes){
        if (((fmod($anho,4)==0) and (fmod($anho,100)!=0)) or (fmod($anho,400)==0)) {
            $dias_febrero = 29;
        } else {
            $dias_febrero = 28;
        }
        switch($mes) {
            case 'Enero': return 31; break;
            case 'Febrero': return $dias_febrero; break;
            case 'Marzo': return 31; break;
            case 'Abril': return 30; break;
            case 'Mayo': return 31; break;
            case 'Junio': return 30; break;
            case 'Julio': return 31; break;
            case 'Agosto': return 31; break;
            case 'Septiembre': return 30; break;
            case 'Octubre': return 31; break;
            case 'Noviembre': return 30; break;
            case 'Diciembre': return 31; break;
        }
    }

    public function formatoDia($dia){
        switch($dia) {
            case 1: return '01'; break;
            case 2: return '02'; break;
            case 3: return '03'; break;
            case 4: return '04'; break;
            case 5: return '05'; break;
            case 6: return '06'; break;
            case 7: return '07'; break;
            case 8: return '08'; break;
            case 9: return '09'; break;
            default: return $dia;
        }
    }

    public function MesStringToNumber($mes){
        switch($mes) {
            case 'Enero': return '01'; break;
            case 'Febrero': return '02'; break;
            case 'Marzo': return '03'; break;
            case 'Abril': return '04'; break;
            case 'Mayo': return '05'; break;
            case 'Junio': return '06'; break;
            case 'Julio': return '07'; break;
            case 'Agosto': return '08'; break;
            case 'Septiembre': return '09'; break;
            case 'Octubre': return 10; break;
            case 'Noviembre': return 11; break;
            case 'Diciembre': return 12; break;
        }
    }

    public function convierteMesNum($mes){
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
}
