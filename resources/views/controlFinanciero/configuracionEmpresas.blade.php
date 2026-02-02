@extends('template_admin')

@section('content')
    <div class="wrapper" ng-controller="PlanteamientosCtrl" >
        @extends('menu')
    
        @extends('sidebar')

        <div class="content-wrapper">
            <section class="content-header">
                <div class="container-fluid">
                  <div class="row mb-2">
                    <div class="col-sm-6">
                      <h1>Planteamientos </h1>
                    </div>
                    <div class="col-sm-6">
                      <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="#">Control financiero</a></li>
                        <li class="breadcrumb-item ">Registros mensuales</li>
                        <li class="breadcrumb-item active">Planteamientos </li>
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
                                        <a class="pull-left" href="{{ url('registro-mensual') }}" style='cursor: pointer;'> <i class="fa fa-arrow-left"></i> Regresar a registros mensuales</a>

                                        <a style="margin-left: 10px;" class="btn btn-primary pull-right" ng-click="openForm('new')"><i class="fa fa-plus"></i> Agregar registro </a>

                                    </div>
                                </div>

                                <div class="row">
                                  <h3>Mostrar datos</h3>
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

                                        {{-- <div class="col-sm-3 my-1">
                                            <label class="sr-only" for="inlineFormInputName">Mes</label>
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

                                        </div> --}}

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

                                <div class="row" style="margin-top:2em" ng-show="planteamientos.length > 0">                                                                    
                                    <div class="col-12 col-sm-12 col-md-12 col-lg-12 col-xl-12 table-responsive">
                                        <table id="example1" class="table table-bordered table-striped">
                                            <thead>
                                            <tr>
                                                <th>Saldo inicial</th>
                                                <th>Ingresos meta</th>
                                                <th>Mes</th>
                                                <th>Año</th>
                                                <th>Acción</th>
                                            </tr>
                                            </thead>
                                            <tbody>
                                            <tr ng-repeat="item in planteamientos">
                                                
                                                <td>${[{item.saldo_inicial | number }]}</td>
                                                <td>${[{item.ingreso_meta | number }]}</td>
                                                <td>{[{item.mes}]}</td>
                                                <td>{[{item.ano}]}</td>                                                
                                                <td>
                                                    <a class="btn btn-info btn-sm" ng-click="info(item.id)" > <i class="fa fa-pencil"></i> Editar</a>
                                                    {{-- <a class="btn btn-danger btn-sm" ng-click="delete(item.id)" > <i class="fa fa-trash"></i> Eliminar</a> --}}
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

        {{-- Formulario en modal para agregar clientes --}}

        <div class="modal fade" id="formRegistros">
            <div class="modal-dialog modal-lg">
              <div class="modal-content">
                <div class="modal-header">
                  <h4 class="modal-title" ng-show="input.state === 'new' ">Nuevo planteamiento</h4>
                  <h4 class="modal-title" ng-show="input.state === 'edit' ">Edición de planteamiento</h4>
                  <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                  </button>
                </div>
                <div class="modal-body">

                    <div class="form-group" >
                        <label  for="inlineFormInputName">Empresa</label>
                        <select class="form-control" id="" ng-model="input.empresa_id" ng-disabled="input.mes !=='Enero' ">
                          <option value="">Selecciona empresa</option>

                          @foreach ($empresas as $empresa)
                            <option value="{{ $empresa->id }}"> {{ $empresa->nombre }} </option>    
                          @endforeach                                        
                        </select>

                    </div>

                    <div class="form-group" >
                        <label  for="inlineFormInputName">Mes</label>
                        <select class="form-control" id="" ng-model="input.mes" disabled>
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

                    <div class="form-group" >
                        <label  for="inlineFormInputName">Año</label>
                        <select class="form-control" id="" ng-model="input.ano" disabled>
                        <option value="">Selecciona año</option>
                        @foreach ($years as $year)
                            <option value="{{ $year }}"> {{ $year }} </option>    
                        @endforeach                                        
                        </select>

                    </div>

                  <div class="form-group" >
                    <label for="exampleInputEmail1">Saldo inicial</label>
                    <input type="text" class="form-control" placeholder="1000000" ng-model="input.saldo_inicial" ng-disabled="input.mes !=='Enero' ">
                  </div>

                  <div class="form-group" >
                    <label for="exampleInputEmail1">Ingreso meta</label>
                    <input type="text" class="form-control" placeholder="2000000" ng-model="input.ingreso_meta">
                  </div>

                  <div class="form-group" >
                    <label for="exampleInputEmail1">Costo / Gasto meta</label>
                    <input type="text" class="form-control" placeholder="2000000" ng-model="input.costo_gasto_meta">
                  </div>

                </div>
                <div class="modal-footer justify-content-between">
                  <button type="button" class="btn btn-default" data-dismiss="modal">Cerrar</button>
                  <button type="button" ng-click="save()" class="btn btn-primary" ng-show="input.state === 'new' "  >Guardar</button>
                  <button type="button" ng-click="update()" class="btn btn-primary" ng-show="input.state === 'edit' " >Actualizar</button>
                  

                </div>
              </div>
              <!-- /.modal-content -->
            </div>
            <!-- /.modal-dialog -->
        </div>
        {{-- Formulario en modal para agregar clientes --}}



    </div>
@endsection

