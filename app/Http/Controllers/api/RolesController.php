<?php

namespace App\Http\Controllers\api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Usuarios;
use App\Models\Roles;

class RolesController extends Controller
{
    //

    public function create(){ }

    public function edit(){ }

    public function lista(Request $request){ 
        $token = $request->bearerToken();

        $infoUsuario = Usuarios::where('token_web' ,$token)->first();
        if(!$infoUsuario){
            return ['code' => 405, 'message' => 'Session expirada'];
        }

        return ['code' => 200, 'data' => Roles::all() ];
    }
}
