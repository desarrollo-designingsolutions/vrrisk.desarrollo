@extends('template_admin')

@section('content')
    <div class="wrapper" ng-controller="empresaListaCtrl" ng-init="getLista()">
        @extends('menu')

        @extends('sidebar')

        <div class="content-wrapper">
            <section class="content-header">
                <div class="container-fluid">
                    <div class="row mb-2">
                        <div class="col-sm-6">
                            <h1>Empresas</h1>
                        </div>
                        <div class="col-sm-6">
                            <ol class="breadcrumb float-sm-right">
                                <li class="breadcrumb-item"><a href="#">Dashboard</a></li>
                                <li class="breadcrumb-item active">Empresas</li>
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
                                            <a class="btn btn-primary pull-right" href="{{ url('crear-empresa') }}"><i
                                                    class="fa fa-plus"></i> Agregar empresa </a>
                                        </div>
                                    </div>

                                    <div class="row" style="margin-top:2em">
                                        <div class="col-12 col-sm-12 col-md-12 col-lg-12 col-xl-12 table-responsive">
                                            <table id="example1" class="table table-bordered table-striped">
                                                <thead>
                                                    <tr>
                                                        <th>Empresas</th>
                                                        <th>Nit</th>
                                                        <th>Representante</th>
                                                        <th>Email</th>
                                                        <th>Teléfono</th>
                                                        <th>Acciones</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <tr ng-repeat="item in lista">
                                                        <td>{[{ item.nombre }]}</td>
                                                        <td>{[{item.nit}]}</td>
                                                        <td> {[{item.representante }]} </td>
                                                        <td> {[{item.email}]} </td>
                                                        <td> {[{item.telefono}]} </td>
                                                        <td>
                                                            <a href="{{ url('/empresa/detalle/') }}/{[{ item.id }]}"
                                                                class="btn btn-success text-center"> <i class="fa fa-eye"
                                                                    title="ver detallde de empresa"></i> </a>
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
    </div>
@endsection
