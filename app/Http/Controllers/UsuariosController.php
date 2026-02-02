<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class UsuariosController extends Controller
{
    public function index(){
        $config = [];
        $config['menu'] = 'usuario';
        $config['submenu'] = 'usuario';
        return view('usuario.list', $config);
    }

    public function add(){
        $config = [];
        $config['menu'] = 'usuario';
        $config['submenu'] = 'usuario';
        return view('usuario.form', $config);
    }

    public function info($id){
        $config = [];
        $config['menu'] = 'usuario';
        $config['submenu'] = 'usuario';
        $config['usuarioId'] = $id;

        return view('usuario.formEdit', $config);
    }
}
