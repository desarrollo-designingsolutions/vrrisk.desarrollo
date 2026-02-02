
<html lang="en" ng-app="appRisk">
<head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>VR Risk</title>

</head>
<body >


    <div class="row">
        <div class="col-12 col-sm-12 col-md-12 col-lg-12 col-xl-12" style="padding:3em">
            <table width="100%" cellspacing="0" cellpadding="0" border="1">
                <tr>
                    <td width="33%"> 
                        
                    </td>
                    <td width="33%"> 
                        <table width="100%" cellspacing="0" cellpadding="0">
                            <tr>
                                <td style="text-align: center"> PROCESO DE COMPRA </td>
                            </tr>
                            <tr>
                                <td style="text-align: center">  ORDEN DE COMPRA Y/O SERVICIO </td>
                            </tr>
                        </table>
                    </td>
                    <td width="33%">
                        <table width="100%" cellspacing="0" cellpadding="0">
                            <tr>
                                <td> Código </td>
                                <td> {{ $orden->no_cotizacion }} </td>
                            </tr>                            
                            <tr>
                                <td> Fecha </td>
                                <td> {{ $orden->fecha_cotizacion }}  </td>
                            </tr>
                        </table>
                    </td>

                </tr>

                <tr>
                    <td colspan="3">
                        <p style="text-align: center; margin-bottom: 0px !important;"> Direccion: AV Dorado # 69 - 63 Oficina 503 </p>
                        <p style="text-align: center; margin-bottom: 0px !important;"> Teléfonos: 3118946375/3182391857 </p>
                        <p style="text-align: center; margin-bottom: 0px !important;"> Correo eléctronico: calidad@vr-risk.com / miguel.vergara@vr-risk.com </p>
                        <p style="text-align: center; margin-bottom: 0px !important;"> NIT: 900660680-4. Bogotá D.C. </p>
                    </td>
                </tr>

                <tr>
                    <td colspan="3">  
                        <table width="100%" cellspacing="0" cellpadding="0" border="1">
                            <tr>
                                <td style="background-color: #89cff0 !important "> <strong> Proveedor </strong> </td>
                                <td colspan="5"> {{ $proveedor->nombre }}</td>
                            </tr>

                            <tr>
                                <td style="background-color: #89cff0 !important "> <strong> Nit o C.C. </strong> </td>
                                <td > {{$proveedor->nit}} </td>

                                <td style="background-color: #89cff0 !important "> <strong> Teléfono fijo/celular </strong> </td>
                                <td > {{ $proveedor->telefono }} </td>

                                <td style="background-color: #89cff0 !important "> <strong> No. de orden </strong> </td>
                                <td > {{ $orden->id }} </td>
                            </tr>

                            <tr>
                                <td style="background-color: #89cff0 !important "> <strong> Contacto </strong> </td>
                                <td > {{ $proveedor->contacto }} </td>

                                <td style="background-color: #89cff0 !important "> <strong> Ciudad </strong> </td>
                                <td > {{ $proveedor->ciudad }} </td>

                                <td style="background-color: #89cff0 !important "> <strong> Fecha de elaboración: (aaaa/mm/dd)</strong> </td>
                                <td > {{ $orden->fecha_elaboracion  }}</td>
                            </tr>

                            <tr>
                                <td style="background-color: #89cff0 !important "> <strong> Dirección </strong> </td>
                                <td >  {{ $proveedor->direccion }}</td>

                                <td style="background-color: #89cff0 !important "> <strong> Fecha de cotización (dd/mm/aaaa) </strong> </td>
                                <td > {{ $orden->fecha_cotizacion }} </td>

                                <td style="background-color: #89cff0 !important "> <strong> Tipo de persona </strong> </td>
                                <td > {{ $tipoPersona->nombre }}</td>
                            </tr>

                            <tr>
                                <td style="background-color: #89cff0 !important "> <strong> Correo eléctronico </strong> </td>
                                <td >  {{ $proveedor->correo }} </td>

                                <td style="background-color: #89cff0 !important "> <strong> No. de cotización </strong> </td>
                                <td > {{ $orden->no_cotizacion }} </td>

                                <td style="background-color: #89cff0 !important "> <strong> Tipo de orden </strong> </td>
                                <td > {{ $tipoOrden->nombre }} </td>
                            </tr>

                            <tr>
                                <td style="background-color: #89cff0 !important "> <strong> Nombre del cliente </strong> </td>
                                <td colspan="5"> {{ $empresa->nombre }} </td>
                            </tr>

                        </table>
                    </td>
                </tr>

                <tr>
                    <td colspan="3">  
                        <table width="100%" cellspacing="0" cellpadding="0">
                            <tr>
                                <th style="text-align:center; background-color: #89cff0 !important "> Descripción </th>
                                <th style="text-align:center; background-color: #89cff0 !important ">  Cantidad/Dias </th>
                                <th style="text-align:center; background-color: #89cff0 !important "> Vr. Unitario </th>
                                <th style="text-align:center; background-color: #89cff0 !important "> Vr. Total </th>
                            </tr>

                            
                            @foreach($detalle as $row)
                            <tr>
                                <td style="text-align:center">{{ $row->descripcion }}  </td>
                                <td style="text-align:center">{{ $row->horas }}</td>
                                <td style="text-align:center">{{ '$'.number_format($row->valor_unitario ) }}</td>
                                <td style="text-align:center">{{ '$'.number_format($row->valor_total ) }}</td>
                            </tr>
                            @endforeach

                            <tr>
                                <td colspan="2"><strong>Subtotal</strong></td>
                                <td colspan="2">  {{ '$'.number_format($subtotal )}}</td>
                            </tr>
                            <tr>
                                <td colspan="2"><strong>IVA</strong></td>
                                <td colspan="2"> {{ '$'.number_format($iva) }}</td>
                            </tr>
                            <tr>
                                <td colspan="2"><strong>Total</strong></td>
                                <td colspan="2"> {{ '$'.number_format($total) }} </td>
                            </tr>
                        </table>
                    </td>
                </tr>

                <tr>
                    <td colspan="3"> 
                        FORMA DE PAGO A PARTIR DE: Fecha de radicación de la factura y/o cuenta de cobro con el formato de orden de compra y/o servicio de VR RISK LTDA a satisfacción de los trabajos realizados. 
                        Señor proveedor, adjuntar original y copia de la factura junto con los documentos previamente solicitados en la política de proveedores al momento de radicar.
                    </td>
                </tr>

                <tr>
                    <td > <strong> FIRMA AUTORIZADA DE GERENCIA </strong> </td>
                    <td > <strong> VO.BO. COMPRAS </strong>  </td>
                    <td > <strong> FIRMA Y SELLO DEL PROVEEDOR</strong>  </td>
                </tr>

                
                <tr style="height: 50px" >
                    <td > </td>
                    <td >  </td>
                    <td >  </td>
                </tr>
                <tr >
                    <td > <strong> FECHA DE APROBACIÓN </strong>  </td>
                    <td >  </td>
                    <td >  </td>
                </tr>

            </table>
        </div>
    </div>

</body>
</html>
