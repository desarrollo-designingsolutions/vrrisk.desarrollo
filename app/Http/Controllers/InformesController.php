<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ControlFinanciero;
use App\Models\EmpresasFinanciero;
use App\Models\ClientesProveedores;
use App\Models\Proveedores;
use App\Models\SubCategorias;
use Illuminate\Support\Facades\DB;

class InformesController extends Controller
{
    public function Generales(){
        $config = [];
        $config['menu'] = 'informes';
        $config['submenu'] = 'general';
        //print_r($config);exit;
        $years = ControlFinanciero::select('ano')->distinct()->get();
        $config['years'] = count($years) > 0 ? $years : ["ano" => date("Y")];
        $config['empresas'] = EmpresasFinanciero::all();

        return view('Informes.General', $config);
    }
    public function CentroCosto(){
        $config = [];
        $config['menu'] = 'informes';
        $config['submenu'] = 'centroCostos';
        $years = ControlFinanciero::select('ano')->distinct()->get();
        $config['years'] = count($years) > 0 ? $years : ["ano" => date("Y")];
        $config['empresas'] = EmpresasFinanciero::all();

        return view('Informes.CentroCosto', $config);
    }
    public function Clientes(){
        $config = [];
        $config['menu'] = 'informes';
        $config['submenu'] = 'clientes';
        $years = ControlFinanciero::select('ano')->distinct()->get();
        $config['years'] = count($years) > 0 ? $years : ["ano" => date("Y")];
        $config['empresas'] = EmpresasFinanciero::all();
        $config['clientes'] = Proveedores::all();
        return view('Informes.Cliente', $config);
    }
    public function ResultadoDia(){
        $config = [];
        $config['menu'] = 'informe_especifico';
        $config['submenu'] = 'resultado_dia';
        $years = ControlFinanciero::select('ano')->distinct()->get();
        $config['years'] = count($years) > 0 ? $years : ["ano" => date("Y")];
        $config['empresas'] = EmpresasFinanciero::all();
        return view('Informes.resultadoDia', $config);
    }
    public function CuentasPagar(){
        $config = [];
        $config['menu'] = 'informe_especifico';
        $config['submenu'] = 'cuenta_pagar_recibir';
        $years = ControlFinanciero::select('ano')->distinct()->get();
        $config['years'] = count($years) > 0 ? $years : ["ano" => date("Y")];
        $config['empresas'] = EmpresasFinanciero::all();
        return view('Informes.PagosRecibir', $config);
    }
    public function FormasPago(){
        $config = [];
        $config['menu'] = 'informe_especifico';
        $config['submenu'] = 'forma_pago';
        $years = ControlFinanciero::select('ano')->distinct()->get();
        $config['years'] = count($years) > 0 ? $years : ["ano" => date("Y")];
        $config['empresas'] = EmpresasFinanciero::all();
        return view('Informes.formaPago', $config);
    }

    public function PlaneacionFinanciera(){

        $config = [];
        $config['menu'] = 'informe_especifico';
        $config['submenu'] = 'planeacion';
        $years = ControlFinanciero::select('ano')->distinct()->get();
        $config['years'] = count($years) > 0 ? $years : ["ano" => date("Y")];
        $config['empresas'] = EmpresasFinanciero::all();
        $config['meses'][] = ['id'=>1, 'nombre'=>'Enero'];
        $config['meses'][] = ['id'=>2, 'nombre'=>'Febrero'];
        $config['meses'][] = ['id'=>3, 'nombre'=>'Marzo'];
        $config['meses'][] = ['id'=>4, 'nombre'=>'Abril'];
        $config['meses'][] = ['id'=>5, 'nombre'=>'Mayo'];
        $config['meses'][] = ['id'=>6, 'nombre'=>'Junio'];
        $config['meses'][] = ['id'=>7, 'nombre'=>'Julio'];
        $config['meses'][] = ['id'=>8, 'nombre'=>'Agosto'];
        $config['meses'][] = ['id'=>9, 'nombre'=>'Septiembre'];
        $config['meses'][] = ['id'=>10, 'nombre'=>'Octubre'];
        $config['meses'][] = ['id'=>11, 'nombre'=>'Noviembre'];
        $config['meses'][] = ['id'=>12, 'nombre'=>'Diciembre'] ;

        $planeacion_conf = [];
        $config['empresa_id'] = '';
        $config['ano_id'] = '';
        if(isset($_GET['empresa_id']) and isset($_GET['ano']) ){
            $config['empresa_id'] = $_GET['empresa_id'];
            $config['ano_id'] = $_GET['ano'];
            $planeacion_conf = $this->GernReportPlaneacion($_GET, $config['meses']);
            //print_r($planeacion_conf);exit;

        }

        $config['reporte'] = $planeacion_conf;
        return view('Informes.Planeacion', $config);
    }

    public function GernReportPlaneacion($params, $meses){
        $empresa_id = $params['empresa_id'];
        $ano = $params['ano'];
        $config = [];
        $config['meses'] = $meses;

        $costos = 0;
        $ingresos = 0;
        $planeacion_conf = [];
        //, '% de diferencia realizado'
        $arrayObjetivos = ['Ingreso arl meta', 'Ingreso generales meta', 'Ingreso meta', 'Ingresos ARL', 'Ingresos Generales' ,'Ingresos Totales','% de diferencia', 'Costos / Gastos Meta', 'Costos / Gastos Realizados', '% de diferencia costos', 'Objetivo resultado', 'Realizado'];
        foreach($arrayObjetivos as $objetivo){
            $tmp = [];
            $tmp['totalNumber'] = 0;

            if($objetivo == 'Ingreso arl meta'){
                $tmp['objetivo'] = $objetivo;
                $tmp['detail'] = [];
                $tmp['totalNumber'] = 0;
                foreach($config['meses'] as $mes){
                    $filtra = ['mes' => $mes['nombre'], 'ano' => $ano, "empresa_id" => $empresa_id];
                    $planeacion = DB::table('planeacion_financiera')->where($filtra)->first();
                    $resp['ARL_META'] = (isset($planeacion->arl_meta))?$planeacion->arl_meta:0;
                    $tmp['totalNumber'] += $resp['ARL_META'];
                    $tmp['detail'][]= ['mes' => $mes['nombre'],
                                        'db_value' =>  ($resp['ARL_META']),
                                        'value_row' => "<input type='text' >"];
                }
            }

            if($objetivo == 'Ingreso generales meta'){
                $tmp['objetivo'] = $objetivo;
                $tmp['detail'] = [];
                $tmp['totalNumber'] = 0;
                foreach($config['meses'] as $mes){
                    $filtra = ['mes' => $mes['nombre'], 'ano' => $ano, "empresa_id" => $empresa_id];
                    $planeacion = DB::table('planeacion_financiera')->where($filtra)->first();
                    $resp['GENERAL_META'] = (isset($planeacion->general_meta))?$planeacion->general_meta:0;
                    $tmp['totalNumber'] += $resp['GENERAL_META'];
                    $tmp['detail'][]= ['mes' => $mes['nombre'],
                                        'db_value' =>  ($resp['GENERAL_META']),
                                        'value_row' => "<input type='text' >"];
                }
            }

            if($objetivo == 'Ingreso meta'){
                $tmp['objetivo'] = $objetivo;
                $tmp['detail'] = [];
                $tmp['totalNumber'] = 0;
                foreach($config['meses'] as $mes){
                    $filtra = ['mes' => $mes['nombre'], 'ano' => $ano, "empresa_id" => $empresa_id];
                    $planeacion = DB::table('planeacion_financiera')->where($filtra)->first();
                    $resp['ARLSUM_META'] = (isset($planeacion->arl_meta))?$planeacion->arl_meta:0;
                    $resp['GENSUM_META'] = (isset($planeacion->general_meta))?$planeacion->general_meta:0;
                    $resp['INGRESO_META'] = (isset($planeacion->in_meta))?$planeacion->in_meta:0;
                    $tmp['totalNumber'] += $resp['INGRESO_META'];
                    $tmp['detail'][]= ['mes' => $mes['nombre'],
                                        'db_value' =>  ($resp['ARLSUM_META'] + $resp['GENSUM_META']),
                                        'value_row' => "<input type='text' >"];
                }
            }

            if($objetivo == 'Ingresos ARL'){
                $tmp['objetivo'] = $objetivo;
                $tmp['detail'] = [];
                foreach($config['meses'] as $mes){
                    $fecha_busqueda = $ano."-".$this->convierteMesNum($mes['nombre']);

                    $sqlIngreso = "select  sum(valor) ingreso from control_financiero  ";
                    $sqlIngreso .= " where status != 'eliminada' and  subcategoria_id in (select id from subcategorias where  categoria_id = 1) and subcategoria_item_id IN (SELECT id from subcategoria_items where nombre = 'ARL') and empresas_financiero_id = ? and mes = ? and ano = ? ";
                    //$sqlIngreso .= "and fecha_pago like '%".$fecha_busqueda."%'";
                    $INGRESOS = DB::select($sqlIngreso,[$empresa_id, $mes['nombre'], $ano]);
                    $resp['INGRESOS'] = 0;
                    if($INGRESOS){
                        $resp['INGRESOS'] = intval($INGRESOS[0]->ingreso) ;
                    }
                    $tmp['totalNumber'] += $resp['INGRESOS'];
                    $tmp['detail'][]= ['mes' => $mes['nombre'],
                                        'value_row' => ($resp['INGRESOS']) ];
                }
            }

            if($objetivo == 'Ingresos Generales'){
                $tmp['objetivo'] = $objetivo;
                $tmp['detail'] = [];
                foreach($config['meses'] as $mes){
                    $fecha_busqueda = $ano."-".$this->convierteMesNum($mes['nombre']);

                    $sqlIngreso = "select  sum(valor) ingreso from control_financiero  ";
                    $sqlIngreso .= " where status != 'eliminada' and  subcategoria_id in (select id from subcategorias where  categoria_id = 1) and subcategoria_item_id IN (SELECT id from subcategoria_items where nombre = 'Seguros generales') and empresas_financiero_id = ? and mes = ? and ano = ? ";
                    //$sqlIngreso .= "and fecha_pago like '%".$fecha_busqueda."%'";
                    $INGRESOS = DB::select($sqlIngreso,[$empresa_id, $mes['nombre'], $ano]);
                    $resp['INGRESOS'] = 0;
                    if($INGRESOS){
                        $resp['INGRESOS'] = intval($INGRESOS[0]->ingreso) ;
                    }
                    $tmp['totalNumber'] += $resp['INGRESOS'];
                    $tmp['detail'][]= ['mes' => $mes['nombre'],
                                        'value_row' => ($resp['INGRESOS']) ];
                }
            }

            if($objetivo == 'Ingresos Totales'){
                $tmp['objetivo'] = $objetivo;
                $tmp['detail'] = [];
                foreach($config['meses'] as $mes){
                    $fecha_busqueda = $ano."-".$this->convierteMesNum($mes['nombre']);

                    $sqlIngreso = "select  sum(valor) ingreso from control_financiero  ";
                    $sqlIngreso .= " where status != 'eliminada' and  subcategoria_id in (select id from subcategorias where  categoria_id = 1) and empresas_financiero_id = ? and mes = ? and ano = ? ";
                    //$sqlIngreso .= "and fecha_pago like '%".$fecha_busqueda."%'";
                    $INGRESOS = DB::select($sqlIngreso,[$empresa_id, $mes['nombre'], $ano]);
                    $resp['INGRESOS'] = 0;
                    if($INGRESOS){
                        $resp['INGRESOS'] = intval($INGRESOS[0]->ingreso) ;
                    }
                    $tmp['totalNumber'] += $resp['INGRESOS'];
                    $tmp['detail'][] = ['mes' => $mes['nombre'],
                                        'value_row' => ($resp['INGRESOS']) ];
                }
            }

            if($objetivo == '% de diferencia'){
                $tmp['objetivo'] = $objetivo;
                $tmp['detail'] = [];
                $indx = 0;
                foreach($config['meses'] as $mes){
                    $INGRESO_META = $planeacion_conf[2]['detail'][$indx]['db_value'] ;
                    $INGRESO = $planeacion_conf[5]['detail'][$indx]['value_row'] ;

                    $INGRESO_DIFF = $INGRESO - $INGRESO_META;
                    $resp['INGRESO_PORCENT_DIFF'] = 0;
                    if($INGRESO_META > 0){
                        $resp['INGRESO_PORCENT_DIFF'] = ($INGRESO_DIFF * 100) / $INGRESO_META;
                    }

                    $tmp['totalNumber'] += $resp['INGRESO_PORCENT_DIFF'];
                    $tmp['detail'][]= ['mes' => $mes['nombre'],
                                        'value_row' => ($resp['INGRESO_PORCENT_DIFF']) ];

                    $indx += 1;
                }
            }

            if($objetivo == 'Costos / Gastos Meta'){
                $tmp['objetivo'] = $objetivo;
                $tmp['detail'] = [];
                foreach($config['meses'] as $mes){
                    $filtra = ['mes' => $mes['nombre'], 'ano' => $ano, "empresa_id" => $empresa_id];
                    $planeacion = DB::table('planeacion_financiera')->where($filtra)->first();
                    $resp['COSTO_META'] = (isset($planeacion->out_meta))?$planeacion->out_meta:0;
                    $tmp['totalNumber'] += $resp['COSTO_META'];
                    $tmp['detail'][]= ['mes' => $mes['nombre'],
                                        'db_value' =>  ($resp['COSTO_META']),
                                        'value_row' => "<input type='text' >"];
                }
            }

            if($objetivo == 'Costos / Gastos Realizados'){
                $tmp['objetivo'] = $objetivo;
                $tmp['detail'] = [];
                foreach($config['meses'] as $mes){
                    $sqlCostos = "select sum(valor) costos from control_financiero  where status != 'eliminada' and  subcategoria_id in (select id from subcategorias where  categoria_id = 2) and empresas_financiero_id = ? and mes = ? and ano = ? ";
                    $datosCostos = DB::select($sqlCostos, [$empresa_id, $mes['nombre'], $ano]);
                    $resp['COSTOS'] = 0;
                    if($datosCostos){
                        $resp['COSTOS'] = round($datosCostos[0]->costos);
                    }
                    $tmp['totalNumber'] += $resp['COSTOS'];
                    $tmp['detail'][]= ['mes' => $mes['nombre'],
                                        'value_row' => ($resp['COSTOS']) ];
                }
            }

            if($objetivo == '% de diferencia costos'){
                $tmp['objetivo'] = $objetivo;
                $tmp['detail'] = [];
                $indx = 0;
                foreach($config['meses'] as $mes){
                    $COSTOS_META = $planeacion_conf[7]['detail'][$indx]['db_value'] ;
                    $COSTOS = $planeacion_conf[8]['detail'][$indx]['value_row'] ;

                    $COSTOS_DIFF = $COSTOS - $COSTOS_META;

                    $resp['COSTOS_PORCENT_DIFF'] = 0;
                    if($COSTOS_META  > 0){
                        if($COSTOS_DIFF > 0){
                            $resp['COSTOS_PORCENT_DIFF'] = round(($COSTOS_DIFF * -100) / $COSTOS_META);
                        }else{
                            $resp['COSTOS_PORCENT_DIFF'] = round(($COSTOS_DIFF * 100) / $COSTOS_META);
                        }
                    }

                    $tmp['totalNumber'] += $resp['COSTOS_PORCENT_DIFF'];
                    $tmp['detail'][]= ['mes' => $mes['nombre'],
                                        'value_row' => ($resp['COSTOS_PORCENT_DIFF']) ];

                    $indx += 1;
                }
            }

            if($objetivo == 'Objetivo resultado'){
                $tmp['objetivo'] = $objetivo;
                $tmp['detail'] = [];
                $indx = 0;
                foreach($config['meses'] as $mes){
                    $INGRESO_META = $planeacion_conf[2]['detail'][$indx]['db_value'] ;
                    $COSTOS_META = $planeacion_conf[7]['detail'][$indx]['db_value'] ;


                    $DIFF_RESULTADO = $INGRESO_META - $COSTOS_META;


                    $resp['RESULTADO_PORCENT_DIFF'] = 0;
                    $tmp['totalNumber'] += $DIFF_RESULTADO;
                    $tmp['detail'][]= ['mes' => $mes['nombre'],
                                        'value_row' => $DIFF_RESULTADO ];

                    $indx += 1;
                }
            }

            if($objetivo == 'Realizado'){
                $tmp['objetivo'] = $objetivo;
                $tmp['detail'] = [];
                $indx = 0;
                foreach($config['meses'] as $mes){

                    $INGRESO = $planeacion_conf[5]['detail'][$indx]['value_row'] ;
                    $COSTOS = $planeacion_conf[8]['detail'][$indx]['value_row'] ;

                    $DIFF_REALIZADO = $INGRESO - $COSTOS;
                    $tmp['totalNumber'] += $DIFF_REALIZADO;
                    $tmp['detail'][]= ['mes' => $mes['nombre'],
                                        'value_row' => $DIFF_REALIZADO ];

                    $indx += 1;
                }
            }
/*
            if($objetivo == '% de diferencia realizado'){
                $tmp['detail'] = [];
            }*/

            $planeacion_conf[] = $tmp;
        }// fin foreach objetivos

        return $planeacion_conf;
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
