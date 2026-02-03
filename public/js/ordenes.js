app.controller('ordenFormCtrl', ($scope, $http, $sce, $rootScope) => {
    b = JSON.parse(decodeURIComponent(localStorage.getItem('riskApp')));
    if (b == null) {
        $rootScope.closeSession();
    }

    $scope.input = {};
    $scope.empresas = [];
    $scope.proveedores = [];
    $scope.tipoOrden = [];
    $scope.actividades = [];
    $scope.actividadesEspecificas = [];
    $scope.CentroCosto = [];

    $scope.conceptos = [{ 'descripcion': '', 'cantidad': null, 'valorUnitario': null, 'iva': null, 'valorTotal': null }];

    $scope.input.empresaId = '';
    $scope.input.proveedorId = '';
    $scope.input.tipoOrden = '';

    $scope.catalogos = () => {
        $http({
            method: "GET",
            url: $rootScope.apiCnn + '/api/ordenes/catalogos',
            headers: {
                'Authorization': 'Bearer ' + b['token_web'],
                'Content-Type': 'application/json'
            }, data: $scope.input
        }).then(function mySuccess(response) {
            var res = response.data
            if (res.code == 405) {
                $rootScope.closeSession();
            }

            $scope.empresas = res.data.empresas;
            $scope.proveedores = res.data.proveedores;
            $scope.tipoOrden = res.data.tiposOrden;

            $scope.actividades = res.data.actividades;
            $scope.actividadesEspecificas = res.data.actividadEspecifica;

        }, function myError(response) {
            toastr.error('Upss, ocurrió un problema, intenta volver a iniciar la sesión o contacta a soporte')
        });
    }

    $scope.addConcepto = () => {
        console.log('ppp')
        var concepto = { 'descripcion': '', 'cantidad': null, 'valorUnitario': null, 'iva': null, 'valorTotal': null };
        console.log($scope.conceptos);
        $scope.conceptos.push(concepto);
    }

    $scope.rmConcepto = (pos) => {
        $scope.conceptos.splice(pos, 1);
    }

    $scope.calcularConcepto = (pos) => {

        if ($scope.conceptos[pos].horas !== null && $scope.conceptos[pos].valorUnitario !== null) {
            var iva = 0;
            if ($scope.conceptos[pos].iva !== null) {
                iva = ($scope.conceptos[pos].iva / 100);
            }

            var subtotal = ($scope.conceptos[pos].horas * $scope.conceptos[pos].valorUnitario);
            var totalIva = ($scope.conceptos[pos].horas * $scope.conceptos[pos].valorUnitario) * iva;
            var total = subtotal + totalIva;
            var calculoIca = 0
            console.log('ln 70', total)

            console.log('input', $scope.input)

            if ($scope.input.retencion_ica) {
                calculoIca = ($scope.input.retencion_ica * total) / 100;
            }
            var calculoFuente = 0;
            if ($scope.input.retencion_ica) {
                calculoFuente = ($scope.input.retencion_fuente * total) / 100;
            }

            var total_impuesto = calculoIca + calculoFuente;

            total = total - total_impuesto;

            $scope.conceptos[pos].valorTotal = total;

        }
    }

    $scope.save = () => {
        $scope.input.fechaElaboracion = $("#fechaElaboracion").val();
        $scope.input.fechaCotizacion = $("#fechaCotizacion").val();

        if ($scope.input.empresaId === undefined || $scope.input.empresaId === '') {
            toastr.error('Debes ingresar la empresa');
            return
        }

        if ($scope.input.proveedorId === undefined || $scope.input.proveedorId === '') {
            toastr.error('Debes ingresar proveedor');
            return
        }

        if ($scope.input.fechaElaboracion === undefined || $scope.input.fechaElaboracion === '') {
            toastr.error('Debes ingresar fecha de elaboración');
            return
        }

        if ($scope.input.noCotizacion === undefined || $scope.input.noCotizacion === '') {
            toastr.error('Debes ingresar no de no cotización');
            return
        }

        if ($scope.input.tipoOrden === undefined || $scope.input.tipoOrden === '') {
            toastr.error('Debes ingresar tipo de orden');
            return
        }

        if ($scope.input.fechaCotizacion === undefined || $scope.input.fechaCotizacion === '') {
            toastr.error('Debes ingresar fecha de cotización');
            return
        }

        if ($scope.input.actividad_id === undefined || $scope.input.actividad_id === '') {
            toastr.error('Debes ingresar la actividad   ');
            return
        }

        if ($scope.input.actividad_especifica_id === undefined || $scope.input.actividad_especifica_id === '') {
            toastr.error('Debes ingresar la actividad especifica');
            return
        }

        if ($scope.input.perfil === undefined || $scope.input.perfil === '') {
            toastr.error('Debes ingresar el perfil');
            return
        }

        if ($scope.input.retencion_ica === undefined || $scope.input.retencion_ica === '') {
            toastr.error('Debes agregar la retención ICA');
            return
        }

        if ($scope.input.retencion_fuente === undefined || $scope.input.retencion_fuente === '') {
            toastr.error('Debes agregar la retención fuente');
            return
        }

        for (var a = 0; a < $scope.conceptos.length; a++) {

            if ($scope.conceptos[a].descripcion == undefined || $scope.conceptos[a].descripcion == '') {
                toastr.error('Debes ingresar descripción de conceptos');
                return
            }

            if ($scope.conceptos[a].horas == undefined || $scope.conceptos[a].horas == '') {
                toastr.error('Debes ingresar cantidad de conceptos');
                return
            }
            if ($scope.conceptos[a].valorUnitario == undefined || $scope.conceptos[a].valorUnitario == '') {
                toastr.error('Debes ingresar Valor unitario de conceptos');
                return
            }

        }
        $scope.input.fechaElaboracion = $scope.input.fechaElaboracion !== '' ? moment($scope.input.fechaElaboracion, 'DD/MM/YYYY').format('YYYY-MM-DD') : $scope.input.fechaElaboracion;
        $scope.input.fechaCotizacion = $scope.input.fechaCotizacion !== '' ? moment($scope.input.fechaCotizacion, 'DD/MM/YYYY').format('YYYY-MM-DD') : $scope.input.fechaCotizacion;

        $scope.input.detalle = $scope.conceptos;
        $rootScope.showLoader();
        $http({
            method: "POST",
            url: $rootScope.apiCnn + '/api/ordenes/create',
            headers: {
                'Authorization': 'Bearer ' + b['token_web'],
                'Content-Type': 'application/json'
            }, data: $scope.input
        }).then(function mySuccess(response) {
            var res = response.data
            if (res.code == 405) {
                $rootScope.hideLoader();
                $rootScope.closeSession();
            }

            toastr.success('Orden agregada correctamente');
            setTimeout(() => {
                $rootScope.hideLoader();
                window.location.href = $rootScope.apiCnn + "/ordenes";
            }, 2000);

        }, function myError(response) {
            $rootScope.hideLoader();
            toastr.error('Upss, ocurrió un problema, intenta volver a iniciar la sesión o contacta a soporte')
        });


    }

    $scope.inputActividad = {};
    $scope.stateAction = '';
    $scope.openFormActividad = () => {
        $scope.listaActividad();
        $('#formActividad').modal('show');
        $scope.stateAction = 'lista';
    }

    $scope.returnActividad = () => { $scope.stateAction = 'lista'; }
    $scope.addActividad = () => { $scope.stateAction = 'formNew'; }
    $scope.upActividad = (id) => {
        var pos = $scope.listaActividades.findIndex(x => x.id === id);
        $scope.inputActividad = $scope.listaActividades[pos];
        $scope.stateAction = 'formEdit';
        setTimeout(() => {
            $("#accountDeposito").val(3388);
        }, 3000)
    }

    $scope.listaActividades = [];
    $scope.listaActividad = () => {
        $http({
            method: "GET",
            url: $rootScope.apiCnn + '/api/ordenes/actividadEspecifica',
            headers: {
                'Authorization': 'Bearer ' + b['token_web'],
                'Content-Type': 'application/json'
            }
        }).then(function mySuccess(response) {
            var res = response.data
            if (res.code == 405) {
                $rootScope.closeSession();
            }
            $scope.listaActividades = res.data;
            $scope.actividadesEspecificas = res.data;
        }, function myError(response) {
            toastr.error('Upss, ocurrió un problema, intenta volver a iniciar la sesión o contacta a soporte')
        });
    }

    $scope.saveActividad = () => {
        if ($scope.inputActividad.nombre == null || $scope.inputActividad.nombre === '') {
            toastr.error('Debes ingresar nombre de la actividad'); return;
        }

        $rootScope.showLoader();
        $http({
            method: "POST",
            url: $rootScope.apiCnn + '/api/ordenes/actividadEspecifica/add',
            headers: {
                'Authorization': 'Bearer ' + b['token_web'],
                'Content-Type': 'application/json'
            }, data: $scope.inputActividad
        }).then(function mySuccess(response) {
            var res = response.data
            if (res.code == 405) {
                $rootScope.hideLoader();
                $rootScope.closeSession();
            }
            $rootScope.hideLoader();
            toastr.success(res.message);
            $scope.stateAction = 'lista';
            $scope.listaActividad();
            $scope.inputActividad = {};
        }, function myError(response) {
            $rootScope.hideLoader();
            toastr.error('Upss, ocurrió un problema, intenta volver a iniciar la sesión o contacta a soporte')
        });

    }

    $scope.updateActividad = () => {
        if ($scope.inputActividad.nombre == null || $scope.inputActividad.nombre === '') {
            toastr.error('Debes ingresar nombre de la actividad'); return;
        }

        $http({
            method: "PUT",
            url: $rootScope.apiCnn + '/api/ordenes/actividadEspecifica/update',
            headers: {
                'Authorization': 'Bearer ' + b['token_web'],
                'Content-Type': 'application/json'
            }, data: $scope.inputActividad
        }).then(function mySuccess(response) {
            var res = response.data
            if (res.code == 405) {
                $rootScope.closeSession();
            }
            toastr.success(res.message);
            $scope.stateAction = 'lista';
            $scope.listaActividad();
            $scope.inputActividad = {};
        }, function myError(response) {
            toastr.error('Upss, ocurrió un problema, intenta volver a iniciar la sesión o contacta a soporte')
        });

    }

    $scope.eliminarActividad = (id) => {
        $http({
            method: "DELETE",
            url: $rootScope.apiCnn + '/api/ordenes/actividadEspecifica/' + id,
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
            $scope.stateAction = 'lista';
            $scope.listaActividad();
            $scope.inputActividad = {};
        }, function myError(response) {
            toastr.error('Upss, ocurrió un problema, intenta volver a iniciar la sesión o contacta a soporte')
        });
    }

    $scope.catalogoCC = () => {
        $http({
            method: "GET",
            url: $rootScope.apiCnn + '/api/control-financiero/cc/filtro/' + $scope.input.empresa_financiera_id,
            headers: {
                'Authorization': 'Bearer ' + b['token_web'],
                'Content-Type': 'application/json'
            }, data: $scope.filter
        }).then(function mySuccess(response) {
            var res = response.data
            console.log(res)
            if (res.code === 400) {
                toastr.info('res.message');
                return;
            }

            $scope.CentroCosto = res.data;
        }, function myError(response) {
            toastr.error('Upss, ocurrió un problema, intenta volver a iniciar la sesión o contacta a soporte')
        });
    }


});

app.controller('listaOrdenesCtrl', ($scope, $http, $sce, $rootScope) => {
    b = JSON.parse(decodeURIComponent(localStorage.getItem('riskApp')));
    if (b == null) {
        $rootScope.closeSession();
    }

    $scope.lista = [];
    $scope.listaTmp = [];
    $scope.listaOrdenes = () => {
        $rootScope.showLoader();
        $http({
            method: "GET",
            url: $rootScope.apiCnn + '/api/ordenes/lista',
            headers: {
                'Authorization': 'Bearer ' + b['token_web'],
                'Content-Type': 'application/json'
            }
        }).then(function mySuccess(response) {
            var res = response.data
            if (res.code == 405) {
                $rootScope.closeSession();
            }
            $rootScope.hideLoader();

            $scope.lista = res.data;
            if ($scope.listaTmp.length === 0) {
                setTimeout(function () {
                    $("#example1").DataTable({
                        "responsive": true, "lengthChange": false, "autoWidth": false

                    }).buttons().container().appendTo('#example1_wrapper .col-md-6:eq(0)');
                    $scope.listaTmp = res.data;
                }, 800)
            }


        }, function myError(response) {
            toastr.error('Upss, ocurrió un problema, intenta volver a iniciar la sesión o contacta a soporte')
        });
    }

    $scope.deleteRow = (id) => {
        $rootScope.showLoader();
        $http({
            method: "DELETE",
            url: $rootScope.apiCnn + '/api/orden/eliminar/' + id,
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



        }, function myError(response) {
            $rootScope.hideLoader();
            toastr.error('Upss, ocurrió un problema, intenta volver a iniciar la sesión o contacta a soporte')
        });
    }
});

app.controller('ordenFormInfoCtrl', ($scope, $http, $sce, $rootScope) => {
    b = JSON.parse(decodeURIComponent(localStorage.getItem('riskApp')));
    if (b == null) {
        $rootScope.closeSession();
    }

    $scope.input = {};
    $scope.empresas = [];
    $scope.proveedores = [];
    $scope.tipoOrden = [];
    $scope.actividades = [];
    $scope.actividadesEspecificas = [];

    $scope.conceptos = [{ 'descripcion': '', 'cantidad': null, 'valorUnitario': null, 'iva': null, 'valorTotal': null }];

    $scope.input.empresaId = '';
    $scope.input.proveedorId = '';
    $scope.input.tipoOrden = '';
    $scope.OrdenId = 0;

    $scope.catalogos = (id) => {
        $scope.OrdenId = id;
        $http({
            method: "GET",
            url: $rootScope.apiCnn + '/api/ordenes/catalogos',
            headers: {
                'Authorization': 'Bearer ' + b['token_web'],
                'Content-Type': 'application/json'
            }, data: $scope.input
        }).then(function mySuccess(response) {
            var res = response.data
            if (res.code == 405) {
                $rootScope.closeSession();
            }

            $scope.empresas = res.data.empresas;
            $scope.proveedores = res.data.proveedores;
            $scope.tipoOrden = res.data.tiposOrden;
            $scope.actividades = res.data.actividades;
            $scope.actividadesEspecificas = res.data.actividadEspecifica;

        }, function myError(response) {
            toastr.error('Upss, ocurrió un problema, intenta volver a iniciar la sesión o contacta a soporte')
        });
        $scope.info(id);
    }

    $scope.addConcepto = () => {
        console.log('ppp')
        var concepto = { 'descripcion': '', 'cantidad': null, 'valorUnitario': null, 'iva': null, 'valorTotal': null };
        console.log($scope.conceptos);
        $scope.conceptos.push(concepto);
    }

    $scope.rmConcepto = (pos) => {
        $scope.conceptos.splice(pos, 1);
    }

    $scope.calcularConcepto = (pos) => {

        if ($scope.conceptos[pos].horas !== null && $scope.conceptos[pos].valor_unitario !== null) {
            var iva = 0;
            if ($scope.conceptos[pos].iva !== null) {
                iva = (parseInt($scope.conceptos[pos].iva) / 100);
            }

            var subtotal = ($scope.conceptos[pos].horas * $scope.conceptos[pos].valor_unitario);


            var totalIva = (($scope.conceptos[pos].horas) * ($scope.conceptos[pos].valor_unitario)) * iva;
            var total = parseInt(subtotal) + parseInt(totalIva);

            var calculoIca = 0


            if ($scope.input.retencion_ica !== null) {
                var ica = ($scope.input.retencion_ica);
                calculoIca = ica * (total);
            }


            var calculoFuente = 0;
            if ($scope.input.retencion_fuente !== null) {
                calculoFuente = (parseInt($scope.input.retencion_fuente) * parseInt(total)) / 100;
            }

            var total_impuesto = calculoIca + calculoFuente;

            total = total - total_impuesto;

            $scope.conceptos[pos].valor_total = total;

        }
    }

    $scope.save = () => {
        $scope.input.fechaElaboracion = $("#fechaElaboracion").val();
        $scope.input.fechaCotizacion = $("#fechaCotizacion").val();

        if ($scope.input.empresaId === undefined || $scope.input.empresaId === '') {
            toastr.error('Debes ingresar la empresa');
            return
        }

        if ($scope.input.proveedorId === undefined || $scope.input.proveedorId === '') {
            toastr.error('Debes ingresar proveedor');
            return
        }

        if ($scope.input.fechaElaboracion === undefined || $scope.input.fechaElaboracion === '') {
            toastr.error('Debes ingresar fecha de elaboración');
            return
        }

        if ($scope.input.noCotizacion === undefined || $scope.input.noCotizacion === '') {
            toastr.error('Debes ingresar no de no cotización');
            return
        }

        if ($scope.input.tipoOrden === undefined || $scope.input.tipoOrden === '') {
            toastr.error('Debes ingresar tipo de orden');
            return
        }

        if ($scope.input.fechaCotizacion === undefined || $scope.input.fechaCotizacion === '') {
            toastr.error('Debes ingresar fecha de cotización');
            return
        }

        if ($scope.input.perfil === undefined || $scope.input.perfil === '') {
            toastr.error('Debes ingresar el perfil');
            return
        }

        for (var a = 0; a < $scope.conceptos.length; a++) {
            if ($scope.conceptos[a].descripcion == undefined || $scope.conceptos[a].descripcion == '') {
                toastr.error('Debes ingresar descripción de conceptos');
                return
            }

            if ($scope.conceptos[a].horas == undefined || $scope.conceptos[a].horas == '') {
                toastr.error('Debes ingresar cantidad de conceptos');
                return
            }
            if ($scope.conceptos[a].valor_unitario == undefined || $scope.conceptos[a].valor_unitario == '') {
                toastr.error('Debes ingresar Valor unitario de conceptos');
                return
            }

        }
        $scope.input.fechaElaboracion = $scope.input.fechaElaboracion !== '' ? moment($scope.input.fechaElaboracion, 'DD/MM/YYYY').format('YYYY-MM-DD') : $scope.input.fechaElaboracion;
        $scope.input.fechaCotizacion = $scope.input.fechaCotizacion !== '' ? moment($scope.input.fechaCotizacion, 'DD/MM/YYYY').format('YYYY-MM-DD') : $scope.input.fechaCotizacion;

        $scope.input.detalle = $scope.conceptos;
        $rootScope.showLoader();
        $http({
            method: "PUT",
            url: $rootScope.apiCnn + '/api/ordenes/actualizar',
            headers: {
                'Authorization': 'Bearer ' + b['token_web'],
                'Content-Type': 'application/json'
            }, data: $scope.input
        }).then(function mySuccess(response) {
            var res = response.data
            if (res.code == 405) {
                $rootScope.hideLoader();
                $rootScope.closeSession();
            }
            $rootScope.hideLoader();
            toastr.success('Orden agregada correctamente');


        }, function myError(response) {
            $rootScope.hideLoader();
            toastr.error('Upss, ocurrió un problema, intenta volver a iniciar la sesión o contacta a soporte')
        });


    }

    $scope.detalle = [];
    $scope.info = (id) => {
        $http({
            method: "GET",
            url: $rootScope.apiCnn + '/api/ordenes/detalle/' + $scope.OrdenId,
            headers: {
                'Authorization': 'Bearer ' + b['token_web'],
                'Content-Type': 'application/json'
            }
        }).then(function mySuccess(response) {
            var res = response.data
            if (res.code == 405) {
                $rootScope.closeSession();
            }
            console.log(res)
            $scope.detalle = res.data;
            $scope.input.id = res.data.orden.id;
            $scope.CentroCosto = res.data.centrosCostos;
            $scope.input.empresaId = String(res.data.orden.empresa_id);
            $scope.input.proveedorId = String(res.data.orden.proveedor_id);
            $scope.input.noCotizacion = res.data.orden.no_cotizacion;
            $scope.input.tipoOrden = res.data.orden.tipo_orden;
            $("#fechaElaboracion").val(res.data.orden.fecha_elaboracion);
            $("#fechaCotizacion").val(res.data.orden.fecha_cotizacion);

            $scope.input.actividad_especifica_id = String(res.data.orden.actividad_especifica_id);
            $scope.input.actividad_id = String(res.data.orden.actividad_id);
            $scope.input.perfil = String(res.data.orden.perfil);
            $scope.input.empresa_financiera_id = String(res.data.orden.empresa_financiera_id)
            $scope.conceptos = res.data.ordenDetalle;
            $scope.input.centro_costo_id = String(res.data.orden.centro_costos_id);

            $scope.input.retencion_ica = parseFloat(res.data.orden.retencion_ica);
            $scope.input.retencion_fuente = parseFloat(res.data.orden.retencion_fuente);
            console.log($scope.input.empresaId);
            setTimeout(function () {
                $scope.clickEnabled();
            }, 500)


        }, function myError(response) {
            toastr.error('Upss, ocurrió un problema, intenta volver a iniciar la sesión o contacta a soporte')
        });
    }

    $scope.clickEnabled = () => {

        $scope.input.centro_costo_id = String($scope.input.centro_costo_id);
    }

    $scope.catalogos();

    $scope.inputActividad = {};
    $scope.stateAction = '';
    $scope.openFormActividad = () => {
        $scope.listaActividad();
        $('#formActividad').modal('show');
        $scope.stateAction = 'lista';
    }
    $scope.returnActividad = () => { $scope.stateAction = 'lista'; }
    $scope.addActividad = () => { $scope.stateAction = 'formNew'; }
    $scope.upActividad = (id) => {
        var pos = $scope.listaActividades.findIndex(x => x.id === id);
        $scope.inputActividad = $scope.listaActividades[pos];
        $scope.stateAction = 'formEdit';
    }

    $scope.listaActividades = [];
    $scope.listaActividad = () => {
        $http({
            method: "GET",
            url: $rootScope.apiCnn + '/api/ordenes/actividadEspecifica',
            headers: {
                'Authorization': 'Bearer ' + b['token_web'],
                'Content-Type': 'application/json'
            }
        }).then(function mySuccess(response) {
            var res = response.data
            if (res.code == 405) {
                $rootScope.closeSession();
            }
            $scope.listaActividades = res.data;
            $scope.actividadesEspecificas = res.data;
        }, function myError(response) {
            toastr.error('Upss, ocurrió un problema, intenta volver a iniciar la sesión o contacta a soporte')
        });
    }

    $scope.saveActividad = () => {
        if ($scope.inputActividad.nombre == null || $scope.inputActividad.nombre === '') {
            toastr.error('Debes ingresar nombre de la actividad'); return;
        }

        $rootScope.showLoader();

        $http({
            method: "POST",
            url: $rootScope.apiCnn + '/api/ordenes/actividadEspecifica/add',
            headers: {
                'Authorization': 'Bearer ' + b['token_web'],
                'Content-Type': 'application/json'
            }, data: $scope.inputActividad
        }).then(function mySuccess(response) {
            var res = response.data
            $rootScope.hideLoader();
            if (res.code == 405) {
                $rootScope.hideLoader();
                $rootScope.closeSession();
            }
            toastr.success(res.message);
            $scope.stateAction = 'lista';
            $scope.listaActividad();
            $scope.inputActividad = {};
        }, function myError(response) {
            $rootScope.hideLoader();
            toastr.error('Upss, ocurrió un problema, intenta volver a iniciar la sesión o contacta a soporte')
        });

    }

    $scope.updateActividad = () => {
        if ($scope.inputActividad.nombre == null || $scope.inputActividad.nombre === '') {
            toastr.error('Debes ingresar nombre de la actividad'); return;
        }

        $http({
            method: "PUT",
            url: $rootScope.apiCnn + '/api/ordenes/actividadEspecifica/update',
            headers: {
                'Authorization': 'Bearer ' + b['token_web'],
                'Content-Type': 'application/json'
            }, data: $scope.inputActividad
        }).then(function mySuccess(response) {
            var res = response.data
            if (res.code == 405) {
                $rootScope.closeSession();
            }
            toastr.success(res.message);
            $scope.stateAction = 'lista';
            $scope.listaActividad();
            $scope.inputActividad = {};
        }, function myError(response) {
            toastr.error('Upss, ocurrió un problema, intenta volver a iniciar la sesión o contacta a soporte')
        });

    }

    $scope.eliminarActividad = (id) => {
        $http({
            method: "DELETE",
            url: $rootScope.apiCnn + '/api/ordenes/actividadEspecifica/' + id,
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
            $scope.stateAction = 'lista';
            $scope.listaActividad();
            $scope.inputActividad = {};
        }, function myError(response) {
            toastr.error('Upss, ocurrió un problema, intenta volver a iniciar la sesión o contacta a soporte')
        });
    }

});
