@extends('template_admin')

@section('content')
    <div class="wrapper">
        @extends('menu')
    
        @extends('sidebar')
        <div class="content-wrapper" ng-controller="proveedoresInfoCtrl" ng-init="catalogos({{ $id }})">
            <section class="content-header">
                <div class="container-fluid">
                  <div class="row mb-2">
                    <div class="col-sm-6">
                      <h1>Detalle proveedor</h1>
                    </div>
                    <div class="col-sm-6">
                      <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="#">Dashboard</a></li>
                        <li class="breadcrumb-item ">Proveedores</li>
                        <li class="breadcrumb-item active">Detalle proveedor</li>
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
                                    <div class="col-6 col-sm-3 col-md-3 col-lg-3 col-xl-4">
                                        <div class="form-group">
                                            <label>Nombre proveedor</label>
                                            <input type="text" class="form-control" placeholder="Nombre proveedor" ng-model="input.nombre">
                                        </div>
                                    </div>

                                    <div class="col-6 col-sm-3 col-md-3 col-lg-3 col-xl-4">
                                        <div class="form-group">
                                            <label>Tipo persona</label>
                                            <select class="form-control" id="exampleFormControlSelect1" ng-model="input.tipoPersona">
                                                <option value=""> Selecciona tipo de persona</option>
                                                <option ng-repeat="row in personas" value="{[{row.id}]}"> {[{row.nombre}]} </option>
                                            </select>
                                        </div>
                                    </div>

                                    <div class="col-6 col-sm-3 col-md-3 col-lg-3 col-xl-4">
                                        <div class="form-group">
                                            <label>Nit o C.C.</label>
                                            <input type="text" class="form-control" placeholder="Nit o C.C." ng-model="input.nit">
                                        </div>
                                    </div>

                                    <div class="col-6 col-sm-3 col-md-3 col-lg-3 col-xl-4">
                                        <div class="form-group">
                                            <label>Teléfono fijo / cel</label>
                                            <input type="text" class="form-control" placeholder="ej. 9888776678" ng-model="input.telefono">
                                        </div>
                                    </div>

                                    <div class="col-6 col-sm-3 col-md-3 col-lg-3 col-xl-4">
                                        <div class="form-group">
                                            <label> Contacto </label>
                                            <input type="text" class="form-control" placeholder="contacto" ng-model="input.contacto">
                                        </div>
                                    </div>
                                

                                
                                    <div class="col-6 col-sm-3 col-md-3 col-lg-3 col-xl-4">
                                        <div class="form-group">
                                            <label> Ciudad </label>
                                            <input type="text" class="form-control" placeholder="Ciudad" ng-model="input.ciudad">
                                        </div>
                                    </div>

                                    <div class="col-6 col-sm-3 col-md-3 col-lg-3 col-xl-4">
                                        <div class="form-group">
                                            <label> Correo electrónico </label>
                                            <input type="text" class="form-control" placeholder="Correo electrónico" ng-model="input.correo">
                                        </div>
                                    </div>

                                    <div class="col-6 col-sm-3 col-md-3 col-lg-3 col-xl-4">
                                        <div class="form-group">
                                            <label> Direción </label>
                                            <input type="text" class="form-control" placeholder="Dirección" ng-model="input.direccion">
                                        </div>
                                    </div>

                                    <div class="col-6 col-sm-3 col-md-3 col-lg-3 col-xl-4">
                                        <div class="form-group">
                                            <label>Actividad</label>
                                            <select class="form-control" id="exampleFormControlSelect1" ng-model="input.actividad">
                                                <option value="">Selecciona actividad</option>
                                                <option ng-repeat="row in actividades" value="{[{row.id}]}"> {[{row.nombre}]} </option>
                                            </select>
                                        </div>
                                    </div>

                                    <div class="col-6 col-sm-3 col-md-3 col-lg-3 col-xl-4">
                                        <div class="form-group">
                                            
                                            <label>Profesional</label>
                                            <select class="form-control" id="exampleFormControlSelect1" ng-model="input.Profesional" ng-model="input.Profesional">
                                                <option value=""> Selecciona tipo de persona</option>
                                                <option ng-repeat="row in profesionales" value="{[{row.id}]}"> {[{row.nombre}]} </option>
                                            </select>
                                        </div>
                                    </div>

                                    
                                </div>


                                <div class="row">
                                    <div class="col-12 col-sm-12 col-md-12 col-lg-12 col-xl-12">
                                        <a class="pull-left" href="{{ url('proveedores') }}" style='cursor: pointer;'> <i class="fa fa-arrow-left"></i> Regresar a proveedores</a>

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