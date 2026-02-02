@extends('template_admin')

@section('content')
    <div class="wrapper">
        @extends('menu')
    
        @extends('sidebar')

        <div class="content-wrapper" ng-controller="listaOrdenesCtrl" ng-init="listaOrdenes()">
            <section class="content-header">
                <div class="container-fluid">
                  <div class="row mb-2">
                    <div class="col-sm-6">
                      <h1>Ordenes</h1>
                    </div>
                    <div class="col-sm-6">
                      <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="#">Dashboard</a></li>
                        <li class="breadcrumb-item active">Ordenes</li>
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
                                        <a class="btn btn-primary pull-right" href="{{ url('nueva-orden') }}"><i class="fa fa-plus"></i> Agregar orden </a>
                                    </div>
                                </div>

                                <div class="row" style="margin-top:2em">                                                                        
                                    <div class="col-12 col-sm-12 col-md-12 col-lg-12 col-xl-12 table-responsive ">
                                        <table id="example1" class="table table-bordered table-striped">
                                            <thead>
                                            <tr>
                                                <th >Id</th>
                                                <th>Consecutivo Id</th>
                                                <th>Proveedor</th>
                                                <th>Empresa</th>
                                                <th>Fecha de cotización</th>
                                                <th>Estado</th>
                                                <th>Ver</th>
                                                <th>Editar</th>
                                                <th>Eliminar</th>
                                            </tr>
                                            </thead>
                                            <tbody>
                                            <tr ng-repeat="item in lista" >
                                                <td>{[{item.id}]}</td>
                                                <th>{[{item.consecutivo_id}]}</th>
                                                <td>{[{item.proveedor_nombre}]}</td>
                                                <td>
                                                    {[{item.empresa_nombre}]}
                                                </td>
                                                <td> {[{item.fecha_cotizacion}]}</td>
                                                <td class=" text-center badge btn-small" ng-class="{'badge-warning': item.status == 'pendiente'  , 'badge-success': item.status == 'paid', 'badge-danger ': item.status == 'eliminada' }" >
                                                    {[{ (item.status == 'pendiente') ? 'Pendiente': (item.status == 'paid') ? 'Pagado': 'Eliminada'   }]}
                                                    
                                                </td>
                                                <td> 
                                                    <a ng-show="item.status !== 'eliminada' "
                                                    href="{{ url('/orden/detalle/') }}/{[{item.id}]}" class="btn btn-success text-center"> <i class="fa fa-eye" title="Ver detallde de empresa"></i> Ver </a>                                                        
                                                    
                                                </td>
                                                <td> 
                                                    <a 
                                                    ng-show="item.status !== 'eliminada' "
                                                    href="{{ url('/orden/detalle-editar/') }}/{[{item.id}]}" class="btn btn-primary "> <i class="fa fa-pencil" title="Ver detalle de de empresa"></i> Edición </a>                                                        
                                                </td>
                                                <td> 
                                                    <button ng-click="deleteRow(item.id)" ng-show="item.status !== 'eliminada' " 
                                                    class="btn btn-danger "> <i class="fa fa-trash" title="Elimnar  de empresa"></i> Eliminar </button> 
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
    </div>
@endsection