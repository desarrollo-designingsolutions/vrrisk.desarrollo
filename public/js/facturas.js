app.controller('facturaCtrl', ($scope, $http, $rootScope) => {
    b = JSON.parse(decodeURIComponent(localStorage.getItem('riskApp')));
    if (b == null) {
        $rootScope.closeSession();
    }
    console.log('entro')
    $scope.input = {};
    $scope.proveedores = [];
    $scope.empresas = [];
    $scope.ordenes = [];
    $scope.listaOrdenes = [];
    $scope.fileId = '';

    $scope.catalogos = () => {
        $http({
            method: "GET",
            url: $rootScope.apiCnn + '/api/facturas/catalogos',
            headers: {
                'Authorization': 'Bearer ' + b['token_web'],
                'Content-Type': 'application/json'
            }, data: $scope.input
        }).then(function mySuccess(response) {
            var res = response.data
            if (res.code == 405) {
                $rootScope.closeSession();
            }
            $scope.proveedores = res.data.proveedores;
            $scope.empresas = res.data.empresas;
            $scope.ordenes = res.data.ordenes;

        }, function myError(response) {
            toastr.error('Upss, ocurrió un problema, intenta volver a iniciar la sesión o contacta a soporte')
        });
    }

    $scope.uploadFile = function () {
        console.log($scope.fileId)
        var preview = [];
        angular.forEach($scope.files, function (file) {
            var tmp = {};
            tmp['name'] = file['name'];
            tmp['size'] = file['size'];
            tmp['type'] = file['type'];

            var reader = new FileReader();
            reader.readAsDataURL(file);

            reader.onload = function () {
                tmp['img64'] = reader.result;
                $scope.image = reader.result;
                if ($scope.fileId === 'factura') {
                    $scope.input.photo = tmp;
                } else if ($scope.fileId === 'orden_aceptacion') {
                    $scope.input.orden = tmp;
                } else if ($scope.fileId === 'seguridad_social') {
                    $scope.input.seguridad = tmp;
                }

            };
            reader.onerror = function (error) {
                console.log('Error: ', error);
            };
        });

    }


    $scope.save = () => {
        $scope.input.fechaFactura = $("#fechaFactura").val();
        $scope.input.fechaServicio = $("#fechaServicio").val();
        $scope.input.fechaPago = $("#fechaPago").val();

        /*if($scope.input.status === 'aprobado'){
            toastr.error('Debes ingresar fecha de pago');
            return
        }*/

        if ($scope.input.proveedorId === undefined || $scope.input.proveedorId === '') {
            toastr.error('Debes ingresar proveedor');
            return
        }

        if ($scope.input.noFactura === undefined || $scope.input.noFactura === '') {
            toastr.error('Debes ingresar no de factura');
            return
        }


        if ($scope.input.fechaFactura === undefined || $scope.input.fechaFactura === '') {
            toastr.error('Debes ingresar fecha de factura');
            return
        }

        if ($scope.input.fechaServicio === undefined || $scope.input.fechaServicio === '') {
            toastr.error('Debes ingresar fecha de servico');
            return
        }

        if ($scope.input.empresaId === undefined || $scope.input.empresaId === '') {
            toastr.error('Debes ingresar la empresa');
            return
        }

        if ($scope.input.ordenId === undefined || $scope.input.ordenId === '') {
            toastr.error('Debes ingresar orden');
            return
        }

        if ($scope.input.photo === undefined || $scope.input.photo === '') {
            toastr.error('Debes subir pdf de la factura');
            return
        }

        if ($scope.input.orden === undefined || $scope.input.orden === '') {
            toastr.error('Debes subir pdf de la orden');
            return
        }

        $rootScope.showLoader();

        $scope.input.fechaFactura = $scope.input.fechaFactura !== '' ? moment($scope.input.fechaFactura, 'DD/MM/YYYY').format('YYYY-MM-DD') : $scope.input.fechaFactura;
        $scope.input.fechaServicio = $scope.input.fechaServicio !== '' ? moment($scope.input.fechaServicio, 'DD/MM/YYYY').format('YYYY-MM-DD') : $scope.input.fechaServicio;
        $scope.input.fechaPago = $scope.input.fechaPago !== '' ? moment($scope.input.fechaPago, 'DD/MM/YYYY').format('YYYY-MM-DD') : $scope.input.fechaPago;


        $http({
            method: "POST",
            url: $rootScope.apiCnn + '/api/facturas/create',
            headers: {
                'Authorization': 'Bearer ' + b['token_web'],
                'Content-Type': 'application/json'
            }, data: $scope.input
        }).then(function mySuccess(response) {
            var res = response.data;
            $rootScope.hideLoader();
            if (res.code == 405) {
                $rootScope.hideLoader();
                $rootScope.closeSession();
            }
            toastr.success(res.message);
            window.location.href = $rootScope.apiCnn + "/facturas";
        }, function myError(response) {
            $rootScope.hideFLoader();
            toastr.error('Upss, ocurrió un problema, intenta volver a iniciar la sesión o contacta a soporte')
        });

    }

    $scope.getOrders = () => {

        if ($scope.input.empresaId === undefined || $scope.input.proveedorId === undefined) {
            return
        }
        var params = { 'empresaId': $scope.input.empresaId, 'proveedorId': $scope.input.proveedorId };
        console.log("entro")
        console.log(params)
        $http({
            method: "POST",
            url: $rootScope.apiCnn + '/api/factura/ordenes',
            headers: {
                'Authorization': 'Bearer ' + b['token_web'],
                'Content-Type': 'application/json'
            }, data: params
        }).then(function mySuccess(response) {
            var res = response.data
            if (res.code == 405) {
                $rootScope.closeSession();
            }

            console.log(res.data)
            $scope.listaOrdenes = res.data;

        }, function myError(response) {
            toastr.error('Upss, ocurrió un problema, intenta volver a iniciar la sesión o contacta a soporte')
        });
    }

});

app.controller('facturaInfoCtrl', ($scope, $http, $rootScope) => {
    b = JSON.parse(decodeURIComponent(localStorage.getItem('riskApp')));
    if (b == null) {
        $rootScope.closeSession();
    }
    console.log('entro')
    $scope.input = {};
    $scope.proveedores = [];
    $scope.empresas = [];
    $scope.ordenes = [];
    $scope.listaOrdenes = [];

    $scope.catalogos = (id) => {
        $http({
            method: "GET",
            url: $rootScope.apiCnn + '/api/facturas/catalogos',
            headers: {
                'Authorization': 'Bearer ' + b['token_web'],
                'Content-Type': 'application/json'
            }, data: $scope.input
        }).then(function mySuccess(response) {
            var res = response.data
            if (res.code == 405) {
                $rootScope.closeSession();
            }
            console.log(res)
            $scope.proveedores = res.data.proveedores;
            $scope.empresas = res.data.empresas;
            $scope.ordenes = res.data.ordenes;
            console.log(id)
            if (id !== null || id !== undefined) {
                $scope.info(id);
            }

        }, function myError(response) {
            toastr.error('Upss, ocurrió un problema, intenta volver a iniciar la sesión o contacta a soporte')
        });

    }

    $scope.uploadFile = function () {
        var preview = [];
        angular.forEach($scope.files, function (file) {
            var tmp = {};
            tmp['name'] = file['name'];
            tmp['size'] = file['size'];
            tmp['type'] = file['type'];


            var reader = new FileReader();
            reader.readAsDataURL(file);

            reader.onload = function () {
                tmp['img64'] = reader.result;
                $scope.image = reader.result;
                console.log($scope.fileId)
                if ($scope.fileId === 'factura') {
                    $scope.input.photo = tmp;
                } else if ($scope.fileId === 'orden_aceptacion') {
                    $scope.input.orden = tmp;
                } else if ($scope.fileId === 'seguridad_social') {
                    $scope.input.seguridad = tmp;
                }

            };
            reader.onerror = function (error) {
                console.log('Error: ', error);
            };
        });

    }

    $scope.save = () => {
        $scope.input.fechaFactura = $("#fechaFactura").val();
        $scope.input.fechaServicio = $("#fechaServicio").val();
        $scope.input.fechaPago = $("#fechaPago").val();


        if ($scope.input.proveedorId === undefined || $scope.input.proveedorId === '') {
            toastr.error('Debes ingresar proveedor');
            return
        }

        if ($scope.input.noFactura === undefined || $scope.input.noFactura === '') {
            toastr.error('Debes ingresar no de factura');
            return
        }


        if ($scope.input.fechaFactura === undefined || $scope.input.fechaFactura === '') {
            toastr.error('Debes ingresar fecha de factura');
            return
        }

        if ($scope.input.fechaServicio === undefined || $scope.input.fechaServicio === '') {
            toastr.error('Debes ingresar fecha de servico');
            return
        }

        if ($scope.input.empresaId === undefined || $scope.input.empresaId === '') {
            toastr.error('Debes ingresar la empresa');
            return
        }

        if ($scope.input.ordenId === undefined || $scope.input.ordenId === '') {
            toastr.error('Debes ingresar orden');
            return
        }

        $rootScope.showLoader();

        $scope.input.fechaFactura = $scope.input.fechaFactura !== '' ? moment($scope.input.fechaFactura, 'DD/MM/YYYY').format('YYYY-MM-DD') : $scope.input.fechaFactura;
        $scope.input.fechaServicio = $scope.input.fechaServicio !== '' ? moment($scope.input.fechaServicio, 'DD/MM/YYYY').format('YYYY-MM-DD') : $scope.input.fechaServicio;
        $scope.input.fechaPago = $scope.input.fechaPago !== '' ? moment($scope.input.fechaPago, 'DD/MM/YYYY').format('YYYY-MM-DD') : $scope.input.fechaPago;

        $http({
            method: "PUT",
            url: $rootScope.apiCnn + '/api/factura/actualizar',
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
            $("#fechaPago").val($scope.input.fechaPago);
            setTimeout(() => {
                location.reload();
            }, 2000)
        }, function myError(response) {
            $rootScope.hideLoader();
            toastr.error('Upss, ocurrió un problema, intenta volver a iniciar la sesión o contacta a soporte')
        });

    }

    $scope.info = (id) => {
        $scope.input.id = id;

        $http({
            method: "GET",
            url: $rootScope.apiCnn + '/api/factura/detalle/' + id,
            headers: {
                'Authorization': 'Bearer ' + b['token_web'],
                'Content-Type': 'application/json'
            }, data: $scope.input
        }).then(function mySuccess(response) {
            var res = response.data
            if (res.code == 405) {
                $rootScope.closeSession();
            }
            $scope.listaOrdenes = res.ordenes;

            console.log('Llenado', $scope.listaOrdenes)

            $scope.input = res.data;
            $scope.input.proveedorId = String(res.data.proveedor_id);
            $scope.input.empresaId = String(res.data.empresa_id);
            $scope.input.ordenId = String(res.data.orden_id);
            $scope.input.noFactura = res.data.no_factura;

            $("#fechaFactura").val(res.data.fecha_factura)
            $("#fechaServicio").val(res.data.fecha_servicio)
            $("#fechaPago").val(res.data.fecha_pago)



        }, function myError(response) {
            toastr.error('Upss, ocurrió un problema, intenta volver a iniciar la sesión o contacta a soporte')
        });

    }

    $scope.getOrders = () => {

        var params = { 'empresaId': $scope.input.empresaId, 'proveedorId': $scope.input.proveedorId, 'facturaId': $scope.input.id };
        $http({
            method: "POST",
            url: $rootScope.apiCnn + '/api/factura/ordenes',
            headers: {
                'Authorization': 'Bearer ' + b['token_web'],
                'Content-Type': 'application/json'
            }, data: params
        }).then(function mySuccess(response) {
            var res = response.data
            if (res.code == 405) {
                $rootScope.closeSession();
            }

            $scope.listaOrdenes = res.data;

        }, function myError(response) {
            toastr.error('Upss, ocurrió un problema, intenta volver a iniciar la sesión o contacta a soporte')
        });
    }


});

app.controller('facturaListaCtrl', ($scope, $http, $rootScope) => {
    b = JSON.parse(decodeURIComponent(localStorage.getItem('riskApp')));
    if (b == null) {
        $rootScope.closeSession();
    }

    $scope.lista = [];
    $scope.listaTmp = [];


    $scope.getFacturas = () => {
        $http({
            method: "GET",
            url: $rootScope.apiCnn + '/api/facturas/lista',
            headers: {
                'Authorization': 'Bearer ' + b['token_web'],
                'Content-Type': 'application/json'
            }, data: $scope.input
        }).then(function mySuccess(response) {
            var res = response.data
            if (res.code == 405) {
                $rootScope.closeSession();
            }

            $scope.lista = res.data;

            if ($scope.listaTmp.length == 0) {
                setTimeout(function () {
                    $("#example1").DataTable({
                        "responsive": false, "lengthChange": false, "autoWidth": false
                    }).buttons().container().appendTo('#example1_wrapper .col-md-6:eq(0)');
                    $scope.listaTmp = res.data;
                }, 800)
            }

        }, function myError(response) {
            toastr.error('Upss, ocurrió un problema, intenta volver a iniciar la sesión o contacta a soporte')
        });
    }

    $scope.eliminarRow = (id) => {
        console.log('entro');
        $rootScope.showLoader();
        $http({
            method: "DELETE",
            url: $rootScope.apiCnn + '/api/factura/eliminar/' + id,
            headers: {
                'Authorization': 'Bearer ' + b['token_web'],
                'Content-Type': 'application/json'
            }
        }).then(function mySuccess(response) {
            var res = response.data
            if (res.code == 405) {
                $rootScope.closeSession();
            }
            toastr.success(res.message);
            $scope.getFacturas();
            $rootScope.hideLoader();



        }, function myError(response) {
            $rootScope.hideLoader();
            toastr.error('Upss, ocurrió un problema, intenta volver a iniciar la sesión o contacta a soporte')
        });
    }
});
