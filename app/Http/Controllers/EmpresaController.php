<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\CodigosActividad;
use App\Models\Ciudades;


class EmpresaController extends Controller
{
    public function index(){
        $config = [];
        $config['menu'] = 'empresa';
        $config['submenu'] = 'lista-empresa';
        return view('company.list', $config);
    }

    public function add(){
        $config = [];
        $config['menu'] = 'empresa';
        $config['submenu'] = 'nuevo-empresa';
        $config['codigos'] = CodigosActividad::all();
        $config['ciudades'] = Ciudades::all();
        return view('company.form', $config);
    }

    public function info($id){
        $config = [];
        $config['menu'] = 'empresa';
        $config['submenu'] = 'nuevo-empresa';
        $config['empresaId'] = $id;
        $config['codigos'] = CodigosActividad::all();
        $config['ciudades'] = Ciudades::all();
        return view('company.formEdit', $config);
    }
}
