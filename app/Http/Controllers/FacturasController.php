<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class FacturasController extends Controller
{
    public function index(){
        $config = [];
        $config['menu'] = 'facturas';
        $config['submenu'] = 'lista-facturas';
        return view('Facturas.list', $config);
    }

    public function add(){
        $config = [];
        $config['menu'] = 'facturas';
        $config['submenu'] = 'nuevo-factura';
        return view('Facturas.form', $config);
    }

    public function detalle($id){
        $config = [];
        $config['menu'] = 'facturas';
        $config['submenu'] = 'nuevo-factura';
        $config['id'] = $id;
        return view('Facturas.formInfo', $config);
    }
}
