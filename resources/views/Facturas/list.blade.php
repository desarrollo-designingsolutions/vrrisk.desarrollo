@extends('template_admin')

@section('content')
    <div class="wrapper">
        @extends('menu')

        @extends('sidebar')
        <div class="content-wrapper" ng-controller="facturaListaCtrl" ng-init="getFacturas()">
            <section class="content-header">
                <div class="container-fluid">
                    <div class="row mb-2">
                        <div class="col-sm-6">
                            <h1>Facturas</h1>
                        </div>
                        <div class="col-sm-6">
                            <ol class="breadcrumb float-sm-right">
                                <li class="breadcrumb-item"><a href="#">Dashboard</a></li>
                                <li class="breadcrumb-item active">Facturas</li>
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
                                            <a class="btn btn-primary pull-right" href="{{ url('nueva-factura') }}"><i
                                                    class="fa fa-plus"></i> Agregar factura </a>
                                        </div>
                                    </div>

                                    <div class="row" style="margin-top:2em">
                                        <div class="col-12 col-sm-12 col-md-12 col-lg-12 col-xl-12 table-responsive ">
                                            <table id="example1" class="table table-bordered table-striped">
                                                <thead>
                                                    <tr>
                                                        <th>Id</th>
                                                        <th>No Factura</th>
                                                        <th>Proveedor</th>
                                                        <th>Empresa</th>
                                                        <th>No orden</th>
                                                        <th>Fecha de factura</th>
                                                        <th>Fecha de servicio</th>
                                                        <th> Factura </th>
                                                        <th> Orden </th>
                                                        <th> Seguro </th>
                                                        <th> Estatus </th>
                                                        <th> Editar </th>
                                                        <th> Eliminar </th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <tr ng-repeat="item in lista">
                                                        <td>{[{item.id}]}</td>
                                                        <td>{[{item.no_factura}]}</td>
                                                        <td> {[{item.proveedor_nombre}]} </td>
                                                        <td> {[{item.empresa_nombre}]} </td>
                                                        <td> {[{item.orden_no}]} </td>
                                                        <td> {[{item.fecha_factura}]} </td>
                                                        <td> {[{item.fecha_servicio}]} </td>
                                                        <td class="text-center">
                                                            <a href="/storage/{[{item.documento}]}" style="font-size:15px"
                                                                target="_blank" title="Factura"><i
                                                                    class="fa fa-file-pdf"></i> </a>
                                                        </td>
                                                        <td class="text-center">
                                                            <a href="/storage/{[{item.documento_orden}]}"
                                                                style="font-size:15px" target="_blank" title="Factura"><i
                                                                    class="fa fa-file-pdf"></i> </a>
                                                        </td>

                                                        <td class="text-center">
                                                            <a href="/storage/{[{item.documento_seguro}]}"
                                                                style="font-size:15px" target="_blank" title="Factura"><i
                                                                    class="fa fa-file-pdf"
                                                                    ng-show="item.documento_seguro != ''"></i> </a>
                                                        </td>

                                                        <td class=" text-center badge btn-small"
                                                            ng-class="{'badge-warning': item.status == 'pendiente'  ,
                                                'badge-success': item.status == 'aprobado',
                                                'badge-danger ': item.status == 'rechazado',
                                                'badge-danger ': item.status == 'eliminada', }">

                                                            {[{
                                                            (item.status == 'pendiente') ?
                                                            'Pendiente': (item.status == 'aprobado') ? 'Aprobado':
                                                            (item.status == 'rechazado')?'Rechazado':'Eliminada' }]}


                                                        </td>

                                                        <td>
                                                            <a class="btn btn-primary btn-xs"
                                                                ng-show="item.status !== 'eliminada' "
                                                                href="{{ url('factura/detalle') }}/{[{item.id}]}"> <i
                                                                    class="fa fa-pencil"></i> Editar</a>
                                                        </td>

                                                        <td>
                                                            <a class="btn btn-danger btn-xs"
                                                                ng-show="item.status !== 'eliminada' "
                                                                ng-click="eliminarRow(item.id)"> <i class="fa fa-trash"></i>
                                                                Elimar</a>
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
