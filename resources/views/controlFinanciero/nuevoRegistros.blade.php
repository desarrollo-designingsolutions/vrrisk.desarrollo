@extends('template_admin')

@section('content')
<style>
    #clients-select {
        display: block;
        max-width: 100% !important;
    }

    label {
        display: block;
    }
</style>

    <div class="wrapper" ng-controller="RegistroCtrl" ng-init="initForm('<?= $estatus?>',<?= $id?> )" >
        @extends('menu')

        @extends('sidebar')

        <div class="content-wrapper">
            <section class="content-header">
                <div class="container-fluid">
                  <div class="row mb-2">
                    <div class="col-sm-6">
                      <h1>Registro mensual</h1>
                    </div>
                    <div class="col-sm-6">
                      <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="#">Control financiero</a></li>
                        <li class="breadcrumb-item active">Registro mensual</li>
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

                                <div class="row" style="margin-top:2em">
                                    <div class="col-6 col-sm-3 col-md-3 col-lg-3 col-xl-4">
                                        <div class="form-group">
                                            <label>Empresa</label>
                                            <select class="form-control" id="" ng-model="input.empresas_financiero_id" ng-change="catalogoCC()"
                                            ng-disabled="rol === 4 || rol === 5 " >
                                                <option value="">Selecciona una opción</option>
                                                <option ng-repeat="item in empresas" value="{[{item.id}]}"> {[{item.nombre}]} </option>
                                            </select>

                                        </div>
                                    </div>

                                    <div class="col-6 col-sm-3 col-md-3 col-lg-3 col-xl-4">
                                        <div class="form-group">
                                            <label>Mes</label>
                                            <select class="form-control" id="" ng-model="input.mes">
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
                                    </div>

                                    <div class="col-6 col-sm-3 col-md-3 col-lg-3 col-xl-4">
                                        <div class="form-group">
                                            <label>Año</label>
                                            <select class="form-control" id="" ng-model="input.ano">
                                                <option value="">Selecciona año</option>
                                                @foreach ($years as $year)
                                                  <option value="{{ $year->ano }}"> {{ $year->ano }} </option>
                                                @endforeach
                                              </select>
                                        </div>
                                    </div>

                                    <div class="col-6 col-sm-3 col-md-3 col-lg-3 col-xl-4">
                                        <div class="form-group">
                                            <label>Clasificación</label>
                                            <select class="form-control" id="" ng-model="input.subcategoria_id" ng-change="getPlanCuentas()">
                                                <option value="">Selecciona una opción</option>
                                                <option ng-repeat="item in clasificacion" value="{[{item.id}]}"> {[{item.nombre}]} </option>
                                            </select>

                                        </div>
                                    </div>

                                    <div class="col-6 col-sm-3 col-md-3 col-lg-3 col-xl-4">
                                        <div class="form-group">
                                            <label>Plan de cuentas</label>
                                            <select class="form-control" id="" ng-model="input.subcategoria_item_id">
                                                <option value="">Selecciona una opción</option>
                                                <option ng-repeat="item in planCuentas" value="{[{item.id}]}"> {[{item.nombre}]} </option>
                                            </select>

                                        </div>
                                    </div>

                                    <div class="col-6 col-sm-3 col-md-3 col-lg-3 col-xl-4">
                                        <div class="form-group">
                                            <label>Artículo </label>
                                            <input type="text" class="form-control" placeholder="Artículo" ng-model="input.articulo">
                                        </div>
                                    </div>

                                    <div class="col-6 col-sm-3 col-md-3 col-lg-3 col-xl-4">
                                        <div class="form-group">
                                            <label>Forma de pago</label>
                                            <select class="form-control" id="" ng-model="input.formas_pago_id">
                                                <option value="">Selecciona una opción</option>
                                                <option ng-repeat="item in formasPago" value="{[{item.id}]}"> {[{item.nombre}]} </option>
                                            </select>
                                        </div>
                                    </div>

                                    <div class="col-6 col-sm-3 col-md-3 col-lg-3 col-xl-4">
                                        <div class="form-group">
                                            <label>Banco</label>
                                            <select class="form-control" id="" ng-model="input.banco_id">
                                                <option value="">Selecciona una opción</option>
                                                <option ng-repeat="item in Bancos" value="{[{item.id}]}"> {[{item.nombre}]} </option>
                                            </select>
                                        </div>
                                    </div>

                                    <div class="col-6 col-sm-3 col-md-3 col-lg-3 col-xl-4">
                                        <div class="form-group">
                                            <label>Centro de costos</label>
                                            <select class="form-control" id="" ng-model="input.centro_costo_id">
                                                <option value="">Selecciona una opción</option>
                                                <option ng-repeat="item in CentroCosto" value="{[{item.id}]}"> {[{item.nombre}]} </option>
                                            </select>
                                        </div>
                                    </div>


                                    <div class="col-6 col-sm-3 col-md-3 col-lg-3 col-xl-4">
                                        <div class="form-group">
                                            <label>Cliente o proveedor</label>
                                            <div id="clients-select"></div>
                                        </div>
                                    </div>

                                    <div class="col-6 col-sm-3 col-md-3 col-lg-3 col-xl-4">
                                        <div class="form-group">
                                            <label>Valor Bruto</label>
                                            <input type="text" class="form-control" placeholder="Valor Bruto" ng-model="input.valor" ng-change="valorTotal()">
                                        </div>
                                    </div>

                                    <div class="col-6 col-sm-3 col-md-3 col-lg-3 col-xl-4">
                                        <div class="form-group">
                                            <label>Fecha de pago </label>
                                              <div class="input-group date" id="date4" data-target-input="nearest">
                                                  <input autocomplete="off" type="text" class="form-control datetimepicker-input" id="fechaPago" data-target="#date4"
                                                  ng-model="input.fechaPago" data-target="#date4" data-toggle="datetimepicker" />
                                                  <div class="input-group-append" data-target="#date4" data-toggle="datetimepicker">
                                                      <div class="input-group-text"><i class="fa fa-calendar"></i></div>
                                                  </div>
                                              </div>
                                          </div>
                                    </div>

                                    <div class="col-6 col-sm-3 col-md-3 col-lg-3 col-xl-4">
                                        <div class="form-group">
                                            <label>Fecha de registro </label>
                                              <div class="input-group date" id="date3" data-target-input="nearest">
                                                  <input autocomplete="off" type="text" class="form-control datetimepicker-input" id="fechaRegistro" data-target="#date3"
                                                  ng-model="input.fechaRegistro" data-target="#date3" data-toggle="datetimepicker" ng-disabled="state !=='edit'"/>
                                                  <div class="input-group-append" data-target="#date3" data-toggle="datetimepicker">
                                                      <div class="input-group-text"><i class="fa fa-calendar"></i></div>
                                                  </div>
                                              </div>
                                          </div>
                                    </div>

                                    <div class="col-6 col-sm-3 col-md-3 col-lg-3 col-xl-4">
                                        <div class="form-group">
                                            <label> Retención ICA </label>
                                            <input type="text" class="form-control" placeholder="Retención ICA " ng-model="input.retencion_ica" ng-change="discount()">
                                        </div>
                                    </div>

                                    <div class="col-6 col-sm-3 col-md-3 col-lg-3 col-xl-4">
                                        <div class="form-group">
                                            <label> Retención Fuente </label>
                                            <input type="text" class="form-control" placeholder="Retención fuente " ng-model="input.retencion_fuente" ng-change="discount()">

                                        </div>
                                    </div>

                                    <div class="col-6 col-sm-3 col-md-3 col-lg-3 col-xl-4">
                                        <div class="form-group">
                                            <label> IVA </label>
                                            <input type="text" class="form-control" placeholder="IVA " ng-model="input.iva" ng-change="changeValue()">

                                        </div>
                                    </div>

                                    <div class="col-6 col-sm-3 col-md-3 col-lg-3 col-xl-4">
                                        <div class="form-group">
                                            <label> Reteiva </label>
                                            <input type="text" class="form-control" placeholder="Reteiva " ng-model="input.reteiva" ng-change="changeValue()">

                                        </div>
                                    </div>

                                    <div class="col-6 col-sm-3 col-md-3 col-lg-3 col-xl-4">
                                        <div class="form-group">
                                            <label>Valor Total</label>
                                            <input type="text" class="form-control" placeholder="Valor total" ng-model="input.valor_total" disabled>
                                        </div>
                                    </div>

                                </div>

                                <div class="row">
                                    <div class="col-6 col-sm-6 col-md-6 col-lg-6 col-xl-6">
                                        <a class="btn btn-default" href="{{ url('registro-mensual') }}"> Cancelar</a>
                                    </div>

                                    <div class="col-6 col-sm-6 col-md-6 col-lg-6 col-xl-6">
                                        <a class="btn btn-primary pull-right" ng-click="save()" ng-show="state ==='new'" > Guardar</a>
                                        <a class="btn btn-primary pull-right" ng-click="update()" ng-show="state ==='edit'"> Actualizar</a>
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
