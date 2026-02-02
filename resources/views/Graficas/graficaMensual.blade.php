@extends('template_admin')

@section('content')
    <style>
        .wrapper2 {
            position: relative;
            margin: auto;
            height: 400px;
            width: 400px;

            @media (max-width: 600px) {
                width: 100%;
            }
        }
    </style>
    <div ng-controller="GraficasCtrl">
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
                <div class="container-fluid" style="margin-bottom: 2rem">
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
                                                    <label class="sr-only" for="inlineFormInputName">Mes</label>
                                                    <select class="form-control" id="" ng-model="filter.mes">
                                                        <option value="">Selecciona mes</option>
                                                        @foreach ($mes as $mes)
                                                            <option value="{{ $mes->nombre }}"> {{ $mes->nombre }}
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
                                                        ng-click="filtrarMensual()">Buscar</button>
                                                </div>
                                            </div>

                                        </div>
                                    </div>

                                </div>
                                <!-- /.card-body -->
                            </div>
                            <!-- /.card -->
                            <div class="row" style="margin-top:2em" ng-show="resultVisible === 'si' ">
                                <div class="col-lg-3 col-12">
                                    <div class="small-box bg-success">
                                        <div class="inner">
                                            <div style="display: flex">
                                                <h3 style="margin: auto;margin-left: 0;margin-right: 0;">$
                                                    {[{ingresosTmp.toLocaleString('de-DE')}]} </h3>
                                                <h5 style="margin: auto;margin-left: 0.5rem;">( {[{ingresosTmpP}]} % )</h5>
                                            </div>

                                            <p style="margin-top: 0.5rem">Ingresos</p>
                                        </div>
                                        <div class="icon">
                                            <i class="ion ion-stats-bars"></i>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-lg-3 col-12">
                                    <div class="small-box bg-primary">
                                        <div class="inner">
                                            <div style="display: flex">
                                                <h3 style="margin: auto;margin-left: 0;margin-right: 0;">$
                                                    {[{gastosTmp.toLocaleString('de-DE') }]}
                                                </h3>
                                                <h5 style="margin: auto;margin-left: 0.5rem;">( {[{gastosTmpP}]} % )</h5>
                                            </div>
                                            <p style="margin-top: 0.5rem">Gastos</p>
                                        </div>
                                        <div class="icon">
                                            <i class="ion ion-stats-bars"></i>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-lg-3 col-12">
                                    <div class="small-box bg-info">
                                        <div class="inner">
                                            <div style="display: flex">
                                                <h3 style="margin: auto;margin-left: 0;margin-right: 0;">$
                                                    {[{gastosPerdidaTmp.toLocaleString('de-DE')}]}
                                                </h3>

                                                <h5 style="margin: auto;margin-left: 0.5rem;">( {[{gastosPerdidaTmpP}]} % )
                                                </h5>
                                            </div>
                                            <p style="margin-top: 0.5rem">Ganancia / Pérdida</p>
                                        </div>
                                        <div class="icon">
                                            <i class="ion ion-stats-bars"></i>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-lg-3 col-12">
                                    <div class="small-box bg-warning">
                                        <div class="inner">
                                            <div style="display: flex">
                                                <h3 style="margin: auto;margin-left: 0;margin-right: 0;">$
                                                    {[{RentabilidadTmp}]} %</h3>

                                                <h5 style="margin: auto;margin-left: 0.5rem;">( {[{RentabilidadTmpP}]} % )
                                                </h5>
                                            </div>
                                            <p style="margin-top: 0.5rem">Rentabilidad</p>
                                        </div>
                                        <div class="icon">
                                            <i class="ion ion-stats-bars"></i>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-12 col-sm-12 col-md-6 col-lg-6 col-xl-6 table-responsive">
                                    <div class="card">

                                        <!-- /.card-header -->
                                        <div class="card-body">
                                            <label style="margin-bottom: 1rem">Flujo de Caja Comparación</label>
                                            <canvas id="myChart"></canvas>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-12 col-sm-12 col-md-6 col-lg-6 col-xl-6 table-responsive">
                                    <div class="card">

                                        <!-- /.card-header -->
                                        <div class="card-body">
                                            <label style="margin-bottom: 1rem">Balanza del Mes</label>
                                            <canvas id="myChart2"></canvas>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-12 col-sm-12 col-md-6">
                                    <div class="card">

                                        <!-- /.card-header -->
                                        <label style="margin-bottom: 1rem;margin-left: 1rem;margin-top: 1rem">División de
                                            Ingresos</label>
                                        <div class="card-body">
                                            <div class="wrapper2">
                                                <canvas id="myChart3"></canvas>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-12 col-sm-12 col-md-6">
                                    <div class="card">

                                        <!-- /.card-header -->
                                        <label style="margin-bottom: 1rem;margin-left: 1rem;margin-top: 1rem">División de
                                            Gastos</label>
                                        <div class="card-body">
                                            <div class="wrapper2">
                                                <canvas id="myChart4"></canvas>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
        </div>


    </div>
@endsection
