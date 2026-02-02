@extends('template_admin')

@section('content')
    <div class="wrapper" ng-controller="InformesClientesCtrl" >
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
                                          <label class="sr-only" for="inlineFormInputName">Cliente / Proveedor</label>
                                          <select class="form-control" id="" ng-model="filter.cliente_proveedor_id">
                                            <option value="">Selecciona cliente o proveedor</option>
                                            @foreach ($clientes as $cliente)
                                              <option value="{{$cliente->id}}"> {{ $cliente->nombre }}</option>                                                  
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

                                


                                <div class="row" style="margin-top:2em" ng-show="resultVisible === 'si' ">                                                                    
                                    <div class="col-12 col-sm-12 col-md-12 col-lg-12 col-xl-12 table-responsive">
                                        <table id="example1" class="table table-bordered table-striped">
                                            <thead>
                                            <tr>
                                                <th >Flujo de caja </th>
                                                <th ng-repeat="item in resultado ">{[{ item.mes }]}</th>
                                                <th> Acumulado </th>
                                            </tr>
                                            </thead>
                                            <tbody>
                                            <tr ng-repeat="item in listaCentros">
                                              <tr> 
                                                <td> Saldo inicial </td> 
                                                <td ng-repeat="item in resultado ">${[{ item.saldo_inicial | number }]}</td>
                                                <td >${[{ totales.acumulado_saldo_inicial | number  }]}</td>
                                              </tr>
                                              <tr> 
                                                <td> Ingreso </td> 
                                                <td ng-repeat="item in resultado ">${[{ item.ingresos | number }]}</td>
                                                <td >${[{ totales.acumulado_ingresos | number  }]}</td>                                                
                                              </tr>
                                              <tr> 
                                                <td> Gastos </td> 
                                                <td ng-repeat="item in resultado ">${[{ item.gastos | number}]}</td>
                                                <td >${[{ totales.acumulado_gastos | number  }]}</td>
                                              </tr>
                                              <tr> 
                                                <td> Ganancia / Pérdida </td> 
                                                <td ng-repeat="item in resultado ">${[{ item.gananciaPerdida | number}]}</td>
                                                <td >${[{ totales.acumulado_gananciaPerdida | number  }]}</td>
                                              </tr>
                                              <tr> 
                                                <td> Acumulado </td> 
                                                <td ng-repeat="item in resultado ">${[{ item.acumulado | number}]}</td>
                                                <td >${[{ totales.acumulado_total | number  }]}</td>
                                              </tr>
                                              <tr> 
                                                <td> Rentabilidad </td> 
                                                <td ng-repeat="item in resultado ">{[{ item.rentabilidad }]}% </td>
                                                <td >{[{ totales.acumulado_rentabilidad | number  }]}% </td>
                                              </tr>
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


    </div>
@endsection