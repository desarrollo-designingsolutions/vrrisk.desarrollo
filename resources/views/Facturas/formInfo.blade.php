@extends('template_admin')

@section('content')
    <div class="wrapper" ng-controller="facturaInfoCtrl" ng-init="catalogos({{ $id }})" >
        @extends('menu')

        @extends('sidebar')
        <div class="content-wrapper">
            <section class="content-header">
                <div class="container-fluid">
                  <div class="row mb-2">
                    <div class="col-sm-6">
                      <h1>Detalle factura</h1>
                    </div>
                    <div class="col-sm-6">
                      <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="#">Dashboard</a></li>
                        <li class="breadcrumb-item ">Facturas</li>
                        <li class="breadcrumb-item active">Detalle factura</li>
                      </ol>
                    </div>
                  </div>
                </div><!-- /.container-fluid -->
            </section>

            <!-- Main content -->
            <section class="content">
                <div class="container-fluid">
                    <div class="card">
                        <div class="card-body">
                            <form >
                                <div class="row">
                                    <div class="col-6 col-sm-3 col-md-3 col-lg-3 col-xl-4">
                                        <div class="form-group">
                                            <label>Proveedor</label>
                                            <select class="form-control" id="" ng-model="input.proveedorId"  ng-change="getOrders()" >
                                                <option value="">Selecciona proveedor</option>
                                                <option ng-repeat="item in proveedores "  value="{[{item.id}]}">{[{item.nombre}]}</option>
                                            </select>
                                        </div>
                                    </div>

                                    <div class="col-6 col-sm-3 col-md-3 col-lg-3 col-xl-4">
                                        <div class="form-group">
                                            <label>No. factura </label>
                                            <input type="text" class="form-control" placeholder="No de factura" ng-model="input.noFactura">
                                        </div>
                                    </div>

                                    <div class="col-6 col-sm-3 col-md-3 col-lg-3 col-xl-4">
                                        <div class="form-group">
                                            <label>Fecha factura </label>
                                              <div class="input-group date" id="date4" data-target-input="nearest">
                                                  <input autocomplete="off" type="text" class="form-control datetimepicker-input" id="fechaFactura" data-target="#date4"
                                                  ng-model="input.fecahFactura" data-target="#date4" data-toggle="datetimepicker" />
                                                  <div class="input-group-append" data-target="#date4" data-toggle="datetimepicker">
                                                      <div class="input-group-text"><i class="fa fa-calendar"></i></div>
                                                  </div>
                                              </div>
                                          </div>
                                    </div>

                                    <div class="col-6 col-sm-3 col-md-3 col-lg-3 col-xl-4">
                                        <div class="form-group">
                                            <label>Fecha servicio </label>
                                              <div class="input-group date" id="date5" data-target-input="nearest">
                                                  <input autocomplete="off" type="text" class="form-control datetimepicker-input" id="fechaServicio" data-target="#date5"
                                                  ng-model="input.fechaServicio" data-target="#date5" data-toggle="datetimepicker" />
                                                  <div class="input-group-append" data-target="#date5" data-toggle="datetimepicker">
                                                      <div class="input-group-text"><i class="fa fa-calendar"></i></div>
                                                  </div>
                                              </div>
                                          </div>
                                    </div>

                                    <div class="col-6 col-sm-3 col-md-3 col-lg-3 col-xl-4">
                                        <div class="form-group">
                                            <label>Empresa -cliente</label>
                                            <select class="form-control" id="" ng-model="input.empresaId"  ng-change="getOrders()">
                                                <option value="">Selecciona empresa - cliente</option>
                                                <option  ng-repeat="item in empresas " value="{[{item.id}]}">{[{item.nombre}]}</option>
                                            </select>
                                        </div>
                                    </div>

                                    <div class="col-6 col-sm-3 col-md-3 col-lg-3 col-xl-4">
                                        <div class="form-group">
                                            <label>Orden servicio</label>
                                            <select class="form-control" id="" ng-model="input.ordenId">
                                                <option value="">Orden servicio</option> ordenes
                                                <option ng-repeat="item in listaOrdenes " value="{[{item.id}]}">
                                                    No ordén {[{item.consecutivo_id}]}
                                                </option>
                                            </select>
                                        </div>
                                    </div>

                                    <div class="col-6 col-sm-3 col-md-3 col-lg-3 col-xl-4">
                                        <div class="form-group">
                                            <label>Estado de factura</label> <br>
                                            <select class="form-control" id="" ng-model="input.status">
                                                <option value="">Seleccione estado</option>
                                                <option value="pendiente">Pendiente </option>
                                                <option value="aprobado">Aprobado </option>
                                                <option value="rechazado">Rechazado </option>
                                            </select>
                                        </div>
                                    </div>

                                    <div class="col-6 col-sm-3 col-md-3 col-lg-3 col-xl-4">
                                        <div class="form-group">
                                            <label>Fecha de pago </label>
                                              <div class="input-group date" id="date3" data-target-input="nearest">
                                                  <input autocomplete="off" type="text" class="form-control datetimepicker-input" id="fechaPago" data-target="#date3"
                                                   data-target="#date3" data-toggle="datetimepicker" />
                                                  <div class="input-group-append" data-target="#date3" data-toggle="datetimepicker">
                                                      <div class="input-group-text"><i class="fa fa-calendar"></i></div>
                                                  </div>
                                              </div>
                                          </div>
                                    </div>


                                </div>
                                {{-- PDF facturas  --}}
                                <div class="row">
                                    <div class="col-6 col-sm-5 col-md-5 col-lg-5 col-xl-5">
                                        <div class="form-group">
                                            <label> Subir factura  en formato pdf</label>               <br>
                                            <a class="btn btn-primary "  style="margin-left:10px" onclick="$('#factura').click();"> <i class="fa fa-file-image-o" aria-hidden="true"></i> Cargar archivo </a>
                                            <input type="file" file-input="files" class="form-control" id="factura" style="display:none" accept=".pdf" >
                                            <button class="btn btn-primary" type="submit" id="sendData" ng-click="validateDoc()" style="display:none">lol</button>
                                        </div>
                                    </div>

                                    <div class="col-6 col-sm-3 col-md-3 col-lg-3 col-xl-4 text-center">
                                        <p>Haga clic en el icono para ver la factura</p>

                                        <a href="{{ url('storage') }}/{[{input.path_document}]}" target="_blank" >  <i class="fa fa-file-pdf"></i>  </a>
                                    </div>
                                </div>
                                {{-- PDF facturas  --}}

                                {{-- PDF Orden  --}}
                                <div class="row">
                                    <div class="col-6 col-sm-5 col-md-5 col-lg-5 col-xl-5">
                                        <div class="form-group">
                                            <label> Subir orden de aceptación cliente en formato pdf</label>      <br>
                                            <a class="btn btn-primary "  style="margin-left:10px" onclick="$('#orden_aceptacion').click();"> <i class="fa fa-file-pdf" aria-hidden="true"></i> Cargar archivo </a>
                                            <input type="file" file-input="files" class="form-control" id="orden_aceptacion" style="display:none" accept=".pdf" >
                                            <button class="btn btn-primary" type="submit" id="sendData" ng-click="validateDoc()" style="display:none">lol</button>
                                        </div>
                                    </div>

                                    <div class="col-6 col-sm-3 col-md-3 col-lg-3 col-xl-4 text-center">
                                        <p>Haga clic en el icono para ver el archivo</p>

                                        <a href="{{ url('storage') }}/{[{input.path_document_oden}]}" target="_blank" >  <i class="fa fa-file-pdf"></i>  </a>
                                    </div>
                                </div>
                                {{-- PDF Orden  --}}

                                {{-- PDF Seguridad social  --}}
                                <div class="row">
                                    <div class="col-6 col-sm-5 col-md-5 col-lg-5 col-xl-5">
                                        <div class="form-group">
                                            <label> Subir seguridad social en formato pdf</label>      <br>
                                            <a class="btn btn-primary "  style="margin-left:10px" onclick="$('#seguridad_social').click();"> <i class="fa fa-file-pdf" aria-hidden="true"></i> Cargar archivo </a>
                                            <input type="file" file-input="files" class="form-control" id="seguridad_social" style="display:none" accept=".pdf" >
                                            <button class="btn btn-primary" type="submit" id="sendData" ng-click="validateDoc()" style="display:none">lol</button>
                                        </div>
                                    </div>

                                    <div class="col-6 col-sm-3 col-md-3 col-lg-3 col-xl-4 text-center">
                                        <p>Haga clic en el icono para ver el archivo</p>

                                        <a href="{{ url('storage') }}/{[{input.path_document_seguro}]}"  ng-show="input.path_document_seguro != ''" target="_blank" >  <i class="fa fa-file-pdf"></i>  </a>
                                    </div>
                                </div>
                                {{-- PDF Seguridad social  --}}

                                <div class="row">
                                    <div class="col-12 col-sm-12 col-md-12 col-lg-12 col-xl-12">
                                        <a class="pull-left" href="{{ url('facturas') }}" style='cursor: pointer;'> <i class="fa fa-arrow-left"></i> Regresar a facturas</a>

                                        <a class="btn btn-primary pull-right" ng-click="save()">Guardar </a>
                                    </div>
                                </div>

                            </form>
                        </div>
                    </div>

                <!-- /.row -->
                </div><!-- /.container-fluid -->
            </section>
            <!-- /.content -->
        </div>
    </div>
@endsection
