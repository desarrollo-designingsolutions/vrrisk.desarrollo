@extends('template_admin')

@section('content')
    <div class="wrapper" ng-controller="InformesPagarRecibirCtrl" >
        @extends('menu')

        @extends('sidebar')

        <div class="content-wrapper">

            <section class="content-header">
                <div class="container-fluid">
                  <div class="row mb-2">
                    <div class="col-sm-6">
                      <h1>Cuentas a pagar o recibir</h1>
                    </div>
                    <div class="col-sm-6">
                      <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a >Informes</a></li>
                        <li class="breadcrumb-item active">Cuentas a pagar o recibir</li>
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
                                          <select class="form-control" id="" ng-model="filter.empresa_id" ng-change="catalogoCC()">
                                            <option value="">Selecciona empresa</option>

                                            @foreach ($empresas as $empresa)
                                              <option value="{{ $empresa->id }}"> {{ $empresa->nombre }} </option>
                                            @endforeach
                                          </select>

                                        </div>

                                        <div class="col-sm-3 my-1">
                                            <label class="sr-only" for="inlineFormInputName">Mes</label>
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


                                <div class="row" style="margin-top:2em" ng-show="resultVisible === 'si' ">
                                    <div class="col-6 col-sm-6 col-md-6 col-lg-6 col-xl-6 table-responsive">
                                        <h2> Movimientos Recibidos </h2>
                                        <table id="example1" class="table table-bordered table-striped">
                                            <thead>
                                            <tr>
                                                <th >Clasificación</th>
                                                <th >Cliente / Proveedor</th>
                                                <th >Artículo</th>
                                                <th >Estado</th>
                                                <th >Valor</th>
                                            </tr>
                                            </thead>
                                            <tbody>
                                            <tr ng-repeat="item in resultado['ingresos']">
                                                <td>{[{item.clasificacion}]}</td>
                                                <td>{[{item.cli_pro}]}</td>
                                                <td>{[{item.articulo}]}</td>
                                                <td >
                                                <a style="cursor: pointer;" ng-style="item.days < 25 && {'color':'green'} || item.days > 25  && item.days <= 30 && {'color':'#FFE135'}  || item.days > 30 && {'color':'red'}" href="{{ url('form-registro/edit/') }}/{[{item.id}]}">{[{item.days < 25 ? "Normal" : item.days > 25  && item.days <= 30 ? "Por Vencer" : "Vencido " }]}</a>
                                                </td>
                                                <td> ${[{item.valor_total | number}]}</td>
                                            </tr>

                                            <tr ng-show="resultado['ingresos'].length == 0">
                                                <td colspan="5" class="text-center" > No se encontraron movimientos</td>
                                            </tbody>
                                            <tfoot>
                                              <tr>
                                                <td colspan="4" class="text-center"></td>
                                                <th>${[{ resultado['totalIngreso']| number  }]} </th>
                                              </tr>
                                            </tfoot>
                                        </table>
                                    </div>

                                    <div class="col-6 col-sm-6 col-md-6 col-lg-6 col-xl-6 table-responsive">
                                        <h2> Movimientos por pagar </h2>
                                        <table id="example1" class="table table-bordered table-striped">
                                            <thead>
                                            <tr>
                                                <th >Clasificación</th>
                                                <th >Cliente / Proveedor</th>
                                                <th >Artículo</th>
                                                <th >Estado</th>
                                                <th >Valor</th>
                                            </tr>
                                            </thead>
                                            <tbody>
                                            <tr ng-repeat="item in resultado['gastos']">
                                                <td>{[{item.clasificacion}]}</td>
                                                <td>{[{item.cli_pro}]}</td>
                                                <td>{[{item.articulo}]}</td>
                                                <td >
                                                  <a style="cursor: pointer;" ng-style="item.days < 25 && {'color':'green'} || item.days > 25  && item.days <= 30 && {'color':'#FFE135'}  || item.days > 30 && {'color':'red'}" href="{{ url('form-registro/edit/') }}/{[{item.id}]}">{[{item.days < 25 ? "Normal" : item.days > 25  && item.days <= 30 ? "Por Vencer" : "Vencido " }]}</a>
                                                </td>
                                                <td> ${[{item.valor | number}]}</td>
                                            </tr>

                                            <tr ng-show="resultado['gastos'].length == 0">
                                                <td colspan="5" class="text-center" > No se encontraron movimientos</td>
                                            </tbody>

                                            <tfoot>
                                              <tr>
                                                <td colspan="4" class="text-center"></td>
                                                <th>${[{ resultado['totalGastos']| number  }]} </th>
                                              </tr>

                                            </tfoot>
                                        </table>
                                    </div>

                                    <div class="col-6 col-sm-6 col-md-6 col-lg-6 col-xl-6 table-responsive">
                                      <h2> Ordenes por ejecutar </h2>
                                      <table id="example1" class="table table-bordered table-striped">
                                          <thead>
                                          <tr>
                                              <th >Id</th>
                                              <th >Proveedor</th>
                                              <th >Empresa</th>
                                              <th >Estado</th>
                                              <th >Valor</th>
                                          </tr>
                                          </thead>
                                          <tbody>
                                          <tr ng-repeat="item in resultado['ordenes']">
                                              <td>{[{item.consecutivo_id}]}</td>
                                              <td>{[{item.proveedor_nombre}]}</td>
                                              <td>{[{item.empresa_nombre}]}</td>
                                              <td >
                                                <a style="cursor: pointer;" ng-style="item.days < 25 && {'color':'green'} || item.days > 25  && item.days <= 30 && {'color':'#FFE135'}  || item.days > 30 && {'color':'red'}" href="{{ url('/orden/detalle-editar/') }}/{[{item.id}]}">{[{item.days < 25 ? "Normal" : item.days > 25  && item.days <= 30 ? "Por Vencer" : "Vencido " }]}</a>
                                              </td>
                                              <td> ${[{item.totalOrden | number}]}</td>
                                          </tr>

                                            <tr ng-show="resultado['ordenes'].length == 0">
                                                <td colspan="5" class="text-center" > No se encontraron movimientos</td>
                                            </tr>
                                          </tbody>
                                          <tfoot>
                                            <tr>
                                              <td colspan="4" class="text-center"></td>
                                              <th>${[{ resultado['totalOrdenes'] | number }]} </th>
                                            </tr>
                                          </tfoot>
                                      </table>
                                  </div>
                                  <div class="col-6 col-sm-6 col-md-6 col-lg-6 col-xl-6 table-responsive">
                                      <h2> Facturas por pagar </h2>
                                      <table id="example1" class="table table-bordered table-striped">
                                          <thead>
                                          <tr>
                                              <th >Id</th>
                                              <th >Proveedor</th>
                                              <th >Empresa</th>
                                              <th >Estado</th>
                                              <th >Valor</th>
                                          </tr>
                                          </thead>
                                          <tbody>
                                          <tr ng-repeat="item in resultado['facturas']">
                                              <td>{[{item.no_factura}]}</td>
                                              <td>{[{item.proveedor_nombre}]}</td>
                                              <td>{[{item.empresa_nombre}]}</td>
                                              <td >
                                                <a style="cursor: pointer;" ng-style="item.days < 25 && {'color':'green'} || item.days > 25  && item.days <= 30 && {'color':'#FFE135'}  || item.days > 30 && {'color':'red'}" href="{{ url('/factura/detalle/') }}/{[{item.id}]}">{[{item.days < 25 ? "Normal" : item.days > 25  && item.days <= 30 ? "Por Vencer" : "Vencido " }]}</a>
                                              </td>
                                              <td> ${[{item.valor | number}]}</td>
                                          </tr>

                                            <tr ng-show="resultado['ordenes'].length == 0">
                                                <td colspan="5" class="text-center" > No se encontraron movimientos</td>
                                            </tr>
                                          </tbody>
                                          <tfoot>
                                            <tr>
                                              <td colspan="4" class="text-center"></td>
                                              <th>${[{ resultado['totalFactura'] | number }]} </th>
                                            </tr>
                                          </tfoot>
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
