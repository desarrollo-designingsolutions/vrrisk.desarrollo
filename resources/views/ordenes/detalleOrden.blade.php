@extends('template_admin')

@section('content')
<style>
#table > tbody tr:nth-child(odd) {
  background-color: white;
}

#table > tbody tr:nth-child(even) {
  background-color: #edf0ed;
}

</style>

    <div class="wrapper">
        @extends('menu')

        @extends('sidebar')


        <div class="content-wrapper" >
            <section class="content-header">
                <div class="container-fluid">
                  <div class="row mb-2">
                    <div class="col-sm-6">
                      <h1>Detalle de orden</h1>
                    </div>
                    <div class="col-sm-6">
                      <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="#">Dashboard</a></li>
                        <li class="breadcrumb-item ">Ordenes</li>
                        <li class="breadcrumb-item active">Detalle orden</li>
                      </ol>
                    </div>
                  </div>
                </div><!-- /.container-fluid -->
            </section>
            <section class="content">

                <div class="card">
                    <div class="card-body">
                        <div class="row">
                            <div class="col-12 col-sm-12 col-md-12 col-lg-12 col-xl-12" style="padding-top:1em;padding-rigth:3em">
                                <a class="btn btn-primary" href="{{ url('/orden/detallePdf/'.$ordenId) }}" target="_blank"> Generar PDF </a>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-12 col-sm-12 col-md-12 col-lg-12 col-xl-12" style="margin-top: 2rem;">
                                <table width="100%" border="0" style="margin-bottom: 1rem;">
                                    <tr>
                                        <td width="33%">

                                            @if (isset($empresa->logo) and !empty($empresa->logo))

                                                <img src="/storage/{{ $empresa->logo }}" width="270">
                                            @else
                                                <img src="/storage/logo_vr_risk_aeulnb.png" width="270">
                                            @endif

                                        </td>
                                        <td width="33%" style="text-align:center">
                                        </td>
                                        <td width="33%" style="text-align:right">
                                            <ul style="list-style-type:none; line-height:1em; margin-top:2em">
                                                <li><strong> No. Orden </strong> {{ $orden->consecutivo_id }} </li>
                                                <li><strong> Fecha de elaboración: </strong> {{ $orden->fecha_elaboracion }}  </li>
                                                <li><strong> Fecha de cotización: </strong> {{ $orden->fecha_cotizacion }} </li>
                                            </ul>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td valign="top">
                                            <ul style="list-style-type:none; line-height:1.5em" √>
                                                @if (isset($empresa_financiera) and !empty($empresa_financiera))

                                                <li> {{ $empresa_financiera->nombre  }} </li>
                                                <li> {{ $empresa_financiera->direccion  }} </li>
                                                <li> {{ $empresa_financiera->telefono  }} </li>
                                                <li> {{ $empresa_financiera->correo  }} </li>
                                                <li> NIT {{ $empresa_financiera->nit  }} </li>
                                            @else
                                               <li> AV Dorado # 69 - 63 Oficina 503 </li>
                                                <li> 3160174978 </li>
                                                <li> soporteadministrativo@vr-risk.com </li>
                                                <li>  NIT 900660680-4. Bogotá D.C. </li>
                                            @endif
                                            </ul>
                                        </td>
                                        <td>

                                        </td>
                                        <td>
                                            <ul style="list-style-type:none; line-height:1.5em;" class="text-right">
                                                <li> <strong>Cliente:</strong> {{ $empresa->nombre  }}
                                                    <br> <strong>Proveedor: </strong>{{$proveedor->nombre}}   </li>
                                                <li> {{ $proveedor->direccion }}  </li>
                                                <li> {{  $proveedor->telefono }} </li>
                                                <li> {{ $proveedor->correo }} </li>
                                                <li>  {{ $proveedor->nit }} </li>
                                            </ul>
                                        </td>
                                </table>

                                <table width="100%" border="1" id="table">
                                    <thead>
                                        <tr style="text-align: center" >
                                            <th style="background-color: #294054 !important;padding-top:0.5rem;padding-bottom:0.5rem;color:white;width:25%" > Descripción </th>
                                            <th style="background-color: #294054 !important;color:white;width:10%"> Cantidad / Días </th>
                                            <th style="background-color: #294054 !important;color:white;width:15%" > Vr. Unitario </th>
                                            <th style="background-color: #294054 !important;color:white;width:5%" > IVA </th>
                                            <th style="background-color: #294054 !important;color:white;width:15%" > Retención ICA </th>
                                            <th style="background-color: #294054 !important;color:white;width:15%" > Retención Fuente </th>
                                            <th style="background-color: #294054 !important;color:white;width:15%"> Vr. Total </th>
                                        </tr>
                                    </thead>
                                    <tbody>

                                        @foreach ($detalle as $detail )
                                            <tr style="text-align: center">
                                                <td style="padding-top:0.5rem;padding-bottom:0.5rem;padding-right:5px;padding-left:5px;">{{ $detail['descripcion']}} </td>
                                                <td style="padding-right:5px;padding-left:5px;"> {{ $detail['horas'] }} </td>
                                                <td style="padding-right:5px;padding-left:5px;"> ${{ number_format($detail['valor_unitario']) }}</td>
                                                <td style="padding-right:5px;padding-left:5px;"> {{ number_format($detail['iva_txt']) }} %</td>
                                                <td style="padding-right:5px;padding-left:5px;"> ${{ number_format($detail['ica']) }}</td>
                                                <td style="padding-right:5px;padding-left:5px;"> ${{ number_format($detail['fuente']) }}</td>
                                                <td style="padding-right:5px;padding-left:5px;" class="text-right"> ${{ number_format($detail['total']) }} </td>

                                            </tr>
                                        @endforeach
                                        <tr>
                                            <th></th>
                                            <th></th>
                                            <th></th>
                                            <th></th>
                                            <th></th>
                                            <th style="padding:5px">Subtotal </th>
                                            <th style="padding:5px" class="text-right">${{ number_format($subtotal) }}</th>
                                        </tr>
                                        <tr>
                                            <th></th>
                                            <th></th>
                                            <th></th>
                                            <th></th>
                                            <th></th>
                                            <th style="padding:5px">IVA</th>
                                            <th style=" padding:5px " class="text-right"> ${{ number_format($iva) }}</th>
                                        </tr>

                                        <tr>
                                            <th></th>
                                            <th></th>
                                            <th></th>
                                            <th></th>
                                            <th></th>
                                            <th style="padding:5px">Retención ICA</th>
                                            <th style=" padding:5px " class="text-right"> ${{ number_format($ica) }}</th>
                                        </tr>

                                        <tr>
                                            <th></th>
                                            <th></th>
                                            <th></th>
                                            <th></th>
                                            <th></th>
                                            <th style="padding:5px">Retención Fuente</th>
                                            <th style=" padding:5px " class="text-right"> ${{ number_format($fuente) }}</th>
                                        </tr>
                                        <tr>
                                            <th></th>
                                            <th></th>
                                            <th></th>
                                            <th></th>
                                            <th></th>
                                            <th style="padding:5px">Total</th>
                                            <th style="padding:5px" class="text-right"> ${{ number_format($total) }}</th>
                                        </tr>
                                    <tbody>
                                </table>

                                <table width="100%" style="margin-top: 4em">
                                    <tr>
                                        <td width="20%" align=""></td>
                                        <td width="60%">
                                            <p> FORMA DE PAGO A PARTIR DE: Fecha de radicación de la factura y/o cuenta de cobro con el formato de orden de compra y/o servicio de  @if (isset($empresa_financiera) and !empty($empresa_financiera)) {{ $empresa_financiera->nombre  }} @else VR RISK LTDA @endif a satisfacción de los trabajos realizados.
                                                Señor proveedor, adjuntar original y copia de la factura junto con los documentos previamente solicitados en la política de proveedores al momento de radicar. </p>
                                        </td>
                                        <td width="20%"></td>
                                    </tr>
                                </table>
                                <table width="100%" style="margin-top: 4em">
                                    <tr>
                                        <td width="33%" align="center">
                                            @if (isset($empresa_financiera) and !empty($empresa_financiera))
                                            <p>Firma autorizada {{ $empresa_financiera->nombre  }} </p>
                                            @else
                                            <p>Firma autorizada VR RISK</p>
                                            @endif
                                            <br><br>
                                            <hr style="max-width: 90%">
                                        </td>
                                        <td width="33%" align="center">
                                            <p>	Firma Cliente</p>
                                            <br><br>
                                            <hr style="max-width: 90%">
                                        </td>
                                        <td width="33%" align="center">
                                            <p>	Firma Proveedor</p>
                                            <br><br>
                                            <hr style="max-width: 90%">
                                        </td>
                                    </tr>
                                </table>
                            </div>
                        </div>


                    </div>
                </div>

            </section>


        </div>
    </div>


@endsection
