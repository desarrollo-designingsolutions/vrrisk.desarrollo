app.controller('dashboardCtrl',($scope, $http, $sce, $rootScope)=>{
    b = JSON.parse(decodeURIComponent(localStorage.getItem('riskApp')));
    if(b == null){
        $rootScope.closeSession();
    }

    $scope.input={};
    $scope.presupuestoTotal = 0;
    $scope.presupuetoNegativo = 0;
    $scope.ordenesCompra = 0;
    $scope.facturasPendientes = 0;
    $scope.presupuestos = [];
    $scope.totalesPresupuesto={};
    $scope.ordenes = [];
    $scope.showResult = 'no';

    $scope.infoExtra = {}
    $scope.params ='';
    $scope.presupuestoTotalTmp = 0;
    $scope.presupuestoTotalTotalTmp = 0;

    $scope.search=()=>{
        if($scope.input.empresaId === undefined || $scope.input.empresaId === ''){
            toastr.error('Debes seleccionar una empresa');
            return
        }

        if($scope.input.ano === undefined || $scope.input.ano === ''){
            toastr.error('Debes seleccionar un año');
            return
        }

        $rootScope.showLoader();


        $scope.params = 'empresaId='+$scope.input.empresaId+'&ano='+$scope.input.ano;
        $http({
            method : "POST",
            url : $rootScope.apiCnn+'/api/dashboard',
            headers:{
                'Authorization': 'Bearer '+b['token_web'],
                'Content-Type': 'application/json'
            },data: $scope.input
        }).then(function mySuccess(response) {
            var res = response.data
            if(res.code ==405){
                $rootScope.closeSession();
            }

            $scope.presupuestoTotal = res.data.totalPresupuesto;
            $scope.presupuetoNegativo = res.data.presupuestoNeg;
            $scope.ordenesCompra = res.data.ordenesCompra;
            $scope.facturasPendientes = res.data.facturasPendientes;
            $scope.presupuestos = res.data.presupuestos;
            $scope.totalesPresupuesto = res.data.totalesPresupuesto;
            $scope.totalEjecucion = Math.ceil(res.data.totalEjecucion);
            $scope.ordenes = res.data.ordenes;
            $scope.ordenesActividades = res.data.tablaActividades;
            $scope.comision_empresa = res.data.comision_empresa;

            $scope.infoExtra.reinversionReal = res.data.reinversion_real;
            $scope.infoExtra.ejecucionProyectada = Math.ceil(res.data.ejecucion_proyectada);
            $scope.infoExtra.ejecucionReal = res.data.ejecucion_real;
            $scope.infoExtra.valor_costo_total = Math.ceil(res.data.valor_costo_total);
            $scope.presupuestoTotalTmp = res.data.presupuestoComisionVr;

            $scope.presupuesto2021 = res.data.presupuesto2021;
            $scope.presupuestoTotalTotalTmp = Math.ceil(res.data.presupuestoTotalTotalTmp);
            $scope.anoActual = res.data.anoActual;
            $scope.anoAnterior = res.data.anoAnterior;


            setTimeout(()=>{
                console.log('entro ')
                $("#resultados").show();
                $rootScope.hideLoader();
            }, 1000)



        }, function myError(response) {
            $rootScope.hideLoader();
            toastr.error('Upss, ocurrió un problema, intenta volver a iniciar la sesión o contacta a soporte')
        });
    }
});
