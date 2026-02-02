<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\Response;
use App\Models\Empresas;
use App\Models\Usuarios;
use App\Models\Ordenes;
use App\Models\OrdenDetalle;
use App\Models\Proveedores;
use App\Models\TipoPersona;
use App\Models\TipoActividad;
use App\Models\Profesional;
use App\Models\tipoOrden;
use Codedge\Fpdf\Fpdf\Fpdf;
use App\Models\EmpresasFinanciero;



class OrdenesController extends Controller
{
    public function index()
    {
        $config = [];
        $config['menu'] = 'ordenes';
        $config['submenu'] = 'lista-orden';
        return view('ordenes.list', $config);
    }

    public function add()
    {
        $config = [];
        $config['menu'] = 'ordenes';
        $config['submenu'] = 'nuevo-orden';
        $config['empresasFinanciero'] = EmpresasFinanciero::all();
        return view('ordenes.form', $config);
    }

    public function edicion($id)
    {
        $config = [];
        $config['menu'] = 'ordenes';
        $config['submenu'] = 'nuevo-orden';
        $config['ordenId'] = $id;

        $orden = Ordenes::where('id', $id)->first();
        $config['orden'] = $orden;
        $empresa = Empresas::where('id', $orden->empresa_id)->first();
        $config['empresa'] = $empresa;
        $proveedor = Proveedores::where('id', $orden->proveedor_id)->first();
        $config['proveedor'] = $proveedor;

        $detalleOrden = OrdenDetalle::where('orden_id', $orden->id)->get();
        $config['detalle'] = $detalleOrden;

        $tipoPersona = TipoPersona::where('id', $proveedor->tipo_persona)->first();
        $config['tipoPersona'] = $tipoPersona;

        $tipoOrden = tipoOrden::where('id', $orden->tipo_orden)->first();
        $config['tipoOrden'] = $tipoOrden;
        $config['empresasFinanciero'] = EmpresasFinanciero::all();

        return view('ordenes.formEdit', $config);
    }

    public function info($id)
    {

        $config = [];
        $config['menu'] = 'ordenes';
        $config['submenu'] = 'nuevo-orden';
        $config['ordenId'] = $id;
        $orden = Ordenes::where('id', $id)->first();
        $config['orden'] = $orden;
        $empresa = Empresas::where('id', $orden->empresa_id)->first();
        $config['empresa'] = $empresa;
        $empresa_financiera = EmpresasFinanciero::where('id', $orden->empresa_financiera_id)->first();
        $config['empresa_financiera'] = $empresa_financiera;
        $proveedor = Proveedores::where('id', $orden->proveedor_id)->first();
        $config['proveedor'] = $proveedor;

        $detalleOrden = OrdenDetalle::where('orden_id', $orden->id)->get();
        //$config['detalle'] = $detalleOrden;

        $tipoPersona = TipoPersona::where('id', $proveedor->tipo_persona)->first();
        $config['tipoPersona'] = $tipoPersona;

        $tipoOrden = tipoOrden::where('id', $orden->tipo_orden)->first();
        $config['tipoOrden'] = $tipoOrden;

        $total = 0;
        $subtotal = 0;
        $iva = 0;
        $ica = 0;
        $fuente = 0;

        $detalle = [];

        foreach ($detalleOrden as $row) {
            $item = [];
            $item['descripcion'] = $row->descripcion;
            $item['iva_txt'] = $row->iva;
            $item['horas'] = $row->horas;
            $item['valor_unitario'] = $row->valor_unitario;
            $item['valor_neto'] = $row->horas * $row->valor_unitario;

            $item['iva'] = 0;
            if ($row->iva) {
                $item['iva'] = ($item['valor_neto'] * $row->iva) / 100;
            }

            $item['ica'] = 0;
            if ($orden->retencion_ica) {
                $item['ica'] = (($orden->retencion_ica) * $item['valor_neto']);
            }

            $item['fuente'] = 0;
            if ($orden->retencion_fuente) {
                $item['fuente'] = (($orden->retencion_fuente) * $item['valor_neto']) / 100;
            }

            $item['total_retenciones'] = $item['ica'] + $item['fuente'];
            $item['subtotal'] = $item['valor_neto'] - $item['total_retenciones'];
            $item['total'] = $item['subtotal'] + $item['iva'];

            $total      += $item['total'];
            $subtotal   += $item['subtotal'];
            $iva        += $item['iva'];
            $ica        += $item['ica'];
            $fuente     += $item['fuente'];
            $detalle[] = $item;
        }

        $config['total']    = $total;
        $config['subtotal'] = $subtotal;
        $config['iva']      = $iva;
        $config['ica']      = $ica;
        $config['fuente']   = $fuente;
        $config['detalle']  = $detalle;
        $config['ordenId']  = $id;

        return view('ordenes.detalleOrden', $config);
    }

    public function infoHtml($id)
    {

        $tempDir = storage_path('app/mpdf');

        if (!is_dir($tempDir)) {
            mkdir($tempDir, 0775, true);
        }

        $mpdf = new \Mpdf\Mpdf([
            'tempDir' => $tempDir,
        ]);
        $config = [];
        $config['menu'] = 'ordenes';
        $config['submenu'] = 'nuevo-orden';
        $config['ordenId'] = $id;
        $orden = Ordenes::where('id', $id)->first();
        $config['orden'] = $orden;

        $empresa = Empresas::where('id', $orden->empresa_id)->first();
        $config['empresa'] = $empresa;
        $empresa_financiera = EmpresasFinanciero::where('id', $orden->empresa_financiera_id)->first();
        $config['empresa_financiera'] = $empresa_financiera;
        $proveedor = Proveedores::where('id', $orden->proveedor_id)->first();
        $config['proveedor'] = $proveedor;

        $detalleOrden = OrdenDetalle::where('orden_id', $orden->id)->get();
        $config['detalle'] = $detalleOrden;

        $tipoPersona = TipoPersona::where('id', $proveedor->tipo_persona)->first();
        $config['tipoPersona'] = $tipoPersona;

        $tipoOrden = tipoOrden::where('id', $orden->tipo_orden)->first();
        $config['tipoOrden'] = $tipoOrden;

        $total = 0;
        $subtotal = 0;
        $iva = 0;
        $ica = 0;
        $fuente = 0;

        $detalle = [];
        foreach ($detalleOrden as $row) {
            $item = [];
            $item['descripcion'] = $row->descripcion;
            $item['iva_txt'] = $row->iva;
            $item['horas'] = $row->horas;
            $item['valor_unitario'] = $row->valor_unitario;
            $item['valor_neto'] = $row->horas * $row->valor_unitario;

            $item['iva'] = 0;
            if ($row->iva) {
                $item['iva'] = ($item['valor_neto'] * $row->iva) / 100;
            }

            $item['ica'] = 0;
            if ($orden->retencion_ica) {
                $item['ica'] = ($orden->retencion_ica * $item['valor_neto']) / 100;
            }

            $item['fuente'] = 0;
            if ($orden->retencion_fuente) {
                $item['fuente'] = ($orden->retencion_fuente * $item['valor_neto']) / 100;
            }

            $item['total_retenciones'] = $item['ica'] + $item['fuente'];
            $item['subtotal'] = $item['valor_neto'] - $item['total_retenciones'];
            $item['total'] = $item['subtotal'] + $item['iva'];

            $total      += $item['total'];
            $subtotal   += $item['subtotal'];
            $iva        += $item['iva'];
            $ica        += $item['ica'];
            $fuente     += $item['fuente'];
            $detalle[] = $item;
        }


        $config['total']    = $total;
        $config['subtotal'] = $subtotal;
        $config['iva']      = $iva;
        $config['ica']      = $ica;
        $config['fuente']   = $fuente;
        $config['detalle']  = $detalle;
        $config['ordenId']  = $id;

        $html = '';
        $html .= '<html lang="en" >';
        $html .= '<head>';
        $html .= '<meta charset="utf-8">';
        $html .= '<meta name="viewport" content="width=device-width, initial-scale=1">';
        $html .= '<title>VR Risk</title>';
        $html .= '</head>';
        $html .= '<body > ';
        $html .= '<table width="100%" border="0" style="margin-bottom: 1rem;">';
        $html .= '<tr> ';
        if (isset($empresa->logo) and !empty($empresa->logo)) {
            $html .= '<td width="33%"> <img src="/storage/' . $empresa->logo . '" width="270">';
        } else {
            $html .= '<td width="33%"> <img src="/storage/logo_vr_risk_aeulnb.png" width="270">';
        }

        $html .= '<td width="66%" colspan="2" style="text-align:right" valign="top"> 	';
        $html .= '        <strong> No. Orden </strong> ' . $orden->consecutivo_id . ' <br>';
        $html .= '        <strong> Fecha elaboración: </strong> ' . $orden->fecha_cotizacion . ' <br>';
        $html .= '        <strong> Fecha cotización: </strong> ' . $orden->fecha_cotizacion . ' <br>';
        $html .= '</td>';
        $html .= '</tr>';
        $html .= '<tr>';
        $html .= '<td  ©style="padding-top=2em" width="33%"> ';
        if (isset($empresa_financiera) and !empty($empresa_financiera)) {
            $html .= $empresa_financiera->nombre . ' <br>';
            $html .= $empresa_financiera->direccion . ' <br>';
            $html .= $empresa_financiera->telefono . ' <br>';
            $html .= $empresa_financiera->correo . ' <br>';
            $html .= $empresa_financiera->nit . ' <br>';
        } else {
            $html .= '        AV Dorado # 69 - 63 Oficina 503 <br>';
            $html .= '        3160174978 <br>';
            $html .= '        soporteadministrativo@vr-risk.com <br>';
            $html .= '        NIT 900660680-4. Bogotá D.C. <br>';
        }
        $html .= '</td>';
        $html .= '<td width="33%">';
        $html .= '</td>';
        $html .= '<td valign="top" width="33%"> ';
        $html .= '<strong>Cliente:</strong> ' . $empresa->nombre . '<br> <strong>Proveedor: </strong> ' . $proveedor->nombre . ' <br> ';
        $html .= ' ' . $proveedor->direccion . ' <br>';
        $html .=  $proveedor->telefono . ' <br>';
        $html .= ' ' . $proveedor->correo . '  <br>';
        $html .= ' NIT ' . $proveedor->nit . ' <br>';
        $html .= '         <strong>Tipo de persona: </strong> ' . $tipoPersona->nombre . '   <br> <strong>Tipo de orden:</strong>- ' . $tipoOrden->nombre . ' <br><br><br><br>';
        $html .= '</td>';
        $html .= '</table>';
        $html .= '<table width="100%" border ="1" id="table">';
        $html .= '<thead>';
        $html .= '<tr style="text-align: center">';
        $html .= '<th style="background-color: #294054 !important;padding-top:0.5rem;padding-bottom:0.5rem;color:white;" > Descripción </th>';
        $html .= '    <th style="background-color: #294054 !important;color:white;"> Cantidad / Días </th>';
        $html .= '<th style="background-color: #294054 !important;color:white;" > Vr. Unitario </th>';
        $html .= '<th style="background-color: #294054 !important;color:white;" > IVA </th>';
        $html .= '<th style="background-color: #294054 !important;color:white;" > Retención ICA </th>';
        $html .= '<th style="background-color: #294054 !important;color:white;" > Retención Fuente </th>';
        $html .= '    <th style="background-color: #294054 !important;color:white;"> Vr. Total </th>';
        $html .= '</tr>';
        $html .= '</thead>';
        $html .= '<tbody>';
        foreach ($detalle as $index => $detail) {
            $html .= '<tr>';
            if (($index == 0) || ($index % 2 == 0)) {
                $html .= '    <td style="padding-top:0.5rem;padding-bottom:0.5rem;padding-right:5px;padding-left:5px;background-color: white !important;text-align: center"> ' . $detail['descripcion'] . '  </td>';
                $html .= '<td style="padding-right:5px;padding-left:5px;background-color: white !important;text-align: center"> ' . $detail['horas'] . ' </td>';
                $html .= '    <td style="padding-right:5px;padding-left:5px;background-color: white !important;text-align: center"> ' . '$' . number_format($detail['valor_unitario']) . '</td>';
                $html .= '    <td style="padding-right:5px;padding-left:5px;background-color: white !important;text-align: center"> ' . number_format($detail['iva_txt']) . '%</td>';
                $html .= '    <td style="padding-right:5px;padding-left:5px;background-color: white !important;text-align: center"> $' . number_format($detail['ica']) . '</td>';
                $html .= '    <td style="padding-right:5px;padding-left:5px;background-color: white !important;text-align: center"> $' . number_format($detail['fuente']) . '</td>';
                $html .= '    <td style="padding-right:5px;padding-left:5px;background-color: white !important;text-align: center"> ' . '$' . number_format(($detail['total'])) . ' </td>';
            } else {
                $html .= '    <td style="padding-top:0.5rem;padding-bottom:0.5rem;padding-right:5px;padding-left:5px;background-color: #edf0ed !important;text-align: center"> ' . $detail['descripcion'] . '  </td>';
                $html .= '<td style="padding-right:5px;padding-left:5px;background-color: #edf0ed !important;text-align: center"> ' . $detail['horas'] . ' </td>';
                $html .= '    <td style="padding-right:5px;padding-left:5px;background-color: #edf0ed !important;text-align: center"> ' . '$' . number_format($detail['valor_unitario']) . '</td>';
                $html .= '    <td style="padding-right:5px;padding-left:5px;background-color: #edf0ed !important;text-align: center"> ' . number_format($detail['iva_txt']) . '%</td>';
                $html .= '    <td style="padding-right:5px;padding-left:5px;background-color: #edf0ed !important;text-align: center"> $' . number_format($detail['ica']) . '</td>';
                $html .= '    <td style="padding-right:5px;padding-left:5px;background-color: #edf0ed !important;text-align: center"> $' . number_format($detail['fuente']) . '</td>';
                $html .= '    <td style="padding-right:5px;padding-left:5px;background-color: #edf0ed !important;text-align: center"> ' . '$' . number_format(($detail['total'])) . ' </td>';
            }
            $html .= '</tr>';
        }
        $html .= '<tr>';
        $html .= '    <th></th>';
        $html .= '    <th></th>';
        $html .= '    <th></th>';
        $html .= '    <th></th>';
        $html .= '    <th></th>';
        $html .= '    <th style="padding:5px">Subtotal</th>';
        $html .= '    <th style="text-align:right;padding:5px">$' . number_format($subtotal) . '</th>';
        $html .= '</tr>';
        $html .= '<tr>';
        $html .= '    <th></th>';
        $html .= '    <th></th>';
        $html .= '    <th></th>';
        $html .= '    <th></th>';
        $html .= '    <th></th>';
        $html .= '    <th style="padding:5px">IVA</th>';
        $html .= '    <th style="text-align:right;padding:5px">$' . number_format($iva) . '</th>';
        $html .= '</tr>';
        $html .= '<tr>';
        $html .= '    <th></th>';
        $html .= '    <th></th>';
        $html .= '    <th></th>';
        $html .= '    <th></th>';
        $html .= '    <th></th>';
        $html .= '    <th style="padding:5px">Retención ICA</th>';
        $html .= '    <th style="text-align:right;padding:5px">$' . number_format($ica) . '</th>';
        $html .= '</tr>';
        $html .= '<tr>';
        $html .= '    <th></th>';
        $html .= '    <th></th>';
        $html .= '    <th></th>';
        $html .= '    <th></th>';
        $html .= '    <th></th>';
        $html .= '    <th style="padding:5px">Retención Fuente</th>';
        $html .= '    <th style="text-align:right;padding:5px">$' . number_format($fuente) . '</th>';
        $html .= '</tr>';
        $html .= '<tr>';
        $html .= '    <th></th>';
        $html .= '    <th></th>';
        $html .= '    <th></th>';
        $html .= '    <th></th>';
        $html .= '    <th></th>';
        $html .= '    <th style="padding:5px">Total</th>';
        $html .= '    <th style="text-align:right;padding:5px"> $ ' . number_format($total) . '</th>';
        $html .= '</tr>';
        $html .= '<tbody>';
        $html .= '</table>';
        $html .= '<table width="100%" style="margin-top: 4em">';
        $html .= '<tr>';
        $html .= '<td width="5%" align=""></td>';
        $html .= '<td width="90%">';
        if (isset($empresa_financiera) and !empty($empresa_financiera)) {
            $html .= '    <p> FORMA DE PAGO A PARTIR DE: Fecha de radicación de la factura y/o cuenta de cobro con el formato de orden de compra y/o servicio de ' . $empresa_financiera->nombre . ' a satisfacción de los trabajos realizados. ';
        } else {
            $html .= '    <p> FORMA DE PAGO A PARTIR DE: Fecha de radicación de la factura y/o cuenta de cobro con el formato de orden de compra y/o servicio de VR RISK LTDA a satisfacción de los trabajos realizados. ';
        }
        $html .= '        Señor proveedor, adjuntar original y copia de la factura junto con los documentos previamente solicitados en la política de proveedores al momento de radicar. </p>';
        $html .= '</td>';
        $html .= '<td width="5%"></td>';
        $html .= '</tr>';
        $html .= '</table>';

        $html .= '<table width="100%" style="margin-top: 4em">';
        $html .= '<tr>';
        $html .= '<td width="30%" align="center">';
        if (isset($empresa_financiera) and !empty($empresa_financiera)) {
            $html .= '    <p style="height: 50px;">Firma autorizada ' . $empresa_financiera->nombre . '</p>';
        } else {
            $html .= '    <p style="height: 50px;">Firma autorizada VR RISK</p>';
        }
        $html .= '    <br><br><br><br>';
        $html .= '    <hr style="max-width: 90%">';
        $html .= '</td>';
        $html .= '<td width="20%" align="center">';
        $html .= '    <p style="height: 50px;">Firma Cliente</p>';
        $html .= '    <br><br><br><br>';
        $html .= '    <hr style="max-width: 90%">';
        $html .= '</td>';
        $html .= '<td width="30%" align="center">';
        $html .= '    <p style="height: 50px;">Firma Proveedor</p>';
        $html .= '    <br><br><br><br>';
        $html .= '    <hr style="max-width: 90%">';
        $html .= '</td>';
        $html .= '</tr></table>';
        $html .= '</body>';
        $html .= '</html>';

        $mpdf->WriteHTML($html);

        // // // // Output a PDF file directly to the browser
        $mpdf->Output();
    }
}
