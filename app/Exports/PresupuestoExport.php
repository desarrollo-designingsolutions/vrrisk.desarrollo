<?php

namespace App\Exports;

use App\Models\Presupuesto;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class PresupuestoExport implements FromCollection,WithHeadings
{

    function __construct($mes = null,$ano = null) {
        $this->ano = $ano;
        $this->mes = $mes;
    }

    public function headings(): array
    {
        return [
            'Empresa',
            'Año',
            'Mes',
            'Aporte',
            'Comisión ',
            'Retención',
        ];
    }
    /**
    * @return \Illuminate\Support\Collection
    */
    public function collection()
    {
        if(isset($this->mes) && isset($this->ano)){
            $presupuesto = Presupuesto::join('empresas as em', 'em.id', '=', 'presupuestos.empresa_id')->where('ano',$this->ano)->where('mes',$this->mes)->addSelect('em.nombre as Empresa')->addSelect('presupuestos.ano as Ano')->addSelect('presupuestos.mes as Mes')->addSelect('presupuestos.aporte as Aporte')->addSelect('presupuestos.comision as Comision')->addSelect('presupuestos.retencion as Retencion')->get();
        }else if(isset($this->mes)){
            $presupuesto = Presupuesto::join('empresas as em', 'em.id', '=', 'presupuestos.empresa_id')->where('mes',$this->mes)->addSelect('em.nombre as Empresa')->addSelect('presupuestos.ano as Ano')->addSelect('presupuestos.mes as Mes')->addSelect('presupuestos.aporte as Aporte')->addSelect('presupuestos.comision as Comision')->addSelect('presupuestos.retencion as Retencion')->get();
        }else if(isset($this->ano)){
            $presupuesto = Presupuesto::join('empresas as em', 'em.id', '=', 'presupuestos.empresa_id')->where('ano',$this->ano)->addSelect('em.nombre as Empresa')->addSelect('presupuestos.ano as Ano')->addSelect('presupuestos.mes as Mes')->addSelect('presupuestos.aporte as Aporte')->addSelect('presupuestos.comision as Comision')->addSelect('presupuestos.retencion as Retencion')->get();
        }else{
            $presupuesto = Presupuesto::join('empresas as em', 'em.id', '=', 'presupuestos.empresa_id')->addSelect('em.nombre as Empresa')->addSelect('presupuestos.ano as Ano')->addSelect('presupuestos.mes as Mes')->addSelect('presupuestos.aporte as Aporte')->addSelect('presupuestos.comision as Comision')->addSelect('presupuestos.retencion as Retencion')->get();
        }
        return $presupuesto;
    }
}
