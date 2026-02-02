<html>
<head>
    <!-- Google Font: Source Sans Pro -->
  <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
  <!-- Font Awesome -->
  <link rel="stylesheet" href="{{ url('plugins/fontawesome-free/css/all.min.css') }}">
  <!-- Ionicons -->
  <link rel="stylesheet" href="https://code.ionicframework.com/ionicons/2.0.1/css/ionicons.min.css">
  <!-- Tempusdominus Bootstrap 4 -->
  <link rel="stylesheet" href="{{ url('plugins/tempusdominus-bootstrap-4/css/tempusdominus-bootstrap-4.min.css') }}">

  <link rel="stylesheet" href="{{ url('plugins/bootstrap-colorpicker/css/bootstrap-colorpicker.min.css') }}">

  <!-- iCheck -->
  <link rel="stylesheet" href="{{ url('plugins/icheck-bootstrap/icheck-bootstrap.min.css') }}">
  <!-- JQVMap -->
  <link rel="stylesheet" href="{{ url('plugins/jqvmap/jqvmap.min.css') }}">
  <!-- Theme style -->
  <link rel="stylesheet" href="{{ url('dist/css/adminlte.css') }}">

  <link rel="stylesheet" href="{{ url('/css/app.css') }}">
  <!-- overlayScrollbars -->
  <link rel="stylesheet" href="{{ url('plugins/overlayScrollbars/css/OverlayScrollbars.min.css') }}">
  <!-- Daterange picker -->
  <link rel="stylesheet" href="{{ url('plugins/daterangepicker/daterangepicker.css') }}">
  <!-- summernote -->
  <link rel="stylesheet" href="{{ url('plugins/summernote/summernote-bs4.min.css') }}">

  <link rel="stylesheet" href="https://use.fontawesome.com/eeebb0fef6.css">
  <script src="https://use.fontawesome.com/7585f74328.js"></script>

  <link rel="stylesheet" type="text/css" href="//cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css">
  <script src="https://cdn.jsdelivr.net/npm/@grabzit/js@3.5.2/grabzit.min.js"></script>
	<script src="https://cdnjs.cloudflare.com/ajax/libs/xlsx/0.8.0/jszip.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/xlsx/0.8.0/xlsx.js"></script>
  <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/v/bs4/dt-1.11.5/datatables.min.css"/>
  <script type="text/javascript" src="https://cdn.datatables.net/v/bs4/dt-1.11.5/datatables.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/chart.js@latest/dist/Chart.min.js"></script>
    <script type="text/javascript" src="https://www.gstatic.com/charts/loader.js"></script>



    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
    <script type="text/javascript">
    google.charts.load("current", {packages:["corechart"]});
    google.charts.setOnLoadCallback(drawChart);




    function drawChart() {

        var data = google.visualization.arrayToDataTable([
            ["Actividad", "Porcentaje"],
            @foreach($data_company as $row)
            ['{{ $row['actividad'] }}', {{ $row['porcentaje'] }}],
            @endforeach

        ]);

        var options = {
        title: "Distribución Actividades",
        width: 900,
        height: 500,
        };

        var chart = new google.visualization.PieChart(document.getElementById("donutchart"));
        chart.draw(data, options);

        var ImageURI = chart.getImageURI();
        var ano = @json($ano);
        var empresaId = @json($empresaId);
        document.getElementById("ano").value = ano;
        document.getElementById("empresaId").value = empresaId;
        document.getElementById("img").value = ImageURI;
        //document.getElementById("formGraphic").submit();
    }
    // obligatorio
    </script>
    <script type="text/javascript">
    google.charts.load("current", {packages:['corechart']});
    google.charts.setOnLoadCallback(drawChart);
    function drawChart() {
      var data = google.visualization.arrayToDataTable([
        ["Element", "Density", { role: "style" } ],
        ["Presupuesto VR "+{{ $data['anoActual'] }}, {{ $data['presupuestoComisionVr'] }}, "color: #042b72"],
        ["Presupuesto VR "+{{ $data['anoAnterior'] }}, {{ $data['presupuesto2021'] }}, "color: #042b72"],
        ["Total", {{ $data['presupuestoTotalTmp'] }} , "color: #042b72"],
        ["Actividades Aprobadas", {{ $data['granTotalActividad'] }} , "color: #042b72"],
        ["Disponible",  {{ $data['totalesPresupuesto']['comisionVr'] }} , "color: #042b72"]
      ]);

      var view = new google.visualization.DataView(data);
      view.setColumns([0, 1,
                       { calc: "stringify",
                         sourceColumn: 1,
                         type: "string",
                         role: "annotation" },
                       2]);

      var options = {
        title: "",
        width: 1200,
        height: 600,
        bar: {groupWidth: "90%"},
        legend: { position: "none" },
        sliceVisibilityThreshold: .2
      };
      var chart = new google.visualization.ColumnChart(document.getElementById("columnchart_values"));
      chart.draw(view, options);
        var ImageURI2 = chart.getImageURI();


        document.getElementById("img2").value = ImageURI2;
        document.getElementById("formGraphic").submit();
  }
  </script>
</head>
<body>
    <div class="preloader flex-column justify-content-center align-items-center" >
        <h3> Generando PDF espere un momento ...</h3>
        <img class="animation__shake" src="{{ asset('image/logo_vr_risk.png') }}" alt="VR Risk" width="180" id="logo_risk">
    </div>

        <div id="columnchart_values" style="width: 900px; height: 300px;display:block" ></div>

    <div style="display:block;">

        <div id="donutchart"></div>

        <form action="/dashboard-pdf" method="POST" id="formGraphic">
            @csrf
            <input name="ano" type="text" id="ano">
            <input name="empresaId" type="text" id="empresaId">
            <input name="presupuesto2022" type="text" value="{{ $data['presupuestoComisionVr'] }}">
            <input name="presupuesto2021" type="text" value="{{ $data['presupuesto2021'] }}">
            <input name="presupuestoTotal" type="text" value="{{ $data['presupuestoTotalTmp'] }}">
            <input name="totalActividad" type="text" value="{{ $data['granTotalActividad'] }}">
            <input name="disponible" type="text" value="{{ $data['presupuestoComisionVr'] }}">
            <textarea name="img" id="img"></textarea>
            <textarea name="img2" id="img2"></textarea>

            <button type="submit">en</button>
        </form>

    </div>

</body>
</html>
