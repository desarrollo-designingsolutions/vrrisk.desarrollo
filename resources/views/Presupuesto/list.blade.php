@extends('template_admin')

@section('content')
    <div class="wrapper">
        @extends('menu')

        @extends('sidebar')

        <div class="content-wrapper" ng-controller="listaPresupuestoCtrl" ng-init="presupuestos()">
            <section class="content-header">
                <div class="container-fluid">
                    <div class="row mb-2">
                        <div class="col-sm-6">
                            <h1>Presupuestos</h1>
                        </div>
                        <div class="col-sm-6">
                            <ol class="breadcrumb float-sm-right">
                                <li class="breadcrumb-item"><a href="#">Dashboard</a></li>
                                <li class="breadcrumb-item active">Presupuestos</li>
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
                                        <div class="col-12 col-sm-12 col-md-3 col-lg-3 col-xl-3">
                                            <label for="inlineFormInputName">Mes</label>
                                            <select class="form-control" id="" ng-model="filter.mes">
                                                <option value="">Selecciona mes</option>
                                                <option value="Enero"> Enero </option>
                                                <option value="Febrero"> Febrero </option>
                                                <option value="Marzo"> Marzo </option>
                                                <option value="Abril"> Abril </option>
                                                <option value="Mayo"> Mayo </option>
                                                <option value="Junio"> Junio </option>
                                                <option value="Julio"> Julio </option>
                                                <option value="Agosto"> Agosto </option>
                                                <option value="Septiembre"> Septiembre </option>
                                                <option value="Octubre"> Octubre </option>
                                                <option value="Noviembre"> Noviembre </option>
                                                <option value="Diciembre"> Diciembre </option>
                                            </select>
                                        </div>
                                        <div class="col-12 col-sm-12 col-md-2 col-lg-2 col-xl-3">
                                            <label for="inlineFormInputName">Año</label>
                                            <select class="form-control" id="" ng-model="filter.ano">
                                                <option value="">Selecciona año</option>
                                                @foreach ($years as $year)
                                                <option value="{{ $year->ano }}"> {{ $year->ano }} </option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="col-12 col-sm-12 col-md-2 col-lg-2 col-xl-2">
                                            <a class="btn btn-success" style="width: 100%;margin-top: 2rem"
                                                ng-click="export()"><i class="fa fa-file-excel-o"></i> Exportar</a>
                                        </div>
                                        <div class="col-12 col-sm-12 col-md-2 col-lg-2 col-xl-2">
                                            <a class="btn btn-primary" style="width: 100%;margin-top: 2rem"
                                                ng-click="presupuestos()"><i class="fa fa-search"></i> Buscar </a>
                                        </div>
                                        <div class="col-12 col-sm-12 col-md-3 col-lg-3 col-xl-2">
                                            <a class="btn btn-primary" style="width: 100%;margin-top: 2rem"
                                                href="{{ url('nuevo-presupuesto') }}"><i class="fa fa-plus"></i> Agregar
                                                presupuesto </a>
                                        </div>
                                    </div>

                                    <div class="row" style="margin-top:2em">
                                        <div class="col-12 col-sm-12 col-md-12 col-lg-12 col-xl-12 table-responsive ">
                                            <table id="example1" class="table table-bordered table-striped">
                                                <thead>
                                                    <tr>
                                                        <th>#</th>
                                                        <th>Empresa</th>
                                                        <th>Año</th>
                                                        <th>Mes</th>
                                                        <th>Aporte</th>
                                                        <th>Acciones</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <tr ng-repeat="row in lista">
                                                        <td>{[{ $index + 1 }]}</td>
                                                        <td>{[{row.nombre}]}</td>
                                                        <td>{[{row.ano}]}</td>
                                                        <td>{[{row.mes}]}</td>
                                                        <td>${[{row.aporte | number}]}</td>
                                                        <td>
                                                            <a class="btn btn-primary"
                                                                href="{{ url('/presupuesto/detalle/') }}/{[{row.id}]}"><i
                                                                    class="fa fa-pencil"></i> Editar </a>
                                                            <button ng-click="deleteRow(row.id)" class="btn btn-danger "> <i
                                                                    class="fa fa-trash" title="Elimnar  de empresa"></i>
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
