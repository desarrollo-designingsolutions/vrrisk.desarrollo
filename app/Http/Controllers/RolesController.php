<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class RolesController extends Controller
{
    public function index(){
        $config = [];
        $config['menu'] = 'usuario';
        $config['submenu'] = 'roles';
        return view('usuario.list', $config);
    }

    public function add(){
        $config = [];
        $config['menu'] = 'usuario';
        $config['submenu'] = 'roles';
        return view('usuario.form', $config);
    }

    public function editUsuario(){
        
    }
}
