@extends('template_admin')

@section('content')
    <div class="wrapper" ng-controller="MovimientosCtrl" ng-init="init()">

        @extends('menu')

        @extends('sidebar')
        {{-- Empresas --}}
        <div class="modal fade" id="empresasModal">
          <div class="modal-dialog modal-lg">
            <div class="modal-content">
              <div class="modal-header">
                <h4 class="modal-title" >Lista de empresas </h4>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                  <span aria-hidden="true">&times;</span>
                </button>
              </div>
              <div class="modal-body">

                <div class="row" ng-show="section === 'lista' ">
                  <div class="col-12 col-sm-12 col-md-12 col-lg-12 col-xl-12" >
                    <a class="btn btn-info" ng-click="actionEmpresa('formNew', 'new' )"> <i class="fa fa-plus"></i> Agregar empresa </a>
                  </div>

                  <div class="col-12 col-sm-12 col-md-12 col-lg-12 col-xl-12" style="margin-top:2em">
                    <table id="" class="table table-bordered table-striped">
                      <thead>
                      <tr>
                          <th>No.</th>
                          <th>Nombre empresa</th>
                          <th>Acción</th>
                      </tr>
                      </thead>
                      <tbody>
                      <tr ng-repeat="item in empresas">
                          <td>{[{ $index + 1 }]}</td>
                          <td>{[{item.nombre}]}</td>
                          <td>
                            <a class="btn btn-info btn-sm" ng-click="actionEmpresa('formEdit', 'edit', item.id )"><i class="fa fa-eye"></i>  Detalle</a>

                          </td>
                      </tr>

                      <tr ng-show="empresas.length == 0">
                        <td colspan="3" class="text-center"> - No hay datos -- </td>
                      </tr>

                      </tbody>
                    </table>
                  </div>
                </div>

                <div class="row" ng-show="section === 'formNew'  || section === 'formEdit'  ">
                  <div class="form-row align-items-center" style="width:100%">
                    <div class="col-12 col-md-6 my-1">
                      <input type="text" class="form-control" placeholder="Nombre de la empresa" ng-model="input.nombre">
                    </div>
                    <div class="col-12 col-md-6 my-2">
                      <input type="text" class="form-control" placeholder="NIT" ng-model="input.nit">
                    </div>
                    <div class="col-12 col-md-6 my-2">
                      <input type="text" class="form-control" placeholder="Correo de la empresa" ng-model="input.correo">
                    </div>
                    <div class="col-12 col-md-6 my-2">
                      <input type="text" class="form-control" placeholder="Teléfono de la empresa" ng-model="input.telefono">
                    </div>
                    <div class="col-12 my-2">
                      <input type="text" class="form-control" placeholder="Dirección de la empresa" ng-model="input.direccion">
                    </div>

                    <div class="col-12 my-3">
                      <div class="form-group">
                          <label> Subir logo  en formato jpg, jpge o png</label>     <br>                                       
                          <a class="btn btn-primary "  style="margin-left:10px" onclick="$('#input').click();"> <i class="fa fa-file-image-o" aria-hidden="true"></i> Cargar archivo </a>
                          <input type="file" file-input="files" class="form-control" id="input" style="display:none" accept=".jpg, .jpge, .png" >
                          <button class="btn btn-primary" type="submit" id="sendData" ng-click="validateDoc()" style="display:none">lol</button> 
                      </div>

                      <label ng-show="input.photo !== undefined"> Nombre archivo: {[{ input.photo.name}]} </label>
                      <label ng-show="input.nombreLogo !== null && input.photo === undefined"> Nombre archivo: {[{ input.nombreLogo}]} </label>
                  </div>

                    <div class="col-sm-12 my-3" style="display: flex">
                      <div style="margin: auto">
                        <button type="button" class="btn btn-default" ng-click="actionEmpresa('lista')">Cerrar</button>
                        <button type="submit" class="btn btn-info" ng-show="status !=='edit' " ng-click="crearEmpresa()" style="margin-left: 10px" > Guardar</button>
                        <button type="submit" class="btn btn-info" ng-show="status ==='edit' " ng-click="actualizarEmpresa()" style="margin-left: 10px" > Actualizar</button>
                      </div>
                    </div>

                  </div>
                </div>

              </div>


            </div>
            <!-- /.modal-content -->
          </div>
        </div>
        {{-- Empresas --}}
        {{-- Formulario en modal para agregar clientes --}}

        <div class="modal fade" id="formRegistros">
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

                <div class="form-group" >
                  <label for="exampleInputEmail1">Teléfono</label>
                  <input type="text" class="form-control" placeholder="teléfono" ng-model="input.telefono">
                </div>

                <div class="form-group" >
                  <label for="exampleInputEmail1">Correo</label>
                  <input type="email" class="form-control" placeholder="Correo" ng-model="input.correo">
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

        <div class="content-wrapper">
            <section class="content-header">
                <div class="container-fluid">
                  <div class="row mb-2">
                    <div class="col-sm-6">
                      <h1>Registros mensuales</h1>
                    </div>
                    <div class="col-sm-6">
                      <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="#">Control financiero</a></li>
                        <li class="breadcrumb-item active">Registros mensuales</li>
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
                                        <a style="margin-left: 10px;" class="btn btn-primary pull-right" href="{{ url('/form-registro/new') }}" ng-show="rol !== 4 "><i class="fa fa-plus"></i> Agregar registro </a>

                                        <a class="btn btn-primary pull-right" ng-click="openEmpresa()" ng-show="rol !== 4 && rol !== 5 "><i class="fa fa-plus"></i> Empresas </a>

                                        {{-- comment <a class="btn btn-primary pull-right" href={{ url('config-metas') }}  style="margin-right: 10px" ng-show="rol !== 4 && rol !== 5  ">
                                          <i class="fa fa-cog"></i> Planteamiento de metas </a>--}}

                                    </div>
                                </div>

                                <div class="row">
                                  <h3>Ver Registros mensuales</h3>
                                  <div class="col-12 col-sm-12 col-md-12 col-lg-12 col-xl-12">
                                    <div class="form-row align-items-center">
                                      <div class="col-sm-3 my-1" ng-show="rol !== 4 &&  rol !== 5 ">
                                        <label class="sr-only" for="inlineFormInputName">Empresa</label>
                                        <select class="form-control" id="" ng-model="filter.empresa_id" >
                                          <option value="">Selecciona empresa</option>

                                          @foreach ($empresas as $empresa)
                                            <option value="{{ $empresa->id }}" > {{ $empresa->nombre }} </option>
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



                                <div class="row" style="margin-top:2em" ng-show="resultVisible === 'si'   " >

                                  <!--<div class="col-12 col-sm-12 col-md-12 col-lg-12 col-xl-12 table-responsive">
                                    <h3>Análisis </h3>
                                    <table id="example1" class="table table-bordered table-striped">
                                      <thead>
                                        <tr>
                                          <th>Planeación</th>
                                          <th>Meta</th>
                                          <th>Cumplido</th>
                                          <th>Realizado Meta</th>
                                          <th> Margen de error</th>
                                          <th> Alertas</th>
                                        </tr>
                                      </thead>

                                      <tbody>
                                        <tr>
                                          <td>Ingreso</td>
                                          <td> ${[{ movimientos.ingresoMetaAnual | number }]} </td>
                                          <td> ${[{ movimientos.ingresosAnual | number }]}  </td>
                                          <td> {[{ movimientos.ingresosErrorMax | number }]}% </td>
                                          <td> {[{ movimientos.ingresoErrorObtenido | number }]}%  </td>
                                        </tr>

                                        <tr>
                                          <td>Gastos</td>
                                          <td> ${[{ movimientos.anualCostoMeta | number }]} </td>
                                          <td> ${[{ movimientos.costoAnual | number }]}  </td>
                                          <td> {[{ movimientos.costosErrorMax | number }]}%  </td>
                                          <td> {[{ movimientos.costoErrorObtenido | number }]}%  </td>
                                        </tr>


                                        <tr>
                                          <td>Ganancia Perdida</td>
                                          <td> ${[{ movimientos.gananciaPerdidaMeta | number }]} </td>
                                          <td> ${[{ movimientos.gananciaPerdida | number }]} </td>
                                          <td> {[{ movimientos.gananciaPerdidaErrorMax | number }]}% </td>
                                          <td> {[{ movimientos.gananciaErrorObtenido | number }]}%  </td>
                                        </tr>


                                        <tr>
                                          <td>Rentabilidad</td>
                                          <td>{[{movimientos.rentabilidadMeta | number}]}%</td>
                                          <td>{[{movimientos.rentabilidadMovimientos | number}]}%</td>
                                          <td></td>
                                          <td></td>
                                        </tr>
                                      </tbody>
                                    </table>
                                  </div>-->

                                  <div class="col-12 col-sm-12 col-md-12 col-lg-12 col-xl-12 table-responsive">
                                    <h3>Registros Mensuales </h3>
                                    <table id="example1" class="table table-bordered table-striped">
                                      <tr>
                                        <th> Saldo inicial</th>
                                        <th> Ingresos totales</th>
                                        <th> Gastos totales</th>
                                        <th> Resultados</th>
                                        <th> Provisión ARL</th>
                                      </tr>
                                      <tr>
                                        <td>${[{ movimientos.saldo_inicial | number }]}</td>
                                        <td>${[{ movimientos.ingreso | number }]}</td>
                                        <td>${[{ movimientos.costos | number }]}</td>
                                        <td>${[{ movimientos.resultado | number }]}</td>
                                        <td>${[{ movimientos.acumulado | number }]}</td>
                                      </tr>
                                    </table>
                                  </div>

                                  <div class="col-12 col-sm-12 col-md-12 col-lg-12 col-xl-12 table-responsive">
                                    <h3>Planteamiento de metas </h3>
                                    <table id="example1" class="table table-bordered table-striped">
                                      <tr>
                                        <th> Ingreso meta</th>
                                        <th> Ingreso Retenido - Realizado</th>
                                        <th> % de diferencia</th>
                                        <th> Costos / Gastos Meta</th>
                                        <th> Costos / Gastos Realizados</th>
                                        <th> % de diferencia </th>

                                        <th> Objetivo resultado</th>
                                        <th> Realizado</th>
                                        <th> % de diferencia</th>
                                      </tr>
                                      <tr>
                                        <td>${[{ movimientos.ingresoMeta | number }]}</td>
                                        <td>${[{ movimientos.ingreso | number }]}</td>
                                        <td>{[{ movimientos.ingresoMetaDiff | number }]}%</td>
                                        <td>${[{ movimientos.costo_gasto_meta | number }]}</td>
                                        <td>${[{ movimientos.costos | number }]}</td>
                                        <td>{[{movimientos.costoGastoDiff}]}% </td>

                                        <td>${[{movimientos.objetivoResultado}]}</td>
                                        <td>${[{movimientos.realizado_planeacion | number }]}</td>
                                        <td>{[{movimientos.resultadoDiff}]}% </td>
                                      </tr>
                                    </table>
                                  </div>

                                  {{-- Movimientos-- --}}
                                  <div class="col-12 col-sm-12 col-md-12 col-lg-12 col-xl-12 table-responsive">
                                    <h3>Movimientos </h3>
                                        <table id="movimientos" class="table table-bordered table-striped">
                                            <thead>
                                              <tr>
                                                  <th >Fecha registro</th>
                                                  <th >Clasificación</th>
                                                  <th >Plan de cuentas</th>
                                                  <th >Artículo</th>
                                                  <th >Forma de pago</th>
                                                  <th >Banco</th>
                                                  <th >Centro de costos</th>
                                                  <th >Cliente o proveedor</th>
                                                  <th >Fecha de pago</th>
                                                  <th >Valor Bruto</th>
                                                  <th >Valor Total</th>
                                                  <th >Acción</th>
                                                  <th >Eliminar</th>
                                              </tr>
                                            </thead>
                                            <tbody>
                                              <tr ng-repeat="item in movimientos.movimientos">
                                                <td>{[{ item.fecha_registro | date : "yyyy-MM-dd" }]}</td>
                                                <td>{[{item.clasificacion}]}</td>
                                                <td>{[{item.plan_cuentas}]}</td>
                                                <td>{[{item.articulo}]}</td>
                                                <td>{[{item.forma_pago}]}</td>
                                                <td>{[{item.banco}]}</td>
                                                <td>{[{item.cc}]}</td>
                                                <td>{[{item.cli_pro}]}</td>
                                                <td>{[{item.fecha_pago | date : "yyyy-MM-dd"}]}</td>
                                                <td>${[{item.valor | number}]}</td>
                                                <td>${[{item.valor_total | number}]}</td>
                                                <td>
                                                  <a class="btn btn-info btn-xs" href="{{ url('form-registro/edit/') }}/{[{item.id}]}"> <i class="fa fa-edit"></i> Detalle</a>
                                                </td>
                                                <td>
                                                  <button class="btn btn-danger btn-xs" ng-click="deleteRow(item.id)" ><i class="fa fa-trash"></i> Eliminar</button>
                                                </td>
                                              </tr>

                                            </tbody>
                                        </table>
                                  </div>
                                    {{-- Ordenes --}}

                                  <div class="col-12 col-sm-12 col-md-12 col-lg-12 col-xl-12 table-responsive">
                                    <h3>Ordenes </h3>
                                    <table id="ordenes" class="table table-bordered table-striped">
                                        <thead>
                                        <tr>
                                          <th >Id</th>
                                            <th >No orden</th>
                                            <th >Empresa</th>
                                            <th >Proveedor</th>
                                            <th >Centro de costos</th>
                                            <th >No cotización</th>
                                            <th >Fecha cotización</th>
                                            <th >Fecha elaboración</th>
                                            <th >No Factura</th>
                                            <th >Fecha pago</th>
                                            <th>Total orden</th>
                                        </tr>
                                        </thead>
                                        <tbody>
                                        <tr ng-repeat="item in movimientos.ordenes">
                                          <td>{[{item.id}]}</td>
                                            <td>{[{item.consecutivo_id}]}</td>
                                            <td>{[{item.empresa_nombre}]}</td>
                                            <td>{[{item.proveedor_nombre}]}</td>
                                            <td>{[{item.centro_costos.nombre}]}</td>
                                            <td>{[{item.no_cotizacion}]}</td>
                                            <td>{[{ item.fecha_cotizacion | date : "yyyy-MM-dd" }]}</td>
                                            <td>{[{item.fecha_elaboracion | date : "yyyy-MM-dd"}]}</td>
                                            <td>{[{item.no_factura }]}<br>
                                              <a ng-show="item.id_factura != '' " target="_blank"
                                              class="btn btn-info btn-xs" href="{{ url('/factura/detalle/') }}/{[{item.id_factura}]}"><i class="fa fa-"></i> Ver factura </a>
                                            </td>
                                            <td>{[{item.fecha_pago_factura }]}</td>
                                            <td>${[{item.valor | number}]}</td>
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
                                            <td>Total</td>
                                            <td>${[{ movimientos.totalOrden | number }]}</td>
                                          </tr>
                                        </tfoot>
                                    </table>
                                  </div>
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
