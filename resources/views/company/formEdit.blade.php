@extends('template_admin')

@section('content')
    <div class="wrapper" ng-controller="empresaInfoCtrl" ng-init="getInfo(<?php echo $empresaId?>)">
        @extends('menu')
    
        @extends('sidebar')
        <div class="content-wrapper">
            <section class="content-header">
                <div class="container-fluid">
                  <div class="row mb-2">
                    <div class="col-sm-6">
                      <h1>Empresa</h1>
                    </div>
                    <div class="col-sm-6">
                      <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="{{ url('dashboard') }}">Dashboard</a></li>
                        <li class="breadcrumb-item "> <a href="{{ url('empresas') }}" >Empresas</a> </li>
                        <li class="breadcrumb-item active">Nuevo empresa</li>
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
                                            <label>Nit</label>
                                            <input type="text" class="form-control" placeholder="Nit" ng-model="input.nit">
                                        </div>
                                    </div>

                                    <div class="col-6 col-sm-3 col-md-3 col-lg-3 col-xl-4">
                                        <div class="form-group">
                                            <label>Nombre de la empresa</label>
                                            <input type="text" class="form-control" placeholder="Nombre de la empresa" ng-model="input.nombre">
                                        </div>
                                    </div>

                                    <div class="col-6 col-sm-3 col-md-3 col-lg-3 col-xl-4">
                                        <div class="form-group">
                                            <label>Dirección</label>
                                            <input type="text" class="form-control" placeholder="Dirección de la empresa" ng-model="input.direccion">
                                        </div>
                                    </div>

                                    <div class="col-6 col-sm-3 col-md-3 col-lg-3 col-xl-4">
                                        <div class="form-group">
                                            <label>Persona contacto</label>
                                            <input type="text" class="form-control" placeholder="Persona contacto" ng-model="input.persona_contacto">
                                        </div>
                                    </div>

                                    <div class="col-6 col-sm-3 col-md-3 col-lg-3 col-xl-4">
                                        <div class="form-group">
                                            <label>Cargo</label>
                                            <input type="text" class="form-control" placeholder="Cargo" ng-model="input.cargo">
                                        </div>
                                    </div>
                                

                                
                                    <div class="col-6 col-sm-3 col-md-3 col-lg-3 col-xl-4">
                                        <div class="form-group">
                                            <label>Correo electrónico</label>
                                            <input type="text" class="form-control" placeholder="Correo electrónico" ng-model="input.email">
                                        </div>
                                    </div>

                                    <div class="col-6 col-sm-3 col-md-3 col-lg-3 col-xl-4">
                                        <div class="form-group">
                                            <label>Teléfono</label>
                                            <input type="text" class="form-control" placeholder="Teléfono" ng-model="input.telefono">
                                        </div>
                                    </div>

                                    <div class="col-6 col-sm-3 col-md-3 col-lg-3 col-xl-4">
                                        <div class="form-group">
                                            <label> Representante legal </label>
                                            <input type="text" class="form-control" placeholder="Representante legal" ng-model="input.representante">
                                        </div>
                                    </div>

                                    <div class="col-6 col-sm-3 col-md-3 col-lg-3 col-xl-4">
                                        <div class="form-group">
                                            <label>Código de actividad</label>
                                            <select class="form-control" ng-model="input.codigo_actividad">
                                                <option value="">Selecciona código </option>
                                                @foreach ($codigos as $codigo )
                                                    <option value="{{ $codigo->id }}"> {{ $codigo->codigo }} - {{ $codigo->actividad }}  </option>
                                                @endforeach                                 
                                            </select>
                                        </div>
                                    </div>

                                    <div class="col-6 col-sm-3 col-md-3 col-lg-3 col-xl-4">
                                        <div class="form-group">
                                            <label>% de comisión</label>
                                            <input type="number" class="form-control" placeholder="% de comisión" ng-model="input.comision">
                                        </div>
                                    </div>

                                    <div class="col-6 col-sm-3 col-md-3 col-lg-3 col-xl-4">
                                        <div class="form-group">
                                            <label>% de empresa</label>
                                            <input type="number" class="form-control" placeholder="% de comisión" ng-model="input.comision_empresa">
                                        </div>
                                    </div>

                                    <div class="col-6 col-sm-3 col-md-3 col-lg-3 col-xl-4">
                                        <div class="form-group">
                                            <label>Gerente</label>
                                            <input type="text" class="form-control" placeholder="Gerente" ng-model="input.gerente">
                                        </div>
                                    </div>

                                    <div class="col-6 col-sm-3 col-md-3 col-lg-3 col-xl-4">
                                        <div class="form-group">
                                            <label>Correo electrónico gerente</label>
                                            <input type="text" class="form-control" placeholder="Correo electrónico" ng-model="input.correo_gerente">
                                        </div>
                                    </div>

                                    <div class="col-6 col-sm-3 col-md-3 col-lg-3 col-xl-4">
                                        <div class="form-group">
                                            <label>Teléfono gerente</label>
                                            <input type="text" class="form-control" placeholder="Teléfono" ng-model="input.telefono_gerente">
                                        </div>
                                    </div>


                                    <div class="col-6 col-sm-3 col-md-3 col-lg-3 col-xl-4">
                                        <div class="form-group">
                                            <label>Fecha de inicio </label>
                                              <div class="input-group date" id="date1" data-target-input="nearest">
                                                  <input autocomplete="off" type="text" class="form-control datetimepicker-input" id="fecha_inicio" data-target="#date1" ng-model="input.fecha_inicio" data-target="#date1" data-toggle="datetimepicker" />
                                                  <div class="input-group-append" data-target="#date1" data-toggle="datetimepicker">
                                                      <div class="input-group-text"><i class="fa fa-calendar"></i></div>
                                                  </div>
                                              </div>
                                        </div>
                                    </div>

                                    <div class="col-6 col-sm-3 col-md-3 col-lg-3 col-xl-4">                                        
                                        <div class="form-group">
                                            <label>Fecha de finalización </label>
                                              <div class="input-group date" id="date2" data-target-input="nearest">
                                                  <input autocomplete="off" type="text" class="form-control datetimepicker-input" id="fecha_fin" data-target="#date2" ng-model="input.fecha_fin" data-target="#date2" data-toggle="datetimepicker" />
                                                  <div class="input-group-append" data-target="#date2" data-toggle="datetimepicker">
                                                      <div class="input-group-text"><i class="fa fa-calendar"></i></div>
                                                  </div>
                                              </div>
                                        </div>
                                    </div>
                                
                                    <div class="col-6 col-sm-3 col-md-3 col-lg-3 col-xl-4">
                                        <div class="form-group">
                                            <label>Cantidad de trabajadores</label>
                                            <input type="text" class="form-control" placeholder="Cantidad de trabajadores" ng-model="input.cantidad_trabajadores">
                                        </div>
                                    </div>

                                    <div class="col-6 col-sm-3 col-md-3 col-lg-3 col-xl-4">
                                        <div class="form-group">
                                            <label>No centros de trabajo</label>
                                            <input type="number" class="form-control" placeholder="No sede" ng-model="input.sedes">
                                        </div>
                                    </div>

                                    <div class="col-6 col-sm-3 col-md-3 col-lg-3 col-xl-4">
                                        <div class="form-group">
                                            <label> Subir logo  en formato jpg, jpge o png</label>     <br>                                       
                                            <a class="btn btn-primary "  style="margin-left:10px" onclick="$('#input').click();"> <i class="fa fa-file-image-o" aria-hidden="true"></i> Cargar archivo </a>
                                            <input type="file" file-input="files" class="form-control" id="input" style="display:none" accept=".jpg, .jpge, .png" >
                                            <button class="btn btn-primary" type="submit" id="sendData" ng-click="validateDoc()" style="display:none">lol</button> 
                                        </div>

                                        <label ng-show="input.photo !== undefined"> Nombre archivo: {[{ input.photo.name}]} </label>
                                    </div>


                                    <div class="col-12 col-sm-12 col-md-12 col-lg-12 col-xl-12">
                                        <p> Seleccione las ciudades </p>
                                        <div style="width:100%; height:200px; overflow: scroll;">
                                            <div class="row">                                                
                                                <div class="col-4 col-sm-3 col-md-3 col-lg-3 col-xl-3" ng-repeat="ciudad in listaCiudades">
                                                    <div class="square" ng-click="selectCiudad( $index)"> 
                                                        <i class="fa fa-check" ng-show="listaCiudades[$index].selected === 'si' && listaCiudades[$index].selected  !== undefined "></i> 
                                                    </div>
                                                    {[{ciudad.nombre}]}
                                                </div>                                           
                                            </div>
                                        </div>
                                    </div>

                                    
                                </div>
                                
                                <div class="row">
                                    <div class="col-12 col-sm-12 col-md-12 col-lg-12 col-xl-12">
                                        <a class="pull-left" href="{{ url('empresas') }}" style='cursor: pointer;'> <i class="fa fa-arrow-left" ></i> Regresar a empresas</a>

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
        </div>
    </div>
@endsection