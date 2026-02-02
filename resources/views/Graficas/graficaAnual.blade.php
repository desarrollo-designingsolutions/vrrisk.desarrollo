@extends('template_admin')

@section('content')
    <div class="wrapper" ng-controller="GraficasCtrl">
        @extends('menu')

        @extends('sidebar')

        <div class="content-wrapper">
            <section class="content-header">
                <div class="container-fluid">
                    <div class="row mb-2">
                        <div class="col-sm-6">
                            <h1>Gráficas</h1>
                        </div>
                        <div class="col-sm-6">
                            <ol class="breadcrumb float-sm-right">
                                <li class="breadcrumb-item"><a>Gráficas</a></li>
                                <li class="breadcrumb-item active">Mensual</li>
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
                                            <div class="form-row align-items-center">
                                                <div class="col-sm-3 my-1">
                                                    <label class="sr-only" for="inlineFormInputName">Empresa</label>
                                                    <select class="form-control" id="" ng-model="filter.empresa_id"
                                                        ng-change="catalogoCC()">
                                                        <option value="">Selecciona empresa</option>

                                                        @foreach ($empresas as $empresa)
                                                            <option value="{{ $empresa->id }}"> {{ $empresa->nombre }}
                                                            </option>
                                                        @endforeach
                                                    </select>

                                                </div>

                                                <div class="col-sm-3 my-1">
                                                    <label class="sr-only" for="inlineFormInputName">Año</label>
                                                    <select class="form-control" id="" ng-model="filter.ano">
                                                        <option value="">Selecciona año</option>
                                                        @foreach ($years as $year)
                                                        <option value="{{ $year->ano }}"> {{ $year->ano }} </option>
                                                            </option>
                                                        @endforeach
                                                    </select>
                                                </div>

                                                <div class="col-auto my-1">
                                                    <button type="submit" class="btn btn-info"
                                                        ng-click="filtrarAnual()">Buscar</button>
                                                </div>
                                            </div>

                                        </div>
                                    </div>


                                    <div class="row" style="margin-top:2em" ng-show="resultVisible === 'si' ">
                                        <div class="col-12 col-sm-12 col-md-12 col-lg-12 col-xl-12 table-responsive">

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
