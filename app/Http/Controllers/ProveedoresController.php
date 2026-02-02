<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ProveedoresController extends Controller
{
    public function index(){
        $config = [];
        $config['menu'] = 'proveedor';
        $config['submenu'] = 'lista-proveedor';
        return view('Proveedores.list', $config);
    }

    public function add(){
        $config = [];
        $config['menu'] = 'proveedor';
        $config['submenu'] = 'nuevo-proveedor';
        return view('Proveedores.form', $config);
    }

    public function info($id){
        $config = [];
        $config['menu'] = 'proveedor';
        $config['submenu'] = 'nuevo-proveedor';
        $config['submenu'] = 'nuevo-proveedor';
        $config['id'] = $id;
        return view('Proveedores.formInfo', $config);
        
    }
}
