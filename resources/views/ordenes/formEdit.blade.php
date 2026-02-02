@extends('template_admin')

@section('content')

    <div class="wrapper">
        @extends('menu')
    
        @extends('sidebar')

        
        <div class="content-wrapper" ng-controller="ordenFormInfoCtrl" ng-init="catalogos({{ $ordenId }})">
            <section class="content-header">
                <div class="container-fluid">
                  <div class="row mb-2">
                    <div class="col-sm-6">
                      <h1>Detalle orden</h1>
                    </div>
                    <div class="col-sm-6">
                      <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="{{ url('dashboard') }}">Dashboard</a></li>
                        <li class="breadcrumb-item " ><a href="{{ url('ordenes') }}">Ordenes</a></li>
                        <li class="breadcrumb-item active">Detalle orden</li>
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
                            <div class="row">
                                <div class="col-12 col-sm-12 col-md-12 col-lg-12 col-xl-12">  
                                    <button class="btn btn-info pull-right" ng-click="openFormActividad()"> Catálogo de actividades especificas</button>
                                </div>
                            </div>
                            <form >
                                <div class="row">
                                    <div class="col-6 col-sm-3 col-md-3 col-lg-3 col-xl-4">
                                        <div class="form-group">
                                            <label>Empresa - Cliente</label>
                                            <select class="form-control" id="exampleFormControlSelect1" ng-model="input.empresaId">
                                                <option value="">Selecciona empresa - cliente</option>
                                                <option ng-repeat="empresa in empresas" value="{[{empresa.id}]}" >{[{empresa.nombre}]}</option>                                                
                                            </select>
                                        </div>
                                    </div>

                                    <div class="col-6 col-sm-3 col-md-3 col-lg-3 col-xl-4">
                                        <div class="form-group">
                                            <label>Poveedor</label>
                                            <select class="form-control" id="exampleFormControlSelect1" ng-model="input.proveedorId" >
                                                <option value="">Selecciona proveevor</option>
                                                <option ng-repeat="proveedor in proveedores" value="{[{proveedor.id}]}" >{[{proveedor.nombre}]}</option>
                                            </select>
                                        </div>
                                    </div>

                                    <div class="col-6 col-sm-3 col-md-3 col-lg-3 col-xl-4">                                        
                                        <div class="form-group">
                                            <label>Fecha de elaboración </label>
                                              <div class="input-group date" id="date4" data-target-input="nearest">
                                                  <input type="text" class="form-control datetimepicker-input" id="fechaElaboracion" data-target="#date4" ng-model="input.fechaElaboracion" data-target="#date4" data-toggle="datetimepicker" />
                                                  <div class="input-group-append" data-target="#date4" data-toggle="datetimepicker">
                                                      <div class="input-group-text"><i class="fa fa-calendar"></i></div>
                                                  </div>
                                              </div>
                                          </div>
                                    </div>

                                    <div class="col-6 col-sm-3 col-md-3 col-lg-3 col-xl-4">
                                        <div class="form-group">
                                            <label> No. de cotización</label>
                                            <input type="text" class="form-control" placeholder="No. de cotización " ng-model="input.noCotizacion">
                                        </div>
                                    </div>
                                
                                    <div class="col-6 col-sm-3 col-md-3 col-lg-3 col-xl-4">
                                        <div class="form-group">
                                            <label>Tipo de orden</label>
                                            <select class="form-control" id="exampleFormControlSelect1" ng-model="input.tipoOrden">
                                                <option value="">Selecciona tipo de orden</option>
                                                <option ng-repeat="tipo in tipoOrden" value="{[{tipo.id}]}" >{[{tipo.nombre}]}</option>
                                            </select>
                                        </div>
                                    </div>

                                    <div class="col-6 col-sm-3 col-md-3 col-lg-3 col-xl-4">
                                        
                                        <div class="form-group">
                                            <label>Fecha de cotización </label>
                                              <div class="input-group date" id="date5" data-target-input="nearest">
                                                  <input type="text" class="form-control datetimepicker-input" id="fechaCotizacion" data-target="#date5" ng-model="input.fechaCotizacion" data-target="#date5" data-toggle="datetimepicker" />
                                                  <div class="input-group-append" data-target="#date5" data-toggle="datetimepicker">
                                                      <div class="input-group-text"><i class="fa fa-calendar"></i></div>
                                                  </div>
                                              </div>
                                          </div>
                                    </div>

                                    <div class="col-6 col-sm-3 col-md-3 col-lg-3 col-xl-4">
                                        <div class="form-group">
                                            <label>Actividad</label>
                                            <select class="form-control" id="exampleFormControlSelect1" ng-model="input.actividad_id">
                                                <option value="">Selecciona actividad</option>
                                                <option ng-repeat="item in actividades" value="{[{item.id}]}" >{[{item.nombre}]}</option>
                                                
                                            </select>
                                        </div>
                                    </div>

                                    <div class="col-6 col-sm-3 col-md-3 col-lg-3 col-xl-4">
                                        <div class="form-group">
                                            <label> Actividad específica </label>
                                            <select class="form-control" id="exampleFormControlSelect1" ng-model="input.actividad_especifica_id">
                                                <option value="">Selecciona actividad específica </option>
                                                <option ng-repeat="item in actividadesEspecificas" value="{[{item.id}]}" >{[{item.nombre}]}</option>
                                                
                                            </select>
                                        </div>
                                    </div>

                                    <div class="col-6 col-sm-3 col-md-3 col-lg-3 col-xl-4">
                                        <div class="form-group">
                                            <label> Perfil </label>
                                            <select class="form-control" id="exampleFormControlSelect1" ng-model="input.perfil">
                                                <option value="">Selecciona perfil</option>
                                                <option value="Profesional" >Profesional</option>
                                                <option value="Técnico" >Técnico</option>
                                                <option value="Tecnólogo" >Tecnólogo</option>
                                                <option value="Especialista" >Especialista</option>
                                                <option value="Otro" >Otro</option>
                                            </select>
                                        </div>
                                    </div>

                                    <div class="col-6 col-sm-3 col-md-3 col-lg-3 col-xl-4">
                                        <div class="form-group">
                                            <label> Empresa control financiero </label>
                                            <select class="form-control" id="exampleFormControlSelect1" ng-model="input.empresa_financiera_id">
                                                <option value="">Selecciona empresa</option>
                                                    @foreach ($empresasFinanciero as $row)
                                                        <option value="{{ $row->id }}" >{{ $row->nombre }}</option>        
                                                    @endforeach                                                
                                            </select>
                                        </div>
                                    </div>

                                    <div class="col-6 col-sm-3 col-md-3 col-lg-3 col-xl-4">
                                        <div class="form-group">
                                            <label> Centro de costos </label>
                                            <select class="form-control" id="" ng-model="input.centro_costo_id">
                                                <option value="">Selecciona una opción</option>
                                                <option ng-repeat="item in CentroCosto" value="{[{item.id}]}" > {[{item.nombre}]}  </option>
                                            </select>

                                        </div>
                                    </div>

                                </div>

                                <div class="row">
                                    <div class="col-6 col-sm-3 col-md-3 col-lg-3 col-xl-4">
                                        <div class="form-group">
                                            <label> Retención ICA </label>
                                            <input type="number" class="form-control" placeholder="Retención ICA " ng-model="input.retencion_ica">
                                        </div>
                                    </div>

                                    <div class="col-6 col-sm-3 col-md-3 col-lg-3 col-xl-4">
                                        <div class="form-group">
                                            <label> Retención Fuente </label>
                                            <input type="number" class="form-control" placeholder="Retención fuente " ng-model="input.retencion_fuente">

                                        </div>
                                    </div>

                                </div>
                                
                                <div class="row">
                                    <div class="col-12 col-sm-12 col-md-12 col-lg-12 col-xl-12">
                                        <a class="btn btn-primary pull-right btn-xs" ng-click="addConcepto()"> <i class="fa fa-plus"></i> Agregar concepto </a>
                                    </div>
                                </div>


                                <div class="row" style="margin-top:2em" ng-repeat="item in conceptos">
                                    <div class="col-3 col-sm-3 col-md-3 col-lg-3 col-xl-3">
                                        <input class="form-control" placeholder="Descripción" ng-model="conceptos[$index].descripcion">

                                    </div>
                                    <div class="col-2 col-sm-2 col-md-2 col-lg-2 col-xl-2">
                                        <input class="form-control" placeholder="cantidad/hrs" ng-model="conceptos[$index].horas" ng-change="calcularConcepto($index)">
                                    </div>
                                    <div class="col-2 col-sm-2 col-md-2 col-lg-2 col-xl-2">
                                        <input class="form-control" placeholder="Vr Unitario" ng-model="conceptos[$index].valor_unitario" ng-change="calcularConcepto($index)">
                                    </div>
                                    <div class="col-2 col-sm-2 col-md-2 col-lg-2 col-xl-2">
                                        <input class="form-control" placeholder="IVA(%)" ng-model="conceptos[$index].iva" ng-change="calcularConcepto($index)">
                                    </div>
                                    <div class="col-2 col-sm-2 col-md-2 col-lg-2 col-xl-2">
                                        <input class="form-control" placeholder="Vr Total" ng-model="conceptos[$index].valor_total" disabled> 
                                    </div>

                                    <div class="col-1 col-sm-1 col-md-1 col-lg-1 col-xl-1 text-center" style="margin: auto">
                                        <i class="fa fa-times" ng-show="$index >0 " style="cursor: pointer;" ng-click="rmConcepto($index)"></i>
                                    </div>
                                </div>

                                <div class="row" style="margin-top:2em">
                                    <div class="col-12 col-sm-12 col-md-12 col-lg-12 col-xl-12 p-20">
                                        <a class="pull-left" href="{{ url('ordenes') }}" style='cursor: pointer;'> <i class="fa fa-arrow-left"></i> Regresar a ordenes</a>

                                        <a class="btn btn-primary pull-right" ng-click="save()">Guardar</a>
                                    </div>
                                </div>

                            </form>
                        </div>
                    </div>
                
                <!-- /.row -->
                </div><!-- /.container-fluid -->
            </section>
            <!-- /.content -->

            {{-- Catalogo de actividades especificas --}}
        <div class="modal fade" id="formActividad">
            <div class="modal-dialog modal-lg">
              <div class="modal-content">
                <div class="modal-header">
                  <h4 class="modal-title" > Actividades especificas </h4>
                  <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                  </button>
                </div>
                <div class="modal-body">
  
                  
                    <div class="row" ng-show="stateAction === 'lista'">
                        <div class=" col-12 col-sm-12 col-md-12 col-lg-12 col-xl-12"> 
                            <button class="btn btn-info vtn-xs btn-xs pull-right" ng-click="addActividad()"> <i class="fa fa-plus"></i> Agregar actividad </button> 
                        </div>
                        <div class=" col-12 col-sm-12 col-md-12 col-lg-12 col-xl-12 table-responsive p-0 "style="margin-top:2em">
                            <table class="table table-hover text-nowrap">
                              <thead>
                                <tr>
                                  <th>Id</th>
                                  <th>Actividad</th>
                                  <th>Action</th>
                                </tr>
                              </thead>
                              <tbody>
                                <tr ng-repeat="item in listaActividades">
                                  <td>{[{item.id}]}</td>
                                  <td>{[{item.nombre}]}</td>
                                  <td>
                                      <button class="btn btn-info vtn-xs btn-xs" ng-click="upActividad(item.id)" > Editar</button> 
                                      <button class="btn btn-danger vtn-xs btn-xs" ng-click="eliminarActividad(item.id)"> Eliminar</button> 
                                    </td>
                                  
                                </tr>
                                
                              </tbody>
                            </table>
                          </div>
                    </div>

                    <div class="row" ng-show="stateAction === 'formNew'||  stateAction === 'formEdit' ">
                        <div class=" col-12 col-sm-12 col-md-12 col-lg-12 col-xl-12">
                            <a class="pull-left" ng-click="returnActividad()" style='cursor: pointer;'> <i class="fa fa-arrow-left"></i> Regresar a lista de actividades</a>
                        </div>
                        <div class=" col-12 col-sm-12 col-md-12 col-lg-12 col-xl-12">
                            <div class="form-group">
                                <label>Nombre de actividad</label>
                                <input type="text" class="form-control" placeholder="Nombre de actividad específica" ng-model="inputActividad.nombre">
                            </div>
                        </div>
                    </div>
                    
                  
                </div>
                <div class="modal-footer justify-content-between">
                  <button type="button" class="btn btn-default" data-dismiss="modal">Cerrar</button>
                  <button type="button" ng-click="saveActividad()" class="btn btn-primary" ng-show="stateAction==='formNew'" >Guardar</button>
                  <button type="button" ng-click="updateActividad()" class="btn btn-primary" ng-show="stateAction==='formEdit'" >Actualizar</button>
                </div>
                
              </div>
              <!-- /.modal-content -->
            </div>          
        </div>

        </div>
    </div>

    
@endsection