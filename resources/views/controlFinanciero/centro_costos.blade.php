@extends('template_admin')

@section('content')
    <div class="wrapper" ng-controller="CostosCtrl">
        @extends('menu')

        @extends('sidebar')

        <div class="content-wrapper">
            <section class="content-header">
                <div class="container-fluid">
                    <div class="row mb-2">
                        <div class="col-sm-6">
                            <h1>Centro de costos</h1>
                        </div>
                        <div class="col-sm-6">
                            <ol class="breadcrumb float-sm-right">
                                <li class="breadcrumb-item"><a href="#">Control financiero</a></li>
                                <li class="breadcrumb-item active">Centro de costos</li>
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
                                        <h3>Ver centros de costos</h3>
                                        <div class="col-12 col-sm-12 col-md-12 col-lg-12 col-xl-12">
                                            <div class="form-row align-items-center">
                                                <div class="col-sm-3 my-1">
                                                    <label class="sr-only" for="inlineFormInputName">Empresa</label>
                                                    <select class="form-control" id=""
                                                        ng-model="filter.empresa_id">
                                                        <option value="">Selecciona empresa</option>

                                                        @foreach ($empresas as $empresa)
                                                            <option value="{{ $empresa->id }}"> {{ $empresa->nombre }}
                                                            </option>
                                                        @endforeach
                                                    </select>

                                                </div>

                                                <div class="col-auto my-1">
                                                    <button type="submit" class="btn btn-info"
                                                        ng-click="filter()">Filtrar</button>
                                                </div>
                                            </div>

                                        </div>
                                    </div>

                                    <div class="row">
                                        <div class="col-12 col-sm-12 col-md-12 col-lg-12 col-xl-12">
                                            <a class="btn btn-primary pull-right" ng-click="openForm('new')"><i
                                                    class="fa fa-plus"></i> Agregar Centro de costos </a>
                                        </div>
                                    </div>

                                    <div class="row" style="margin-top:2em">
                                        <div class="col-12 col-sm-12 col-md-12 col-lg-12 col-xl-12 table-responsive">
                                            <table id="example1" class="table table-bordered table-striped">
                                                <thead>
                                                    <tr>
                                                        <th>Id</th>
                                                        <th>Nombre</th>
                                                        <th>Acciones</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <tr ng-repeat="item in listaCentros">
                                                        <td>{[{item.id}]}</td>
                                                        <td>{[{ item.nombre }]}</td>
                                                        <td>
                                                            <a ng-click="info(item.id)"
                                                                class="btn btn-info btn-sm text-center"> <i
                                                                    class="fa fa-eye"
                                                                    title="ver detall de centro de costos"></i> Detalle</a>
                                                            <button ng-click="deleteRow(item.id)" class="btn btn-danger ">
                                                                <i class="fa fa-trash" title="Elimnar  de empresa"></i>
                                                                Eliminar </button>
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

        <div class="modal fade" id="form_costos">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <h4 class="modal-title" ng-show="state === 'new' ">Centro de costos nuevo</h4>
                        <h4 class="modal-title" ng-show="state === 'edit' ">Edición de centro de costos</h4>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">

                        <div class="form-group">
                            <label class="sr-only" for="inlineFormInputName">Empresa</label>
                            <select class="form-control" id="" ng-model="input.empresa_id">
                                <option value="">Selecciona empresa</option>

                                @foreach ($empresas as $empresa)
                                    <option value="{{ $empresa->id }}"> {{ $empresa->nombre }} </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="form-group">
                            <label for="exampleInputEmail1">Nombre centro de costos</label>
                            <input type="text" class="form-control" placeholder="Nombre de cuenta"
                                ng-model="input.nombre">
                        </div>

                    </div>
                    <div class="modal-footer justify-content-between">
                        <button type="button" class="btn btn-default" data-dismiss="modal">Cerrar</button>
                        <button type="button" class="btn btn-primary" ng-show="state === 'new' "
                            ng-click="save()">Guardar</button>
                        <button type="button" class="btn btn-primary" ng-show="state === 'edit' "
                            ng-click="update()">Actualizar</button>

                    </div>
                </div>
                <!-- /.modal-content -->
            </div>
            <!-- /.modal-dialog -->
        </div>
        {{-- Formulario en modal para agregar clientes --}}

    </div>
@endsection
