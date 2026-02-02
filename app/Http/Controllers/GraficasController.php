<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ControlFinanciero;
use App\Models\EmpresasFinanciero;
use App\Models\ClientesProveedores;
use App\Models\Mes;
use App\Models\Proveedores;
use App\Models\SubCategorias;
use Illuminate\Support\Facades\DB;

class GraficasController extends Controller
{
    public function Mensual()
    {
        $config = [];
        $config['menu'] = 'graficas';
        $config['submenu'] = 'mensual';
        $years = ControlFinanciero::select('ano')->distinct()->get();
        $config['years'] = count($years) > 0 ? $years : ["ano" => date("Y")];
        $config['mes'] = Mes::all();
        $config['empresas'] = EmpresasFinanciero::all();
        return view('Graficas.graficaMensual', $config);
    }

    public function Anual()
    {
        $config = [];
        $config['menu'] = 'graficas';
        $config['submenu'] = 'anual';
        $years = ControlFinanciero::select('ano')->distinct()->get();
        $config['years'] = count($years) > 0 ? $years : ["ano" => date("Y")];
        $config['empresas'] = EmpresasFinanciero::all();
        return view('Graficas.graficaAnual', $config);
    }
}
