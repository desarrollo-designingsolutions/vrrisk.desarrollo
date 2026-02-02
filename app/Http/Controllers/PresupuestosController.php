<?php

namespace App\Http\Controllers;
use App\Models\Presupuesto;
use App\Exports\PresupuestoExport;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Http\Request;

class PresupuestosController extends Controller
{
    public function index(){
        $config = [];
        $years = Presupuesto::select('ano')->where('ano', '>=', '2023')->where('ano', '!=', '2023 REVISAR')->distinct()->orderBy('ano', 'ASC')->get();
        $config['years'] = count($years) > 0 ? $years : ["ano" => date("Y")];
        $config['menu'] = 'presupuesto';
        $config['submenu'] = 'lista-presupuesto';
        return view('Presupuesto.list', $config);
    }

    public function add(){
        $config = [];
        $config['menu'] = 'presupuesto';
        $config['submenu'] = 'nuevo-presupuesto';
        return view('Presupuesto.form', $config);
    }

    public function info($id){
        $config = [];
        $config['menu'] = 'presupuesto';
        $config['submenu'] = 'nuevo-presupuesto';
        $config['id'] = $id;
        return view('Presupuesto.formInfo', $config);
    }

    public function export(){
        return Excel::download(new PresupuestoExport, 'presupuestos.xlsx');
    }

    public function exportAno($ano){
        return Excel::download(new PresupuestoExport(null,$ano), 'presupuestos.xlsx');
    }

    public function exportMes($mes){
        return Excel::download(new PresupuestoExport($mes), 'presupuestos.xlsx');
    }

    public function exportMesAno($mes,$ano){
        return Excel::download(new PresupuestoExport($mes,$ano), 'presupuestos.xlsx');
    }
}
