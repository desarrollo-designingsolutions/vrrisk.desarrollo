@extends('template_admin')

@section('content')
    <div class="wrapper" ng-controller="InformesGeneralesCtrl" >

        @extends('menu')

        @extends('sidebar')

        <div class="content-wrapper">

            <section class="content-header">
                <div class="container-fluid">
                  <div class="row mb-2">
                    <div class="col-sm-6">
                      <h1>Informes</h1>
                    </div>
                    <div class="col-sm-6">
                      <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"> Informes</li>
                        <li class="breadcrumb-item active">Generales </li>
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
                                {{-- botones de filtro --}}
                                <div class="row">
                                  <h3>Seleccione la empresa que desea consultar</h3>

                                  <div class="col-12 col-sm-12 col-md-12 col-lg-12 col-xl-12">
                                    <div class="form-row align-items-center">
                                      <div class="col-sm-3 my-1">
                                        <label class="sr-only" for="inlineFormInputName">Empresa</label>
                                        <select class="form-control" id="" ng-model="filter.empresa_id">
                                          <option value="">Selecciona empresa</option>

                                          @foreach ($empresas as $empresa)
                                            <option value="{{ $empresa->id }}"> {{ $empresa->nombre }} </option>
                                          @endforeach
                                        </select>

                                      </div>


                                      <div class="col-sm-3 my-1">
                                        <label class="sr-only" for="inlineFormInputName">Año</label>
                                        <select class="form-control" id="" ng-model="filter.ano">
                                          <option value="">Selecciona año</option>
                                          @foreach ($years as $year)
                                          <option value="{{ $year->ano }}"> {{ $year->ano }} </option>
                                          @endforeach
                                        </select>

                                      </div>

                                      <div class="col-auto my-1">
                                        <button type="submit" class="btn btn-info" ng-click="filtrar()">Filtrar</button>
                                      </div>
                                    </div>

                                  </div>
                                </div>
                                {{-- botones de filtro --}}


                                {{-- contenido --}}
                                <div class="row" style="margin-top:2em" ng-show="resultVisible === 'si' ">
                                  <div class="col-12 col-sm-12 col-md-12 col-lg-12 col-xl-12 table-responsive">

                                    <table id="example1" class="table table-bordered table-striped">
                                      <thead >
                                        <tr>
                                          <th>Flujo caja</th>
                                          <th ng-repeat="item in resultado ">{[{ item.mes.month }]}</th>
                                          <th> Acumulado</th>

                                        </tr>
                                      </thead>
                                          <tr>
                                            <td> Saldo inicial </td>
                                            <td ng-repeat="item in resultado ">${[{ item.SaldoInicial | number }]}</td>
                                            <td >${[{ totales.acumulado_saldo_inicial | number  }]}</td>
                                          </tr>
                                          <tr>
                                            {{-- <td> Facturación </td>  --}}
                                            <td> Facturación </td>
                                            <td ng-repeat="item in resultado ">${[{ item.Facturacion | number }]}</td>
                                            <td >${[{ totales.acumulado_facturacion | number  }]}</td>
                                          </tr>

                                          <tr>
                                            <td> Ingreso </td>
                                            <td ng-repeat="item in resultado ">${[{ item.Ingresos | number }]}</td>
                                            <td >${[{ totales.acumulado_ingresos | number  }]}</td>
                                          </tr>
                                          <tr>
                                            <td> Gastos </td>
                                            <td ng-repeat="item in resultado ">${[{ item.Gastos | number}]}</td>
                                            <td >${[{ totales.acumulado_gastos | number  }]}</td>
                                          </tr>
                                          <tr>

                                            <td> Gasto pagado </td>
                                            <td ng-repeat="item in resultado ">${[{ item.Gastos_pago | number }]}</td>
                                            <td >${[{ totales.acumulado_gasto_pagado | number  }]}</td>
                                          </tr>
                                          <tr>
                                            <td> Ganancia / Pérdida </td>
                                            <td ng-repeat="item in resultado ">${[{ item.GananciaPerdida | number}]}</td>
                                            <td >${[{ totales.acumulado_gananciaPerdida | number  }]}</td>
                                          </tr>
                                          <tr>
                                            <td> Acumulado </td>
                                            <td ng-repeat="item in resultado ">${[{ item.Acumulado | number}]}</td>
                                            <td >${[{ totales.acumulado_total | number  }]}</td>
                                          </tr>
                                          <tr>
                                            <td> Rentabilidad </td>
                                            <td ng-repeat="item in resultado ">{[{ item.Rentabilidad }]}% </td>
                                            <td >{[{ totales.acumulado_rentabilidad | number  }]}%</td>
                                          </tr>
                                          <tr>
                                            <td> Cuentas a recibir</td>
                                            <td ng-repeat="item in resultado ">${[{ item.CuentaRecibir | number}]}</td>
                                            <td >${[{ totales.acumulado_cuentaRecibir | number  }]}</td>
                                          </tr>
                                          <tr>
                                            <td> Cuentas a pagar </td>
                                            <td ng-repeat="item in resultado ">${[{ item.CuentasPagar | number}]}</td>
                                            <td >${[{ totales.acumulado_cuentaPagar | number  }]}</td>
                                          </tr>
                                          <tr>
                                            <td> Necesidades en caja </td>
                                            <td ng-repeat="item in resultado ">${[{ item.NecesidadCaja | number }]}</td>
                                            <td >${[{ totales.acumulado_necesidadCaja | number  }]}</td>
                                          </tr>
                                      <tbody>

                                      </tbody>
                                    </table>
                                  </div>
                                </div>
                                {{-- contenido --}}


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
