@extends('template_admin')

@section('content')
    <div class="wrapper" ng-controller="cuentasCtrl" >
        @extends('menu')

        @extends('sidebar')

        <div class="content-wrapper">
            <section class="content-header">
                <div class="container-fluid">
                  <div class="row mb-2">
                    <div class="col-sm-6">
                      <h1>Cuentas</h1>
                    </div>
                    <div class="col-sm-6">
                      <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="#">Control financiero</a></li>
                        <li class="breadcrumb-item active">Cuentas</li>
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
                                        <a class="btn btn-primary pull-right" ng-click="openForm('new')"><i class="fa fa-plus"></i> Agregar Cuenta </a>
                                    </div>
                                </div>

                                <div class="row" style="margin-top:2em">
                                    <div class="col-12 col-sm-12 col-md-12 col-lg-12 col-xl-12 table-responsive">
                                        <table id="example1" class="table table-bordered table-striped">
                                            <thead>
                                            <tr>
                                                <th >Categoría</th>
                                                <th>Subcategoría</th>
                                                <th>Cuenta</th>

                                                <th>Acción</th>
                                            </tr>
                                            </thead>
                                            <tbody>
                                            <tr ng-repeat="item in items">
                                                <td>{[{item.categoria_nombre}]}</td>
                                                <td>{[{ item.subcategoria_nombre }]}</td>
                                                <td>{[{item.subcategoria_item_nombre}]}</td>
                                                <td>
                                                    <a ng-click="detalleCuenta(item.id)" class="btn btn-info btn-xs text-center"> <i class="fa fa-eye" title="ver detallde de empresa"></i> Detalle</a>
                                                    <a class="btn btn-danger btn-xs" ng-click="delete(item.id)"><i class="fa fa-trash"></i> Eliminar </a>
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

        <div class="modal fade" id="form_cuentas">
            <div class="modal-dialog modal-lg">
              <div class="modal-content">
                <div class="modal-header">
                  <h4 class="modal-title" ng-show="state === 'new' ">Cuenta nueva</h4>
                  <h4 class="modal-title" ng-show="state === 'edit' ">Edición de cuenta</h4>
                  <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                  </button>
                </div>
                <div class="modal-body">

                  <div class="form-group">
                    <label for="">Categoría</label>
                    <select class="form-control" id="" ng-model="input.categoria_id" ng-change="subcategoria()" >
                      <option value="">Seleccione una categoría</option>
                      <option ng-repeat="cat in categorias" value="{[{ cat.id }]}"  > {[{ cat.nombre }]}</option>
                    </select>
                  </div>

                  <div class="form-group">
                    <label for="">Subcategoría</label>
                    <select class="form-control" id="" ng-model="input.subcategoria_id" >
                      <option value="">Seleccione una subcategoría</option>
                      <option ng-repeat="sub in subcategorias" value="{[{ sub.id }]}" > {[{ sub.nombre }]}</option>
                    </select>
                  </div>

                  <div class="form-group" ng-show="state === 'new' ">
                    <label for="exampleInputEmail1">Nombre</label>
                    <input type="text" class="form-control" placeholder="Nombre de cuenta" ng-model="input.nombre">
                  </div>

                  <div class="form-group" ng-show="state === 'edit' ">
                    <label for="exampleInputEmail1">Nombre</label>
                    <input type="text" class="form-control" placeholder="Nombre de cuenta" ng-model="input.nombre">
                  </div>

                </div>
                <div class="modal-footer justify-content-between">
                  <button type="button" class="btn btn-default" data-dismiss="modal">Cerrar</button>
                  <button type="button" class="btn btn-primary" ng-show="state === 'new' " ng-click="save()">Guardar</button>
                  <button type="button" class="btn btn-primary" ng-show="state === 'edit' " ng-click="update()" >Actualizar</button>

                </div>
              </div>
              <!-- /.modal-content -->
            </div>
            <!-- /.modal-dialog -->
        </div>
        {{-- Formulario en modal para agregar clientes --}}

    </div>
@endsection
