@extends('template_admin')

@section('content')
    <div class="wrapper">
        @extends('menu')

        @extends('sidebar')
        <div class="content-wrapper" ng-controller="usuariosCtrl" ng-init="listaUsuarios()">
            <section class="content-header">
                <div class="container-fluid">
                  <div class="row mb-2">
                    <div class="col-sm-6">
                      <h1>Usuarios</h1>
                    </div>
                    <div class="col-sm-6">
                      <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="#">Dashboard</a></li>
                        <li class="breadcrumb-item active">Usuarios</li>
                      </ol>
                    </div>
                  </div>
                </div><!-- /.container-fluid -->
            </section>

            <section class="content">
                <div class="container-fluid">
                    <div class="row">
                        <div class="col-md-12">
                        <div class="card">

                            <!-- /.card-header -->
                            <div class="card-body">
                                <div class="row" style="display:none">
                                    <div class="col-2 col-sm-2 col-md-2 col-lg-2 col-xl-2">
                                        <input class="form-control" id="search" placeholder="Buscar" >
                                    </div>
                                    <div class="col-2 col-sm-2 col-md-2 col-lg-2 col-xl-2">
                                        <select class="form-control" id="exampleFormControlSelect1">
                                            <option>Role</option>
                                            <option>Email</option>
                                            <option>Name</option>
                                          </select>
                                    </div>

                                    <div class="col-8 col-sm-8 col-md-8 col-lg-8 col-xl-8">
                                        <a class="btn btn-primary"><i class="fa fa-search"></i> Buscar</a>

                                        <a class="btn btn-primary" href="{{ url('usuarios/nuevo-usuario') }}"><i class="fa fa-plus"></i> Add</a>

                                        <a class="btn btn-primary"><i class="fa fa-download"></i> Export</a>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-12 col-sm-12 col-md-12 col-lg-12 col-xl-12">
                                        <a class="btn btn-primary pull-right" href="{{ url('usuarios/nuevo-usuario') }}"><i class="fa fa-plus"></i> Agregar usuario </a>
                                    </div>
                                </div>

                                <div class="row" style="margin-top:2em">
                                    <div class="col-12 col-sm-12 col-md-12 col-lg-12 col-xl-12">
                                        <table id="example1" class="table table-bordered table-striped">
                                            <thead>
                                            <tr>
                                                <th >#</th>
                                                <th>Nombre</th>
                                                <th>Apellido</th>
                                                <th>Email</th>
                                                <th >Rol</th>
                                                <th >Editar</th>
                                                <th>Cambio de contraseña</th>
                                            </tr>
                                            </thead>
                                            <tbody>
                                            <tr ng-repeat="item in lista">
                                                <td>{[{item.id}]}</td>
                                                <td>{[{item.nombre }]}</td>
                                                <td> {[{item.apellido}]} </td>
                                                <td> {[{item.email}]} </td>
                                                <td> Admin </td>
                                                <td>
                                                    <a class="btn btn-primary btn-xs"  href="{{ url('usuarios/detalle/') }}/{[{item.id}]}"><i class="fa fa-pencil"></i> Editar  </a>
                                                    <a class="btn btn-danger btn-xs" ng-click="delete(item.id)"><i class="fa fa-trash"></i> Eliminar </a>
                                                    {{-- <a class="btn btn-warning"><i class="fa fa-pencil"></i> Permisos </a> --}}
                                                </td>

                                                <td>
                                                    <button type="button" class="btn btn-info btn-xs" ng-click="formPassword(item.id)">
                                                        <i class="fa fa-lock"></i>
                                                        Cambiar contraseña</button>
                                                </td>
                                            </tr>

                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                            <!-- /.card-body -->

                        </div>
                        <!-- /.card -->

                        </div>
                    </div>
                </div>
            </section>

            {{-- Cambio contraseña --}}
            <div class="modal fade" id="refreshPassword">
                <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                    <h4 class="modal-title" > Cambio de contraseña</h4>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                    </div>
                    <div class="modal-body">
                        <div class="form-group">
                            <label for="">Nueva contraseña</label>
                            <input type="password" class="form-control" id="" placeholder="Nueva contraseña" ng-model="inputPassword.password">
                        </div>

                        <div class="form-group">
                            <label for="">Confirmar contraseña</label>
                            <input type="password" class="form-control" id="" placeholder="Confirmar contraseña " ng-model="inputPassword.cpassword">
                        </div>

                    </div>
                    <div class="modal-footer justify-content-between">
                        <button type="button" class="btn btn-default" data-dismiss="modal">Cerrar</button>
                        <button type="button" ng-click="actionPassword()" class="btn btn-primary"   >Guardar</button>
                    </div>

                </div>
                <!-- /.modal-content -->
                </div>
            </div>
            {{-- Cambio contraseña --}}
            </div>
    </div>
@endsection
