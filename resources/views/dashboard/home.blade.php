@extends('template_admin')

@section('content')
    <div class="wrapper" ng-controller="dashboardCtrl">

        @extends('menu')

        @extends('sidebar')

        <!-- Content Wrapper. Contains page content -->
        <div class="content-wrapper" >
        <!-- Content Header (Page header) -->

        <div class="content-header">
            <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                <h1 class="m-0">Dashboard</h1>
                </div><!-- /.col -->
                <div class="col-sm-6">
                <ol class="breadcrumb float-sm-right">
                    <li class="breadcrumb-item"><a href="#">Home</a></li>
                    <li class="breadcrumb-item active">Dashboard v1</li>
                </ol>
                </div><!-- /.col -->
            </div><!-- /.row -->
            </div><!-- /.container-fluid -->
        </div>
        <!-- /.content-header -->

        <!-- Main content -->
        <section class="content">
            <div class="container-fluid">
                <div class="row">
                <p>Selecciona la empresa que desea consultar </p>
                </div>
                <div class="row">

                    <div class="col-6 col-sm-4 col-md-4 col-lg-4 col-xl-4 ">
                        <div class="form-group">
                            <select class="form-control" id="" ng-model="input.empresaId">
                                <option value="">Seleccione empresa</option>
                                @foreach ($empresas as $row)
                                    <option value="{{ $row->id }}"> {{ $row->nombre }}    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="col-6 col-sm-4 col-md-4 col-lg-4 col-xl-4 ">
                        <div class="form-group">
                            <select class="form-control" id="" ng-model="input.ano">
                                <option value="">Seleccione año</option>
                                @foreach ($years as $row)
                                    <option value="{{ $row->ano }}"> {{ $row->ano }}    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="col-6 col-sm-4 col-md-4 col-lg-4 col-xl-4 ">
                        <button type="button" class="btn btn-primary" ng-click="search()"> Ver Resumen </button>
                    </div>
                </div>

            </div><!-- /.container-fluid -->
        </section>


        <section class="content" id='resultados' style="display: none" >
            <!-- Small boxes (Stat box) -->

            <div class="row">
                <!-- ./col -->
                <div class="col-lg-3 col-6">
                    <!-- small box -->
                    <a href="{{ url('presupuestos') }}">
                        <div class="small-box bg-success">
                            <div class="inner">
                            <h3> $ {[{presupuestoTotalTotalTmp.toLocaleString('de-DE')}]} </h3>

                            <p>Presupuesto total</p>
                            </div>
                            <div class="icon">
                            <i class="ion ion-stats-bars"></i>
                            </div>
                            {{-- <a href="#" class="small-box-footer">More info <i class="fas fa-arrow-circle-right"></i></a> --}}
                        </div>
                        </a>
                    </div>

                <!-- ./col -->


                <div class="col-lg-3 col-6">
                    <!-- small box -->
                    <a href="{{ url('presupuestos') }}">
                    <div class="small-box bg-primary">
                        <div class="inner">
                        <h3> $ {[{totalesPresupuesto.comisionVr.toLocaleString('de-DE') }]} </h3>

                        <p>Presupuesto disponible</p>
                        </div>
                        <div class="icon">
                        <i class="fa fa-area-chart"></i>
                        </div>
                        {{-- <a href="#" class="small-box-footer">More info <i class="fas fa-arrow-circle-right"></i></a> --}}
                    </div>
                    </a>
                </div>

                <div class="col-lg-3 col-6">
                    <!-- small box -->
                    <a href="{{ url('facturas') }}">
                    <div class="small-box bg-info">
                        <div class="inner">
                        <h3>{[{facturasPendientes}]}</h3>

                        <p> Facturas Pendientes</p>
                        </div>
                        <div class="icon">
                            <i class="fa fa-file-pdf"></i>

                        </div>
                        {{-- <a href="#" class="small-box-footer">More info <i class="fas fa-arrow-circle-right"></i></a> --}}
                    </div>
                   </a>
                </div>

                <!-- ./col -->
                <div class="col-lg-3 col-6">
                    <!-- small box -->
                    <a href="{{ url('ordenes') }}">
                        <div class="small-box bg-warning">
                            <div class="inner">
                            <h3>{[{ordenesCompra}]}</h3>

                            <p>Ordenes de compra</p>
                            </div>
                            <div class="icon">
                                <i class="fa fa-file"></i>
                            </div>
                            {{-- <a href="#" class="small-box-footer">More info <i class="fas fa-arrow-circle-right"></i></a> --}}
                        </div>
                    </a>
                    </div>

                <!-- ./col -->
                <div class="col-lg-3 col-6">
                    <!-- small box -->
                    <a href="{{ url('presupuestos') }}">
                        <div class="small-box bg-info">
                            <div class="inner">
                            <h3>$ {[{ presupuesto2021.toLocaleString('de-DE') }]} </h3>

                            <p>Presupuesto VR {[{ anoAnterior }]}</p>
                            </div>
                            <div class="icon">
                            <i class="ion ion-stats-bars"></i>
                            </div>
                            {{-- <a href="#" class="small-box-footer">More info <i class="fas fa-arrow-circle-right"></i></a> --}}
                        </div>
                        </a>
                    </div>

                <!-- ./col -->
                <!-- ./col -->
                <div class="col-lg-3 col-6">
                    <!-- small box -->
                    <a href="{{ url('presupuestos') }}">
                        <div class="small-box bg-info">
                            <div class="inner">
                            <h3>$ {[{presupuestoTotalTmp.toLocaleString('de-DE') }]} </h3>

                            <p>Presupuesto VR {[{ anoActual }]} </p>
                            </div>
                            <div class="icon">
                            <i class="ion ion-stats-bars"></i>
                            </div>
                            {{-- <a href="#" class="small-box-footer">More info <i class="fas fa-arrow-circle-right"></i></a> --}}
                        </div>
                        </a>
                    </div>

                <!-- ./col -->
                <!-- ./col -->
                <div class="col-lg-3 col-6">
                    <!-- small box -->
                    <a href="{{ url('presupuestos') }}">
                        <div class="small-box bg-success">
                            <div class="inner">
                            <h3>$ {[{presupuestoTotalTotalTmp.toLocaleString('de-DE')}]} </h3>

                            <p> Total presupuesto</p>
                            </div>
                            <div class="icon">
                            <i class="ion ion-stats-bars"></i>
                            </div>
                            {{-- <a href="#" class="small-box-footer">More info <i class="fas fa-arrow-circle-right"></i></a> --}}
                        </div>
                        </a>
                    </div>

                <!-- ./col -->




                <!-- ./col -->
            </div>

            <div class="row" style="padding-top:2em">
                <div class="col-12 col-sm-12 col-md-12 col-lg-12 col-xl-12 ">
                    <a href="{{ url('dashboard-pfd-grafica') }}?{[{params}]}" target="_blank" class="btn btn-primary"> <i class="fa fa-file-pdf"></i> Generar PDF  </a>
                </div>
            </div>
            <!-- /.row -->

            <h1>Aportes</h1>
            <div class="card">
                <div class="card-body">
                    <div class="row">
                        <div class="col-12 col-sm-12 col-md-12 col-lg-12 col-xl-12 table-responsive">
                            <table id="example1" class="table table-bordered table-striped">
                                <thead>
                                <tr>
                                    <th>Periodo</th>
                                    <th>Aporte</th>
                                    <th>Comisión VR</th>
                                    <th>Porcentaje comisión vr</th>


                                    <th>Retención</th>
                                    <th>Porcentaje retención </th>

                                    <th>Neto VR</th>
                                </tr>
                                </thead>
                                <tbody>
                                <tr ng-repeat="item in presupuestos" >
                                    <td>{[{item.mes}]}</td>
                                    <td>
                                        $ {[{ item.aporte.toLocaleString('de-DE') }]}
                                    </td>
                                    <td> $ {[{ item.comision_total.toLocaleString('de-DE') }]}</td>
                                    <td style="text-align:center"> {[{ item.comision +'%' }]}</td>

                                    <td> $ {[{ item.retencion_total.toLocaleString('de-DE') }]}</td>
                                    <td style="text-align:center"> {[{ item.retencion +'%' }]}</td>

                                    <td> $ {[{ item.netoTotal.toLocaleString('de-DE') }]}</td>
                                </tr>

                                </tbody>
                                <tfoot>
                                    <th></th>
                                    <th>$ {[{totalesPresupuesto.totalAporte.toLocaleString('de-DE') }]}</th>
                                    <th>$ {[{totalesPresupuesto.totalComision.toLocaleString('de-DE') }]} </th>
                                    <th></th>
                                    <th>$ {[{totalesPresupuesto.totalRetencion.toLocaleString('de-DE') }]}</th>
                                    <th></th>
                                    <th>$ {[{totalesPresupuesto.totalNeto.toLocaleString('de-DE') }]}</th>
                                </tfoot>
                            </table>
                        </div>
                    </div>

                    <div class="row" style="margin-top:2em">
                        <div class="col-12 col-sm-12 col-md-12 col-lg-12 col-xl-12 table-responsive">
                            <table id="example1" class="table table-bordered table-striped">
                                <thead>
                                <tr>
                                    <th>Reinversión definida</th>
                                    <td >  {[{ comision_empresa }]}% </td>
                                </tr>
                                <tr>
                                    <th>Reinversion real</th>
                                    <td ng-show="infoExtra.reinversionReal > 100" class="bg-danger">{[{ infoExtra.reinversionReal }]} % </td>
                                    <td ng-show="infoExtra.reinversionReal < 100 "> {[{ infoExtra.reinversionReal }]} % </td>
                                </tr>

                                    <th>Ejecución proyectada</th>
                                    <td>$ {[{ infoExtra.ejecucionProyectada.toLocaleString('de-DE')}]}   </td>
                                </tr>

                                    <th>Ejecución real</th>
                                    <td>  ${[{ infoExtra.valor_costo_total.toLocaleString('de-DE') }]}  </td>
                                </tr>
                                </tr>

                                    <th>Total ejecución </th>
                                    <td>  {[{ totalEjecucion.toLocaleString('de-DE')  }]}%  </td>
                                </tr>

                                </thead>
                            </table>
                        </div>
                    </div>

                </div>
            </div>


            <h1>Programas </h1>
            <div class="card">
                <div class="card-body">
                    <div class="row">
                        <div class="col-12 col-sm-12 col-md-12 col-lg-12 col-xl-12 table-responsive">
                            <table id="example1" class="table table-bordered table-striped">
                                <thead>
                                <tr>
                                    <th>Programa</th>
                                    <th>Total costo</th>
                                    <th>Porcentaje</th>
                                </tr>
                                </thead>
                                <tbody>
                                    <tr ng-repeat="item in ordenesActividades" ng-if="item.totalActividad > 0">
                                        <td>{[{item.actividad}]}</td>
                                        <td> $ {[{ item.totalActividad.toLocaleString('de-DE')  }]} </td>
                                        <td> {[{item.porcentaje}]} %</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <h1>Cronograma de trabajo</h1>
            <div class="card">
                <div class="card-body">
                    <div class="row">
                        <div class="col-12 col-sm-12 col-md-12 col-lg-12 col-xl-12 table-responsive">
                            <table id="example1" class="table table-bordered table-striped">
                                <thead>
                                <tr>
                                    <th>Id</th>
                                    <th> No orden</th>
                                    <th>Actividad</th>
                                    {{-- <th>Actividad especifico</th>
                                    <th>Perfil</th> --}}
                                    <th>Descripción</th>
                                    <th>Horas</th>
                                    <th>Fecha de inicio</th>
                                    <th>Fecha final</th>
                                    <th>Prestador</th>
                                    <th>Valor hora</th>
                                    <th>Valor total <br>horas asesoria</th>
                                    <th>IVA</th>
                                    <th>Costo total<br> actividad</th>
                                </tr>
                                </thead>
                                <tbody>
                                <tr ng-repeat="item in ordenes" >
                                    <td>{[{item.ordenId}]}</td>
                                    <td>{[{item.consecutivo_id  }]}</td>
                                    <td>{[{item.actividad_nombre}]}</td>
                                    <td>
                                        {[{ item.descripcion  }]}
                                    </td>
                                    {{-- <td> {[{ item.perfil  }]}</td>
                                    <td> {[{ item.horas  }]}</td> --}}
                                    <td> {[{ item.horas  }]}</td>
                                    <td> {[{ item.fecha_cotizacion  }]}</td>
                                    <td> {[{ item.fecha_elaboracion  }]}</td>
                                    <td> {[{ item.proveedor_nombre  }]}</td>
                                    <td>${[{ item.valor_unitario.toLocaleString('de-DE') }]}</td>
                                    <td>${[{ item.valor_total.toLocaleString('de-DE')  }]}</td>
                                    <td>${[{ item.iva_total.toLocaleString('de-DE')  }]}</td>
                                    <td>${[{ item.valor_total_actividad.toLocaleString('de-DE')  }]}</td>
                                </tr>
                                </tbody>
                                <tfoot>
                                    <tr>
                                        <td></td>
                                        <td></td>
                                        <td></td>
                                        <td></td>
                                        <td></td>
                                        <td></td>
                                        <td></td>
                                        <td></td>
                                        <td></td>
                                        <td></td>
                                        <td></td>

                                        <td> <strong> ${[{ infoExtra.valor_costo_total.toLocaleString('de-DE') }]}</strong> </td>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <!-- /.row (main row) -->
        </section>
        <!-- /.content -->
        </div>


        <!-- /.control-sidebar -->
    </div>
    <!-- ./wrapper -->
@endsection
