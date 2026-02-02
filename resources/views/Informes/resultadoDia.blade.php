@extends('template_admin')

@section('content')
    <div class="wrapper" ng-controller="InformesDiaCtrl" >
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
                        <li class="breadcrumb-item"><a >Informes</a></li>
                        <li class="breadcrumb-item active">Generales</li>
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
                                    <div class="col-12 col-sm-12 col-md-12 col-lg-12 col-xl-12 table-responsive">
                                        <table id="example1" class="table table-bordered table-striped">
                                            <thead>
                                            <tr>
                                                <th >Día </th>
                                                <th >Ingreso </th>
                                                <th >Gasto </th>
                                                <th >resultado al día </th>
                                            </tr>
                                            </thead>
                                            <tbody>
                                            <tr ng-repeat="item in resultado">                                              
                                                <td >{[{ item.dia }]}</td>
                                                <td >${[{ item.ingresos | number }]}</td>
                                                <td >${[{ item.gastos | number }]}</td>
                                                <td >${[{ item.gananciaPerdida | number }]}</td>                                              
                                            </tr>

                                            <tfoot >
                                                <tr>
                                                    <th>Total</th>
                                                    <th>${[{totales.totalIngreso | number }]}</th>
                                                    <th>${[{totales.totalGasto | number }]}</th>
                                                    <th>${[{totales.resultado | number }]}</th>

                                                </tr>
                                            </tfoot>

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


    </div>
@endsection