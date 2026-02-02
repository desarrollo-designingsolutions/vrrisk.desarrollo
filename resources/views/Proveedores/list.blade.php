@extends('template_admin')

@section('content')
    <div class="wrapper" ng-controller="proveedoresHomeCtrl" ng-init="lista()">
        @extends('menu')
    
        @extends('sidebar')

        <div class="content-wrapper" >
            

            <section class="content-header">
                <div class="container-fluid">
                  <div class="row mb-2">
                    <div class="col-sm-6">
                      <h1>Proveedores</h1>
                    </div>
                    <div class="col-sm-6">
                      <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="#">Dashboard</a></li>
                        <li class="breadcrumb-item active">Proveedores</li>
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
                                
                              <div class="row">
                                <div class="col-12 col-sm-12 col-md-12 col-lg-12 col-xl-12">
                                    <a class="btn btn-primary pull-right" href="{{ url('nuevo-proveedor') }}"><i class="fa fa-plus"></i> Agregar proveedor </a>
                                </div>
                            </div>

                            <div class="row" style="margin-top:2em">                                                                        
                                <div class="col-12 col-sm-12 col-md-12 col-lg-12 col-xl-12 table-responsive ">
                                    <table id="example1" class="table table-bordered table-striped">
                                            <thead>
                                            <tr>
                                                <th >#</th>
                                                <th>Nit</th>
                                                <th>Proveedor</th>
                                                <th>Teléfono contacto</th>
                                                <th>Correo</th>                                                
                                                <th>Ver</th>
                                            </tr>
                                            </thead>
                                            <tbody>
                                            <tr ng-repeat="item in lista">
                                                <td>{[{ $index + 1 }]}</td>
                                                <td>{[{ item.nit }]}</td>
                                                <td>{[{ item.nombre }]}</td>
                                                <td>
                                                    {[{item.telefono}]}
                                                </td>
                                                <td> {[{item.correo}]} </td>
                                                <td> 
                                                    <a ng-click="muestraDetalle($index)" class="btn btn-success text-center" data-toggle="modal" data-target="#infoProveedor"> <i class="fa fa-eye" title="ver detallde de empresa"></i> </a>                                                        
                                                    <a href="{{ url('proveedor/detalle/') }}/{[{item.id}]}" class="btn btn-primary"> <i class="fa fa-pencil"></i> Editar</a>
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
        </div>
        {{-- modal --}}

        <div class="modal fade" id="infoProveedor" tabindex="-1" role="dialog" aria-labelledby="exampleModalLongTitle" aria-hidden="true">
            <div class="modal-dialog modal-lg" role="document">
              <div class="modal-content">
                <div class="modal-header">
                  <h5 class="modal-title" id="exampleModalLongTitle">Detalle de proveedor {[{ info.nombre }]} </h5>
                  <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                  </button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        
                        <div class="col-6 col-sm-4 col-md-4 col-lg-4 col-xl-4"> <strong> Nombre:</strong> {[{ info.nombre }]} </div>
                        <div class="col-6 col-sm-4 col-md-4 col-lg-4 col-xl-4"> <strong> Nit:</strong> {[{ info.nit }]} </div>
                        <div class="col-6 col-sm-4 col-md-4 col-lg-4 col-xl-4"> <strong> Contacto:</strong> {[{ info.contacto }]} </div>
                        <div class="col-6 col-sm-4 col-md-4 col-lg-4 col-xl-4"> <strong> Correo:</strong> {[{ info.correo }]} </div>
                        <div class="col-6 col-sm-4 col-md-4 col-lg-4 col-xl-4"> <strong> Ciudad:</strong> {[{ info.ciudad }]} </div>                
                        <div class="col-6 col-sm-4 col-md-4 col-lg-4 col-xl-4"> <strong> Dirección:</strong> {[{ info.direccion }]} </div>
                        <div class="col-6 col-sm-4 col-md-4 col-lg-4 col-xl-4"> <strong> Teléfono:</strong> {[{ info.telefono }]} </div>
                        <div class="col-6 col-sm-4 col-md-4 col-lg-4 col-xl-4"> <strong> Profesional:</strong> {[{ info.Profesional }]} </div>
                        <div class="col-6 col-sm-4 col-md-4 col-lg-4 col-xl-4"> <strong> Tipo de persona:</strong> {[{ info.tipo_persona }]} </div>
                    </div>
                </div>
                <div class="modal-footer">
                  <button type="button" class="btn btn-secondary" data-dismiss="modal">Cerrar</button>
                  
                </div>
              </div>
            </div>
          </div>
    </div>
@endsection