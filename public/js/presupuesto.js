
app.controller('presupuestoCtrl', ($scope, $http, $rootScope) => {
    b = JSON.parse(decodeURIComponent(localStorage.getItem('riskApp')));
    if (b == null) {
        $rootScope.closeSession();
    }

    $scope.lista = [];
    $scope.input = {};

    $scope.input.retencion = 12.6;

    $scope.empresas = () => {
        $http({
            method: "GET",
            url: $rootScope.apiCnn + '/api/empresa/lista',
            headers: {
                'Authorization': 'Bearer ' + b['token_web'],
                'Content-Type': 'application/json'
            }
        }).then(function mySuccess(response) {
            var res = response.data
            if (res.code == 405) {
                $rootScope.closeSession();
            }

            $scope.lista = res.data;

        }, function myError(response) {
            toastr.error('Upss, ocurrió un problema, intenta volver a iniciar la sesión o contacta a soporte')
        });
    }

    $scope.save = () => {
        if ($scope.input.empresaId == null || $scope.input.empresaId === '') {
            toastr.error('Debes seleccionar una empresa');
            return;
        }

        if ($scope.input.ano == null || $scope.input.ano === '') {
            toastr.error('Debes ingresar año');
            return;
        }

        if ($scope.input.mes == null || $scope.input.mes === '') {
            toastr.error('Debes ingresar mes');
            return;
        }

        if ($scope.input.aporte == null || $scope.input.aporte === '') {
            toastr.error('Debes ingresar aporte');
            return;
        }

        if ($scope.input.comision == null || $scope.input.comision === '') {
            toastr.error('Debes ingresar comision');
            return;
        }

        $rootScope.showLoader();
        $http({
            method: "POST",
            url: $rootScope.apiCnn + '/api/presupuesto/create',
            headers: {
                'Authorization': 'Bearer ' + b['token_web'],
                'Content-Type': 'application/json'
            }, data: $scope.input
        }).then(function mySuccess(response) {
            var res = response.data;
            if (res.code == 405) {
                $rootScope.hideLoader();
                $rootScope.closeSession();
            }
            $rootScope.hideLoader();
            toastr.success(res.message);
            setTimeout(() => {
                window.location.href = $rootScope.apiCnn + "/presupuestos";
            }, 2000)
        }, function myError(response) {
            $rootScope.hideLoader();
            toastr.error('Upss, ocurrió un problema, intenta volver a iniciar la sesión o contacta a soporte')
        });

    }

    $scope.uploadFile = function () {
        var preview = [];
        var oFile = $scope.files[0];
        var sFilename = oFile.name;

        var reader = new FileReader();

        reader.onload = function (e) {
            var data = e.target.result;
            var cfb = XLSX.read(data, { type: 'binary' });

            cfb.SheetNames.forEach(function (sheetName) {
                // Obtain The Current Row As CSV
                var sCSV = XLS.utils.make_csv(cfb.Sheets[sheetName]);
                var oJS = XLS.utils.sheet_to_json(cfb.Sheets[sheetName]);
                $scope.tmpUsers = [];
                //oJS;
                console.log($scope.tmpUsers)

                oJS.forEach(item => {

                    var data = {
                        'aporte': item['Aporte'],
                        'mes': item['Mes'],
                        'ano': item['Año'],
                        'comision': item['Comisión VR'],
                        'empresa': item['Empresa'],
                        'retencion': item['Retención']
                    }
                    $scope.tmpUsers.push(data);


                });

                setTimeout(() => {
                    $('#sendData').click();
                }, 300);
            });
        };

        // Tell JS To Start Reading The File.. You could delay this if desired
        reader.readAsBinaryString(oFile);
    }

    $scope.sendData = () => {

        $http({
            method: "POST",
            url: $rootScope.apiCnn + '/api/presupuesto/carga-masiva',
            headers: {
                'Authorization': 'Bearer ' + b['token_web'],
                'Content-Type': 'application/json'
            }, data: { 'archivo': $scope.tmpUsers }
        }).then(function mySuccess(response) {
            var res = response.data;
            if (res.code == 405) {
                $rootScope.closeSession();
            }
            toastr.success(res.message);
            setTimeout(() => {
                // window.location.href = $rootScope.apiCnn+"/presupuestos";
            }, 2000)

        }, function myError(response) {
            toastr.error('Upss, ocurrió un problema, intenta volver a iniciar la sesión o contacta a soporte')
        });


    }

    $scope.asignarComision = () => {

        var pos = $scope.lista.findIndex(x => parseInt(x.id) === parseInt($scope.input.empresaId));

        $scope.input.comision = $scope.lista[pos].comision;
    }

});

app.controller('presupuestoInfoCtrl', ($scope, $http, $rootScope) => {
    b = JSON.parse(decodeURIComponent(localStorage.getItem('riskApp')));
    if (b == null) {
        $rootScope.closeSession();
    }

    $scope.lista = [];
    $scope.input = {};



    $scope.empresas = (id) => {
        $http({
            method: "GET",
            url: $rootScope.apiCnn + '/api/empresa/lista',
            headers: {
                'Authorization': 'Bearer ' + b['token_web'],
                'Content-Type': 'application/json'
            }
        }).then(function mySuccess(response) {
            var res = response.data
            if (res.code == 405) {
                $rootScope.closeSession();
            }

            $scope.lista = res.data;

        }, function myError(response) {
            toastr.error('Upss, ocurrió un problema, intenta volver a iniciar la sesión o contacta a soporte')
        });

        $scope.info(id);
    }

    $scope.info = (id) => {
        $http({
            method: "GET",
            url: $rootScope.apiCnn + '/api/presupuesto/detalle/' + id,
            headers: {
                'Authorization': 'Bearer ' + b['token_web'],
                'Content-Type': 'application/json'
            }
        }).then(function mySuccess(response) {
            var res = response.data
            if (res.code == 405) {
                $rootScope.closeSession();
            }

            $scope.input = res.data;
            $scope.input.empresaId = String(res.data.empresa_id);

        }, function myError(response) {
            toastr.error('Upss, ocurrió un problema, intenta volver a iniciar la sesión o contacta a soporte')
        });
    }


    $scope.save = () => {
        if ($scope.input.empresaId == null || $scope.input.empresaId === '') {
            toastr.error('Debes seleccionar una empresa');
            return;
        }

        if ($scope.input.ano == null || $scope.input.ano === '') {
            toastr.error('Debes ingresar año');
            return;
        }

        if ($scope.input.mes == null || $scope.input.mes === '') {
            toastr.error('Debes ingresar mes');
            return;
        }

        if ($scope.input.aporte == null || $scope.input.aporte === '') {
            toastr.error('Debes ingresar aporte');
            return;
        }

        if ($scope.input.comision == null || $scope.input.comision === '') {
            toastr.error('Debes ingresar comision');
            return;
        }

        if ($scope.input.retencion == null || $scope.input.retencion === '') {
            toastr.error('Debes singresar retención');
            return;
        }

        $rootScope.showLoader();
        $http({
            method: "PUT",
            url: $rootScope.apiCnn + '/api/presupuesto/actualizar',
            headers: {
                'Authorization': 'Bearer ' + b['token_web'],
                'Content-Type': 'application/json'
            }, data: $scope.input
        }).then(function mySuccess(response) {
            var res = response.data;
            if (res.code == 405) {
                $rootScope.hideLoader();
                $rootScope.closeSession();
            }
            $rootScope.hideLoader();
            toastr.success(res.message);
            setTimeout(() => {
                window.location.href = $rootScope.apiCnn + "/presupuestos";
            }, 2000)
        }, function myError(response) {
            $rootScope.hideLoader();
            toastr.error('Upss, ocurrió un problema, intenta volver a iniciar la sesión o contacta a soporte')
        });

    }

    $scope.asignarComision = () => {
        var pos = $scope.lista.findIndex(x => parseInt(x.id) === parseInt($scope.input.empresaId));

        $scope.input.comision = $scope.lista[pos].comision;
    }
});

app.controller('listaPresupuestoCtrl', ($scope, $http, $rootScope) => {
    b = JSON.parse(decodeURIComponent(localStorage.getItem('riskApp')));
    if (b == null) {
        $rootScope.closeSession();
    }
    $scope.options = {
        year: "numeric",
        month: "long",
    };

    $scope.lista = [];
    $scope.input = {};
    $scope.filter = {};
    $scope.date = new Date().toLocaleDateString("en-US", $scope.options);
    $scope.date2 = new Date().toLocaleDateString("en-US", $scope.options);

    $scope.export = () => {
        let ruta = "/presupuestos/export";

        if (($scope.filter.mes != undefined && $scope.filter.mes != '') && ($scope.filter.ano != undefined && $scope.filter.ano != '')) {
            ruta = "/presupuestos/exportMesAno";

        } else if ($scope.filter.mes != undefined && $scope.filter.mes != '') {
            ruta = "/presupuestos/exportMes";
        }
        else if ($scope.filter.ano != undefined && $scope.filter.ano != '') {
            ruta = "/presupuestos/exportAno";
        }

        ruta = $scope.filter.mes != undefined && $scope.filter.mes != '' ? ruta + "/" + $scope.filter.mes : ruta;
        ruta = $scope.filter.ano != undefined && $scope.filter.ano != '' ? ruta + "/" + $scope.filter.ano : ruta;
        let rutaFinal = $rootScope.apiCnn + ruta;
        window.location.href = rutaFinal;

    }

    $scope.deleteRow = (id) => {
        Swal.fire({
            title: '¿Estas seguro?',
            text: "Se eliminara toda la información que este asociada con este registro",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Si',
            cancelButtonText: 'No'
        }).then((result) => {
            if (result.isConfirmed) {
                $rootScope.showLoader();
                $http({
                    method: "DELETE",
                    url: $rootScope.apiCnn + '/api/presupuesto/eliminar/' + id,
                    headers: {
                        'Authorization': 'Bearer ' + b['token_web'],
                        'Content-Type': 'application/json'
                    }
                }).then(function mySuccess(response) {
                    var res = response.data
                    if (res.code == 405) {
                        $rootScope.hideLoader();
                        $rootScope.closeSession();
                    }
                    $rootScope.hideLoader();
                    toastr.success(res.message);
                    $scope.presupuestos();


                }, function myError(response) {
                    $rootScope.hideLoader();
                    toastr.error('Upss, ocurrió un problema, intenta volver a iniciar la sesión o contacta a soporte')
                });
            }
        })

    }

    $scope.presupuestos = () => {

        $http({
            method: "POST",
            url: $rootScope.apiCnn + '/api/presupuesto/lista',
            headers: {
                'Authorization': 'Bearer ' + b['token_web'],
                'Content-Type': 'application/json'
            }, data: $scope.filter
        }).then(function mySuccess(response) {
            var dt = $("#example1").DataTable();
            dt.destroy();
            var res = response.data
            if (res.code == 405) {
                $rootScope.closeSession();
            }
            $scope.lista = res.data;

            angular.element(document).ready(function () {
                dataTable = $('#example1');
                dataTable.DataTable({
                    "responsive": true, "lengthChange": false, "autoWidth": false

                }).buttons().container().appendTo('#example1_wrapper .col-md-6:eq(0)');
            });


        }, function myError(response) {
            toastr.error('Upss, ocurrió un problema, intenta volver a iniciar la sesión o contacta a soporte')
        });

    }

});
