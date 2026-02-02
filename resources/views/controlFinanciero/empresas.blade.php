@extends('template_admin')

@section('content')
    <div class="wrapper" ng-controller="ClientesCtrl" >
        @extends('menu')
    
        @extends('sidebar')

        <div class="content-wrapper">
            <section class="content-header">
                <div class="container-fluid">
                  <div class="row mb-2">
                    <div class="col-sm-6">
                      <h1>Clientes / Proveedores</h1>
                    </div>
                    <div class="col-sm-6">
                      <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="#">Control financiero</a></li>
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
                                        <a class="btn btn-primary pull-right" ng-click="openForm('new')"><i class="fa fa-plus"></i> Agregar cliente </a>
                                    </div>
                                </div>

                                <div class="row" style="margin-top:2em">                                                                    
                                    <div class="col-12 col-sm-12 col-md-12 col-lg-12 col-xl-12 table-responsive">
                                        <table id="example1" class="table table-bordered table-striped">
                                            <thead>
                                            <tr>
                                                <th>Nombre</th>
                                                <th>Teléfono</th>
                                                <th>Correo</th>
                                                <th>Acción</th>
                                            </tr>
                                            </thead>
                                            <tbody>
                                            <tr ng-repeat="item in clientes">
                                                <td>{[{item.nombre}]}</td>
                                                <td>{[{ item.telefono }]}</td>
                                                <td>{[{item.correo}]}</td>
                                                <td> 
                                                    <a ng-click="detalleCliente(item.id)" class="btn btn-info btn-sm text-center"> <i class="fa fa-eye" title="ver detalle de cliente"></i> Detalle</a>                                                        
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

        {{-- Formulario en modal para agregar clientes --}}

        <div class="modal fade" id="formClientes">
            <div class="modal-dialog modal-lg">
              <div class="modal-content">
                <div class="modal-header">
                  <h4 class="modal-title" ng-show="state === 'new' ">Cliente nuevo</h4>
                  <h4 class="modal-title" ng-show="state === 'edit' ">Edición de cliente</h4>
                  <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                  </button>
                </div>
                <div class="modal-body">

                  <div class="form-group" >
                    <label for="exampleInputEmail1">Nombre</label>
                    <input type="text" class="form-control" placeholder="Nombre" ng-model="input.nombre">
                  </div>

              

                </div>
                <div class="modal-footer justify-content-between">
                  <button type="button" class="btn btn-default" data-dismiss="modal">Cerrar</button>
                  <button type="button" ng-click="save()" class="btn btn-primary" ng-show="state === 'new' "  >Guardar</button>
                  <button type="button" ng-click="update()" class="btn btn-primary" ng-show="state === 'edit' " >Actualizar</button>
                  

                </div>
              </div>
              <!-- /.modal-content -->
            </div>
            <!-- /.modal-dialog -->
        </div>
        {{-- Formulario en modal para agregar clientes --}}

    </div>
@endsection