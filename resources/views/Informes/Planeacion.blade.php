@extends('template_admin')

@section('content')
    <div class="wrapper"  >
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
                        <li class="breadcrumb-item active">Planeación financiera</li>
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
                                <!-- Inicio filtro -->
                                <div class="row my-4">

                                    <div class="col-12 col-sm-12 col-md-12 col-lg-12 col-xl-12">
                                      <div class="form-row align-items-center">
                                        <div class="col-sm-3 my-1">
                                          <label class="sr-only" for="inlineFormInputName">Empresa </label>

                                          <select class="form-control" id="empresa_id" >
                                            <option value="">Selecciona empresa</option>

                                            @foreach ($empresas as $empresa)
                                              <option value="{{ $empresa->id }}" {{ ($empresa_id == $empresa->id)? 'selected':'' }} > {{ $empresa->nombre }} </option>
                                            @endforeach
                                          </select>

                                        </div>


                                        <div class="col-sm-3 my-1">
                                            <label class="sr-only" for="inlineFormInputName">Año</label>

                                            <select class="form-control" id="ano_id" >
                                              <option value="">Selecciona año</option>
                                              @foreach ($years as $year)
                                                <option value="{{ $year->ano }}" {{ ( intval($ano_id) == intval($year->ano))? 'selected':'' }} > {{ $year->ano }}</option>
                                              @endforeach
                                            </select>
                                          </div>

                                        <div class="col-auto my-1">
                                          <button type="submit" class="btn btn-info" onclick="filtro_planeacion()">Filtrar</button>
                                        </div>
                                      </div>

                                    </div>
                                </div>
                                <!-- Inicio filtro -->

                                <!-- inicio Resultados -->
                                <div class="row" style="margin-top:2em" >
                                    <div class="col-12 col-sm-12 col-md-12 col-lg-12 col-xl-12 table-responsive">

                                        <table id="example1" class="table table-bordered table-striped">
                                            <thead>
                                            <tr>
                                                <th >Objetivos </th>

                                                @foreach ($meses as $mes)
                                                    <th >{{ $mes['nombre'] }} </th>
                                                @endforeach

                                                <th>Total </th>
                                                <!--<th >Parcial </th>-->
                                            </tr>
                                            </thead>
                                            <tbody>
                                                @if ($reporte)

                                                    @foreach ($reporte as $rep)

                                                        <tr>
                                                            <td> {{ $rep['objetivo'] }} </td>

                                                            @foreach ($rep['detail'] as $det)
                                                              @if ($rep['objetivo'] == 'Ingreso arl meta')
                                                                <td>
                                                                    <input type="text" name="" value="{{ $det['db_value'] }}" onchange="guarda_meta('{{ $det['mes'] }}', this.value, 'arl' )">
                                                                </td>
                                                              @elseif ($rep['objetivo'] == 'Ingreso generales meta')

                                                                <td>
                                                                    <input type="text" name="" value="{{ $det['db_value'] }}" onchange="guarda_meta('{{ $det['mes'] }}', this.value, 'general' )">
                                                                </td>
                                                              @elseif ($rep['objetivo'] == 'Ingreso meta')
                                                                <td>
                                                                  {{-- comment <input type="text" name="" value="{{ $det['db_value'] }}" onchange="guarda_meta('{{ $det['mes'] }}', this.value, 'ingreso' )"> --}}
                                                                  ${{ number_format($det['db_value'], 0, '.', ',') }}
                                                                </td>
                                                              @elseif($rep['objetivo'] == 'Costos / Gastos Meta')
                                                                <td>
                                                                  <input type="text" name="" value="{{ $det['db_value'] }}" onchange="guarda_meta('{{ $det['mes'] }}', this.value, 'costo' )">
                                                                </td>
                                                              @elseif ($rep['objetivo'] == 'Ingresos ARL' or $rep['objetivo'] == 'Ingresos Generales' or $rep['objetivo'] == 'Ingresos Totales' or $rep['objetivo'] == 'Costos / Gastos Realizados' or $rep['objetivo'] == 'Realizado' or $rep['objetivo'] == 'Objetivo resultado' or $rep['objetivo'] == 'Objetivo resultado' or $rep['objetivo'] == 'Realizado' )
                                                                <td> ${{ number_format($det['value_row']) }} </td>
                                                              @elseif ($rep['objetivo'] == '% de diferencia' or $resp['objetivo'] = '% de diferencia costos' )
                                                                <td>{{ round($det['value_row']) }}%</td>
                                                              @endif
                                                              @endforeach
                                                              <td>{{ number_format($rep['totalNumber'], 0, ',', '.') }}</td>
                                                        </tr>
                                                    @endforeach
                                                @endif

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
