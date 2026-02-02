@extends('template_admin')

@section('content')
    <div class="wrapper">
        @extends('menu')

        @extends('sidebar')
        <div class="content-wrapper" ng-controller="presupuestoCtrl" ng-init="empresas()">
            <section class="content-header">
                <div class="container-fluid">
                  <div class="row mb-2">
                    <div class="col-sm-6">
                      <h1>Nuevo presupuesto</h1>
                    </div>
                    <div class="col-sm-6">
                      <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="#">Dashboard</a></li>
                        <li class="breadcrumb-item ">Presupuesto</li>
                        <li class="breadcrumb-item active">Nuevo presupuesto</li>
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
                                <h6> Carga masiva </h6>
                                <div class="col-12 col-sm-12 col-md-12 col-lg-12 col-xl-12">
                                    <a class="btn btn-primary pull-right"  style="margin-left:10px" onclick="$('#input').click();"> <i class="fa fa-file-excel-o" aria-hidden="true"></i> Cargar archivo </a>
                                    <input type="file" file-input="files" class="form-control" id="input" style="display:none" accept=".xlsx" >
                                    <button class="btn btn-primary" type="submit" id="sendData" ng-click="sendData()" style="display:none">lol</button>

                                    <a class="btn btn-primary pull-right " target="_blank" href="{{ url('plantillas/presupuestos.xlsx') }}"> <i class="fa fa-file-excel-o"></i> Descargar plantilla </a>
                                </div>
                            </div>
                            <hr>
                            <form >
                                <div class="row">

                                    <div class="col-6 col-sm-3 col-md-3 col-lg-3 col-xl-4">
                                        <div class="form-group">
                                            <label>Empresa -cliente</label>
                                            <select class="form-control" id="exampleFormControlSelect1" ng-model="input.empresaId" ng-change="asignarComision()">
                                                <option value="">Selecciona empresa - cliente</option>
                                                <option ng-repeat="row in lista" value="{[{row.id}]}"> {[{row.nombre}]} </option>
                                            </select>
                                        </div>
                                    </div>

                                    <div class="col-6 col-sm-3 col-md-3 col-lg-3 col-xl-4">
                                        <div class="form-group">
                                            <label>Año </label>
                                            <input type="text" class="form-control" placeholder="Año" ng-model="input.ano">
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
                                            <label>Aporte</label>
                                            <input type="text" class="form-control" placeholder="Aporte" ng-model="input.aporte">
                                        </div>
                                    </div>

                                    <div class="col-6 col-sm-3 col-md-3 col-lg-3 col-xl-4">
                                        <div class="form-group">
                                            <label>Comisión VR</label>
                                            <input type="text" class="form-control" placeholder="Comisión VR" ng-model="input.comision">
                                        </div>
                                    </div>

                                    <div class="col-6 col-sm-3 col-md-3 col-lg-3 col-xl-4">
                                        <div class="form-group">
                                            <label>Retención </label>
                                            <input type="text" class="form-control" placeholder="Retención" ng-model="input.retencion" disabled>
                                        </div>
                                    </div>

                                </div>

                                <div class="row">
                                    <div class="col-12 col-sm-12 col-md-12 col-lg-12 col-xl-12">
                                        <a class="pull-left" href="{{ url('presupuestos') }}" style='cursor: pointer;'> <i class="fa fa-arrow-left"></i> Regresar a presupuestos</a>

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
