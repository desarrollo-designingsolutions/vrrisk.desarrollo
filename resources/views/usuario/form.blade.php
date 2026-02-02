@extends('template_admin')

@section('content')
    <div class="wrapper" ng-controller="usuariosCreateCtrl" ng-init="roles()">
        @extends('menu')
    
        @extends('sidebar')
        <div class="content-wrapper">
            <section class="content-header">
                <div class="container-fluid">
                  <div class="row mb-2">
                    <div class="col-sm-6">
                      <h1>Usuarios</h1>
                    </div>
                    <div class="col-sm-6">
                      <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="#">Dashboard</a></li>
                        <li class="breadcrumb-item ">Usuarios</li>
                        <li class="breadcrumb-item active">Nuevo usuario</li>
                      </ol>
                    </div>
                  </div>
                </div><!-- /.container-fluid -->
            </section>

            <!-- Main content -->
            <section class="content">
              <div class="container-fluid">
                  <div class="card">
                      <div class="card-body">
                          <form >
                              <div class="row">
                                  <div class="col-sm-6">
                                      <div class="form-group">
                                          <label>Nombre</label>
                                          <input type="text" class="form-control" placeholder="Nombre" ng-model="input.nombre">
                                        </div>
                                  </div>

                                  <div class="col-sm-6">
                                      <div class="form-group">
                                          <label>Apellido</label>
                                          <input type="text" class="form-control" placeholder="Apellido" ng-model="input.apellido">
                                        </div>
                                  </div>

                              </div>

                              <div class="row">
                                  <div class="col-sm-6">
                                      <div class="form-group">
                                          <label>Email</label>
                                          <input type="text" class="form-control" placeholder="Email" ng-model="input.email">
                                        </div>
                                  </div>

                                  <div class="col-sm-6">
                                      <div class="form-group">
                                          <label>Rol</label>
                                          <select class="form-control" id="" ng-model="input.rol">
                                            <option value=""> Selecciona rol</option>
                                            <option ng-repeat="item in listaRoles" value="{[{item.id}]}"> {[{item.nombre}]}</option>
                                          </select>
                                          
                                        </div>
                                  </div>
                              </div>

                              <div class="row">
                                <div class="col-sm-6">
                                    <div class="form-group">
                                        <label>Contraseña</label>
                                        <input type="text" class="form-control" placeholder="Contraseña" ng-model="input.password">
                                      </div>
                                </div>

                                <div class="col-sm-6">
                                    <div class="form-group">
                                        <label>Confirmar contraseña</label>
                                        <input type="text" class="form-control" placeholder="Confirmar contraseña" ng-model="input.cpassword">
                                      </div>
                                </div>
                            </div>

                              <div class="row">
                                  <div class="col-12 col-sm-12 col-md-12 col-lg-12 col-xl-12">
                                      <a class="pull-left" href="{{ url('usuarios') }}" style='cursor: pointer;'> <i class="fa fa-arrow-left"></i> Regresar a usuarios</a>

                                      <a class="btn btn-primary pull-right" ng-click="save()">Guardar</a>
                                  </div>
                              </div>

                          </form>
                      </div>
                  </div>
                
                <!-- /.row -->
              </div><!-- /.container-fluid -->
            </section>
            <!-- /.content -->

        </div>
    </div>
@endsection