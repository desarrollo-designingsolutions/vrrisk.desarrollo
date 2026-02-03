app.controller('GraficasCtrl', ($scope, $http, $rootScope) => {
    b = JSON.parse(decodeURIComponent(localStorage.getItem('riskApp')));
    if (b == null) {
        $rootScope.closeSession();
    }

    $scope.filter = {};
    $scope.resultado = [];
    $scope.resultVisible = 'no';
    $scope.ingresosTmp = 0;
    $scope.gastosTmp = 0;
    $scope.gastosPerdidaTmp = 0;
    $scope.RentabilidadTmp = 0;
    $scope.ingresosTmpP = 0;
    $scope.gastosTmpP = 0;
    $scope.gastosPerdidaTmpP = 0;
    $scope.RentabilidadTmpP = 0;
    let myChart;
    let myChart2;
    let myChart3;
    let myChart4;
    $scope.filtrarMensual = () => {
        if ($scope.filter.empresa_id == null || $scope.filter.empresa_id === '') {
            toastr.error('Debes seleccionar una empresa'); return;
        }

        if ($scope.filter.ano == null || $scope.filter.ano === '') {
            toastr.error('Debes seleccionar año'); return;
        }

        if ($scope.filter.mes == null || $scope.filter.mes === '') {
            toastr.error('Debes seleccionar mes'); return;
        }

        $rootScope.showLoader();
        $http({
            method: "POST",
            url: $rootScope.apiCnn + '/api/graficas/mensual',
            headers: {
                'Authorization': 'Bearer ' + b['token_web'],
                'Content-Type': 'application/json'
            }, data: $scope.filter
        }).then(function mySuccess(response) {
            let res = response.data
            let data = res.data;
            let pieIngresos = res.ingresos;
            let pieGastos = res.gastos;
            $scope.resultVisible = 'si';
            const ctx = document.getElementById('myChart');
            if (myChart) {
                myChart.destroy();
            }
            $scope.ingresosTmp = data["Ingresos"];
            $scope.gastosTmp = data["Gastos"];
            $scope.gastosPerdidaTmp = data["GananciaPerdida"];
            $scope.RentabilidadTmp = data["Rentabilidad"];
            $scope.ingresosTmpP = data["IngresosRM"];
            $scope.gastosTmpP = data["GastosRM"];
            $scope.gastosPerdidaTmpP = data["GananciaPerdidaRM"];
            $scope.RentabilidadTmpP = data["RentabilidadRM"];
            myChart = new Chart(ctx, {
                type: 'bar',
                data: {
                    labels: ['Ingresos', 'Ingresos / Meta', 'Gastos', 'Gastos / Meta'],
                    datasets: [{
                        data: [data["Ingresos"], data["IngresosM"], data["Gastos"], data["GastosM"]],
                        backgroundColor: [
                            'rgba(255, 99, 132)',
                            'rgba(255, 99, 132, 0.2)',
                            'rgba(255, 159, 64)',
                            'rgba(255, 159, 64, 0.2)',
                        ],
                        borderColor: [
                            'rgba(255, 99, 132)',
                            'rgba(255, 99, 132)',
                            'rgba(255, 159, 64)',
                            'rgba(255, 159, 64)',
                        ],
                        borderWidth: 1
                    }]
                },
                options: {
                    responsive: true,
                    plugins: {
                        legend: {
                            display: false,
                        }
                    }
                }
            });
            const ctx2 = document.getElementById('myChart2');
            if (myChart2) {
                myChart2.destroy();
            }
            myChart2 = new Chart(ctx2, {
                type: 'bar',
                data: {
                    labels: ['Ganancia / Pérdida', 'Ganancia / Pérdida - Meta'],
                    datasets: [{
                        data: [data["GananciaPerdida"], data["GananciaPerdidaM"]],
                        backgroundColor: [
                            'rgba(153, 102, 255)',
                            'rgba(153, 102, 255, 0.2)',
                        ],
                        borderColor: [
                            'rgba(153, 102, 255)',
                            'rgba(153, 102, 255)',
                        ],
                        borderWidth: 1
                    }]
                },
                options: {
                    responsive: true,
                    plugins: {
                        legend: {
                            display: false,
                        }
                    },
                }
            });
            const ctx3 = document.getElementById('myChart3');
            if (myChart3) {
                myChart3.destroy();
            }
            myChart3 = new Chart(ctx3, {
                type: 'pie',
                data: {
                    labels: pieIngresos[0],
                    datasets: [{
                        data: pieIngresos[1],
                        backgroundColor: [
                            'rgba(255, 99, 132)',
                            'rgba(255, 159, 64)',
                            'rgba(255, 205, 86)',
                            'rgba(75, 192, 192)',
                            'rgba(54, 162, 235)',
                            'rgba(153, 102, 255)',
                            'rgba(201, 203, 207)'
                        ],
                    }]
                },
                options: {
                    responsive: true,
                }
            });
            const ctx4 = document.getElementById('myChart4');
            if (myChart4) {
                myChart4.destroy();
            }
            myChart4 = new Chart(ctx4, {
                type: 'pie',
                data: {
                    labels: pieGastos[0],
                    datasets: [{
                        data: pieGastos[1],

                    }]
                },
                options: {
                    responsive: true,
                }
            });
            $rootScope.hideLoader();
            if (res.code == 405) {
                $rootScope.closeSession();
            }

            setTimeout(() => {

                $rootScope.hideLoader();
            }, 1000)

        }, function myError(response) {
            $rootScope.hideLoader();
            toastr.error('Upss, ocurrió un problema, intenta volver a iniciar la sesión o contacta a soporte')
        });

    }

    $scope.filtrarAnual = () => {
        if ($scope.filter.empresa_id == null || $scope.filter.empresa_id === '') {
            toastr.error('Debes seleccionar una empresa'); return;
        }

        if ($scope.filter.ano == null || $scope.filter.ano === '') {
            toastr.error('Debes seleccionar año'); return;
        }

        $rootScope.showLoader();
        $http({
            method: "POST",
            url: $rootScope.apiCnn + '/api/graficas/mensual',
            headers: {
                'Authorization': 'Bearer ' + b['token_web'],
                'Content-Type': 'application/json'
            }, data: $scope.filter
        }).then(function mySuccess(response) {
            var res = response.data
            console.log(res);
            $rootScope.hideLoader();
            if (res.code == 405) {
                $rootScope.closeSession();
            }

            setTimeout(() => {
                // $("#resultados").show();
                $rootScope.hideLoader();
            }, 1000)

        }, function myError(response) {
            $rootScope.hideLoader();
            toastr.error('Upss, ocurrió un problema, intenta volver a iniciar la sesión o contacta a soporte')
        });

    }
});