<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\Response;
use App\Models\ControlFinanciero;
use App\Models\EmpresasFinanciero;
use DateTime;

 
class ControlFinancieroController extends Controller
{
    //
    public function cuentas(){
        $config = [];
        $config['menu'] = 'control';
        $config['submenu'] = 'cuentas';
        return view('controlFinanciero.cuentas', $config);
    }

    public function CuentasClientes(){
        $config = [];
        $config['menu'] = 'control';
        $config['submenu'] = 'clientes';
        return view('controlFinanciero.clientes', $config);
    }

    public function CuentasRegistros(){
        
        $config = [];
        $years = ControlFinanciero::select('ano')->distinct()->get();
        $config['years'] = count($years) > 0 ? $years : ["ano" => date("Y")];

        $config['empresas'] = EmpresasFinanciero::all();
                
        $config['menu'] = 'control';
        $config['submenu'] = 'registroMensual';
        return view('controlFinanciero.registros', $config);
    }

    public function CuentasFormRegistro($estado = null, $id =null){
        $config = [];
        $config['menu'] = 'control';
        $config['submenu'] = 'registroMensual';
        $years = ControlFinanciero::select('ano')->distinct()->get();
        $config['years'] = count($years) > 0 ? $years : ["ano" => date("Y")];
        $config['estatus'] = $estado;
        $config['id'] = (isset($id))?$id:0;
        return view('controlFinanciero.nuevoRegistros', $config);
    }

    public function planteamientos(){
        $config = [];
        

        $config['menu'] = 'control';
        $config['submenu'] = 'registroMensual';
        
        $years = ControlFinanciero::select('ano')->distinct()->get();
        $config['years'] = count($years) > 0 ? $years : ["ano" => date("Y")];
        $config['empresas'] = EmpresasFinanciero::all();
        $config['id'] = (isset($id))?$id:0;
        return view('controlFinanciero.configuracionEmpresas', $config);
    }

    public function CentroCostos(){
        $config = [];

        $config['menu'] = 'control';
        $config['submenu'] = 'centroCostos';
        $config['empresas'] = EmpresasFinanciero::all();
        
        return view('controlFinanciero.centro_costos', $config);
    }
}
