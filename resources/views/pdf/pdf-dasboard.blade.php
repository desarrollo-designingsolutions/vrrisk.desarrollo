<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>VR Risk</title>

</head>
<style>
    @page {
		margin-left: 0;
		margin-right: 0;
		margin-top: 0;
		margin-bottom:0;
	}
    table tbody tr:nth-child(even) {
        background: transparent;
    }

    table thead {
        background: #89cff0;
        color: #000;
        font-size: 18px;
    }
    .imagen1
    {
        width: 100%;
        height: 100%;
        padding: 0;
    }
    .parrafo1
    {
        position: absolute;
        text-align: center;
        color: white;
        font-size: 55px;
        margin-top: 100px;
        padding: 180px;
    }
    .imagenFondo
    {
        background-image: url('https://vrrisk.desarrollo.com.co/image/fondo2.png');
        background-size: cover;
        background-repeat: no-repeat;
    }
    .page-break {
        page-break-after: always;
    }
    .img1
    {
        width: 700px;
        margin-left: -2em;
        margin-top: -9em;
    }
    .img2
    {
        margin-left: 320px;
        margin-top: -30px;
    }
</style>
<body class="imagenFondo">
    <h1 class="parrafo1">RESUMEN FINANCIERO <br> {{ $empresa->nombre }} A  {{ $year }}</h1>
    <img class="imagen1" src="https://vrrisk.desarrollo.com.co/image/fondo1.png" alt="">
    <table width="100%" border="0">
        <tr>
            <td width="33%"> <img src="https://vrrisk.desarrollo.com.co/image/logo.png" width="270"> </td>


            <td width="66%" colspan="2" style="text-align:center">
                <h3> Resumen Financiero {{ $empresa->nombre }} </h3>
            </td>
        </tr>
    </table>

    <div style="width:100%; ">
        <div style="width:50%;float: left;">
            <table width="90%" border="1" style="margin-top: 4em;margin-bottom: 2em; padding:10px; margin-left: 10px;">
                <thead>
                    <tr>
                        <th width="20%" style="text-align: center; background: #042b72; color: white;">Periodo</th>
                        {{--<th width="20%" style="text-align: center; background: #042b72; color: white;">Aporte</th>--}}
                        {{-- <th width="20%" style="text-align: center; background: #042b72; color:white;">Comisión VR </th> --}}
                        {{-- <th width="20%" style="text-align: center; background: #042b72; color: white;">Retención </th>--}}
                        <th width="20%" style="text-align: center; background: #042b72; color:white;">Neto VR</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($presupuestoList as $presupuesto)
                        <tr>
                            <td style="text-align: center;">{{ $presupuesto['mes'] }}</td>
                            <!--<td style="text-align: center">{{ number_format($presupuesto['aporte']) }}</td>-->
                            {{-- <td style="text-align: center"> {{ number_format($presupuesto['comision_total']) }}</td> --}}
                            {{-- <td style="text-align: center"> {{ number_format($presupuesto['retencion_total'])  }}</td>--}}
                            <td style="text-align: center;"> {{ number_format($presupuesto['netoTotal']) }}</td>
                        </tr>
                    @endforeach
                </tbody>

                <tfoot>
                    <tr>
                        <th style="background: #042b72; color: white;"> Total </th>
                        <!--<th> {{ number_format($totalAporte) }} </th>-->
                        {{-- <th> {{ number_format($totalComision) }} </th> --}}
                        {{-- <th> {{ number_format($totalRetencion) }} </th> --}}
                        <th> {{ number_format($data['totalPresupuestoCurrent'], 2) }} </th>
                    </tr>
                </tfoot>
            </table>

        </div>
        <div style="width:47%;float: left;">
            <table width="100%" border="0" style="margin-top: 10em;margin-bottom: 2em; padding:10px; border:0px;float: left;" cellspacing="0" cellpadding="0">
                <thead>
                    <tr>
                        <td>
                        <img class="img1" src="{{ $imagen }}">
                        <td>
                    </tr>
                </thead>
            </table>
        </div>
    </div>

    <div class="page-break" style="display: flex;  width:100%; margin-top: 40px;">
        <table border="1" width="40%" border="0" style="margin-top: 25em;margin-bottom: 2em; padding: 10px;">
            <tbody>
                <tr>
                    <tr>
                        <th style="padding:5px;text-align:left; background: #042b72; color: white;">Reinversión definida</th>
                        <td style="padding:5px; background: #042b72; color: white;"> {{ $data['comision_empresa'] }}%</td>
                    </tr>
                    <tr>
                        <th style="padding:5px;text-align:left; background: #042b72; color: white;">Reinversion real</th>
                        <td style="padding:5px; background: #042b72; color: white;">{{ $data['reinversion_real'] }}%</td>
                    </tr>
                    <tr>
                        <th style="padding:5px;text-align:left; background: #042b72; color: white;">Ejecución proyectada</th>
                        <td style="padding:5px; background: #042b72; color: white;"> {{ number_format($data['ejecucion_proyectada']) }}</td>
                    </tr>
                    <tr>
                        <th style="padding:5px;text-align:left; background: #042b72; color: white;">Ejecución real</th>
                        <td style="padding:5px; background: #042b72; color: white;">{{ number_format($data['valor_costo_total']) }}</td>
                    </tr>
                </tr>
        </table>
    </div>


    <div class="page-break" style="display: flex; flex-direction: row-reverse">
        <table width="100%" border="1" style="margin-top: 2em;margin-bottom: 2em; padding: 10px;">
            <thead>
                <tr>
                    <th width="20%" style="text-align: center; background-color: #89cff0; background: #042b72; color: white; "> Programas</th>
                    <th width="20%" style="text-align: center; background-color: #89cff0; background: #042b72; color: white;"> Porcentaje</th>
                    <th width="20%" style="text-align: center; background-color: #89cff0; background: #042b72; color: white;"> Total costo actividades</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($ordenActividades as $actividad)
                    @if($actividad['totalActividad'] > 0)
                    <tr>
                        <td>{{ $actividad['actividad'] }}</td>
                        <td>{{ $actividad['porcentaje'] }}% </td>
                        <td> {{ number_format($actividad['totalActividad']) }}</td>
                    </tr>
                    @endif
                @endforeach
            </tbody>
        </table>
    </div>
    <div width="100%" style="text-align: center">
        <h3> Cronograma de trabajo</h3>
    </div>

    <table class="page-break" width="100%" border="1" style="margin-top: 1em;">
        <thead>
            <tr>
                <th style="text-align: center; background: #042b72; color: white; font-size:12px; " colspan="1"> No. Orden </th>
                <th style="text-align: center; background: #042b72; color: white; font-size:12px; " colspan="1"> Actividad específica</th>
                <th style="text-align: center; background: #042b72; color: white; font-size:12px; " colspan="1"> Descripción</th>
                <th style="text-align: center; background: #042b72; color: white; font-size:12px; " colspan="1"> Horas al año</th>
                <th style="text-align: center; background: #042b72; color: white; font-size:12px; " colspan="1"> Período inicial</th>
                <th style="text-align: center; background: #042b72; color: white; font-size:12px; " colspan="1"> Período final</th>
                <th style="text-align: center; background: #042b72; color: white; font-size:12px; " colspan="1"> Prestador</th>
                <th style="text-align: center; background: #042b72; color: white; font-size:12px; " colspan="1"> Valor hora</th>
                <th style="text-align: center; background: #042b72; color: white; font-size:12px; " colspan="1"> Valor total horas de asesoria</th>
                <th style="text-align: center; background: #042b72; color: white; font-size:12px; " colspan="1"> IVA</th>
                <th style="text-align: center; background: #042b72; color: white; font-size:12px; " colspan="1"> Costo total actividad</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($tmpOrder as $order)
                <tr>
                    <td style="padding:3px; font-size: 12px;">{{ $order['consecutivo_id'] }}</td>
                    <td style="padding:3px; font-size: 12px;">{{ $order['actividad_especifica_nombre']  }}</td>
                    <td style="padding:3px; font-size: 12px;">{{ $order['descripcion']  }}</td>
                    <td style="padding:3px; font-size: 12px;">{{ $order['horas']  }}</td>
                    <td style="padding:3px; font-size: 10px;">{{ $order['fecha_cotizacion']  }}</td>
                    <td style="padding:3px; font-size: 10px;">{{ $order['fecha_elaboracion']  }}</td>
                    <td style="padding:3px; font-size: 12px;">{{ $order['proveedor_nombre']  }}</td>
                    <td style="padding:3px; font-size: 12px;">{{ number_format($order['valor_unitario']) }} </td>
                    <td style="padding:3px; font-size: 12px;">{{ number_format($order['valor_total']) }} </td>
                    <td style="padding:3px; font-size: 12px;">{{ number_format($order['iva_total']) }} </td>
                    <td style="padding:3px; font-size: 12px;">{{ number_format($order['valor_total_actividad']) }} </td>
                </tr>
            @endforeach
        </tbody>
    </table>
     <div>
            <img class="" src="{{ $imagen2 }}">
            <table width="80%" border="1" style="margin-top: 2em;margin-bottom: 2em; padding: 10px; margin-left:100px;">
                <thead>
                    <tr>
                        <th width="20%" style="text-align: center; background-color: #89cff0; background: #042b72; color: white; font-size: 12px; "> Presupuesto VR {{ $data['anoActual'] }}</th>
                        <th width="20%" style="text-align: center; background-color: #89cff0; background: #042b72; color: white;font-size: 12px;"> Presupuesto VR {{ $data['anoAnterior'] }}</th>
                        <th width="20%" style="text-align: center; background-color: #89cff0; background: #042b72; color: white; font-size: 12px;"> Total</th>
                        <th width="20%" style="text-align: center; background-color: #89cff0; background: #042b72; color: white; font-size: 12px;"> Actividades Aprobadas</th>
                        <th width="20%" style="text-align: center; background-color: #89cff0; background: #042b72; color: white; font-size: 12px;"> Disponible</th>
                    </tr>
                </thead>
                <tbody>
                        <tr>
                            <td style="font-size: 12px; text-align: center;"> ${{ number_format($presupuesto2022, 0) }}</td>
                            <td style="font-size: 12px; text-align: center;"> ${{ number_format($presupuesto2021, 0) }}</td>
                            <td style="font-size: 12px; text-align: center;"> ${{ number_format($presupuestoTotal, 0) }}</td>
                            <td style="font-size: 12px; text-align: center;"> ${{ number_format($totalActividad, 0) }}</td>
                            <td style="font-size: 12px; text-align: center;"> ${{ number_format($disponible, 0) }}</td>
                        </tr>
                </tbody>
            </table>
        </div>

</body>

</html>
