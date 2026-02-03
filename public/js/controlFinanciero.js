app.controller('cuentasCtrl', ($scope, $http, $rootScope) => {

    b = JSON.parse(decodeURIComponent(localStorage.getItem('riskApp')));
    if (b == null) {
        $rootScope.closeSession();
    }

    $scope.input = {};
    $scope.items = [];
    $scope.categorias = [];
    $scope.subcategorias = [];
    $scope.items = [];
    $scope.state = '';

    $scope.openForm = (action, id) => {
        $scope.input = {};
        $scope.state = action;
        if (action === 'new') {
            $("#form_cuentas").modal('show');
        } else {
            $scope.detalleCuenta(id);
        }
    }

    $scope.delete = function (itemId) {
        $http({
            method: "POST",
            url: $rootScope.apiCnn + '/api/control-financiero/eliminar/' + itemId,
            headers: {
                'Authorization': 'Bearer ' + b['token_web'],
                'Content-Type': 'application/json'
            }
        }).then(function mySuccess(response) {
            var res = response.data
            if (res.code == 405) {
                $rootScope.closeSession();
            }
            toastr.success(res.message)

            setTimeout(() => {
                window.location.href = $rootScope.apiCnn + "/lista-cuentas";
            }, 2000)

        }, function myError(response) {
            toastr.error('Upss, ocurrió un problema, intenta volver a iniciar la sesión o contacta a soporte')
        });
    }

    $scope.listaCuentas = () => {
        $rootScope.showLoader();

        $http({
            method: "GET",
            url: $rootScope.apiCnn + '/api/control-financiero/items',
            headers: {
                'Authorization': 'Bearer ' + b['token_web'],
                'Content-Type': 'application/json'
            }
        }).then(function mySuccess(response) {
            var res = response.data
            if (res.code == 405) {
                $rootScope.closeSession();
            }
            $scope.items = res.data;
            if ($scope.state === '') {
                setTimeout(function () {
                    $("#example1").DataTable({
                        "responsive": true, "autoWidth": false

                    }).buttons().container().appendTo('#example1_wrapper .col-md-6:eq(0)');

                }, 500)
            }

            $rootScope.hideLoader();

        }, function myError(response) {
            toastr.error('Upss, ocurrió un problema, intenta volver a iniciar la sesión o contacta a soporte')
        });
    }

    $scope.categoria = () => {
        $http({
            method: "GET",
            url: $rootScope.apiCnn + '/api/control-financiero/categoria',
            headers: {
                'Authorization': 'Bearer ' + b['token_web'],
                'Content-Type': 'application/json'
            }
        }).then(function mySuccess(response) {
            var res = response.data
            if (res.code == 405) {
                $rootScope.closeSession();
            }

            $scope.categorias = res.data;

        }, function myError(response) {
            toastr.error('Upss, ocurrió un problema, intenta volver a iniciar la sesión o contacta a soporte')
        });
    }

    $scope.subcategoria = () => {
        $http({
            method: "GET",
            url: $rootScope.apiCnn + '/api/control-financiero/subcategorias/' + $scope.input.categoria_id,
            headers: {
                'Authorization': 'Bearer ' + b['token_web'],
                'Content-Type': 'application/json'
            }
        }).then(function mySuccess(response) {
            var res = response.data
            if (res.code == 405) {
                $rootScope.closeSession();
            }
            $("#form_cuentas").modal('show');
            $scope.subcategorias = res.data;

        }, function myError(response) {
            toastr.error('Upss, ocurrió un problema, intenta volver a iniciar la sesión o contacta a soporte')
        });
    }

    $scope.subcategoriaItems = () => {
        $http({
            method: "GET",
            url: $rootScope.apiCnn + '/api/control-financiero/subcategoria-items/' + $scope.input.subcategoria,
            headers: {
                'Authorization': 'Bearer ' + b['token_web'],
                'Content-Type': 'application/json'
            }
        }).then(function mySuccess(response) {
            var res = response.data
            if (res.code == 405) {
                $rootScope.closeSession();
            }
            $("#form_cuentas").modal('show');
            $scope.subcategorias = res.data;

        }, function myError(response) {
            toastr.error('Upss, ocurrió un problema, intenta volver a iniciar la sesión o contacta a soporte')
        });
    }

    $scope.detalleCuenta = (id) => {
        $scope.state = "edit";
        $http({
            method: "GET",
            url: $rootScope.apiCnn + '/api/control-financiero/detalle-item/' + id,
            headers: {
                'Authorization': 'Bearer ' + b['token_web'],
                'Content-Type': 'application/json'
            }
        }).then(function mySuccess(response) {
            var res = response.data
            if (res.code == 405) {
                $rootScope.closeSession();
            }
            $("#form_cuentas").modal('show');
            //$scope.input = res.data;
            $scope.subcategorias = res.data.subcategorias;
            $scope.input.categoria_id = String(res.data.categoria_id);
            $scope.input.id = res.data.id;
            $scope.input.categoria = String(res.data.categoriacategoria_id)
            $scope.input.subcategoria_id = String(res.data.subcategoria_id);
            $scope.input.nombre = res.data.subcategoria_item_nombre;

        }, function myError(response) {
            toastr.error('Upss, ocurrió un problema, intenta volver a iniciar la sesión o contacta a soporte')
        });
    }

    $scope.save = () => {
        if ($scope.input.subcategoria_id === undefined || $scope.input.subcategoria_id === '') {
            toastr.error('Debes ingresar la subcategoría');
            return;
        }

        if ($scope.input.nombre === undefined || $scope.input.nombre === '') {
            toastr.error('Debes ingresar el nombre de la cuenta');
            return;
        }

        $rootScope.showLoader();

        $http({
            method: "POST",
            url: $rootScope.apiCnn + '/api/control-financiero/add-cuenta',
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
            $("#form_cuentas").modal('hide');
            $scope.listaCuentas();
            toastr.success(res.message);

        }, function myError(response) {
            $rootScope.hideLoader();
            toastr.error('Upss, ocurrió un problema, intenta volver a iniciar la sesión o contacta a soporte')
        });
    }

    $scope.update = () => {
        if ($scope.input.subcategoria_id === undefined || $scope.input.subcategoria_id === '') {
            toastr.error('Debes ingresar la subcategoría');
            return;
        }

        if ($scope.input.nombre === undefined || $scope.input.nombre === '') {
            toastr.error('Debes ingresar el nombre de la cuenta');
            return;
        }

        $http({
            method: "PUT",
            url: $rootScope.apiCnn + '/api/control-financiero/actualizar-cuenta',
            headers: {
                'Authorization': 'Bearer ' + b['token_web'],
                'Content-Type': 'application/json'
            }, data: $scope.input
        }).then(function mySuccess(response) {
            var res = response.data
            if (res.code == 405) {
                $rootScope.closeSession();
            }
            $("#form_cuentas").modal('hide');
            $scope.listaCuentas();
            toastr.success(res.message);

        }, function myError(response) {
            toastr.error('Upss, ocurrió un problema, intenta volver a iniciar la sesión o contacta a soporte')
        });
    }

    $scope.listaCuentas();
    $scope.categoria();
});

app.controller('ClientesCtrl', ($scope, $http, $rootScope) => {
    b = JSON.parse(decodeURIComponent(localStorage.getItem('riskApp')));
    if (b == null) {
        $rootScope.closeSession();
    }

    $scope.clientes = [];
    $scope.input = {};
    $scope.state = '';

    $scope.listaClientes = () => {
        $rootScope.showLoader();
        $http({
            method: "GET",
            url: $rootScope.apiCnn + '/api/control-financiero/clientes',
            headers: {
                'Authorization': 'Bearer ' + b['token_web'],
                'Content-Type': 'application/json'
            }
        }).then(function mySuccess(response) {
            var res = response.data
            if (res.code == 405) {
                $rootScope.closeSession();
            }

            $scope.clientes = res.data;
            if ($scope.state === '') {
                setTimeout(function () {
                    $("#example1").DataTable({
                        "responsive": true, "autoWidth": false

                    }).buttons().container().appendTo('#example1_wrapper .col-md-6:eq(0)');

                }, 500)

            }
            $rootScope.hideLoader();

        }, function myError(response) {
            toastr.error('Upss, ocurrió un problema, intenta volver a iniciar la sesión o contacta a soporte')
        });
    }

    $scope.openForm = () => {
        $input = {}
        $scope.state = 'new';
        $("#formClientes").modal('show');
    }

    $scope.detalleCliente = (id) => {
        $scope.state = 'edit';
        $rootScope.showLoader();
        $http({
            method: "GET",
            url: $rootScope.apiCnn + '/api/control-financiero/cliente/' + id,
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
            setTimeout(function () {
                $("#formClientes").modal('show');
                $rootScope.hideLoader();
            }, 500)

        }, function myError(response) {
            toastr.error('Upss, ocurrió un problema, intenta volver a iniciar la sesión o contacta a soporte')
        });
    }

    $scope.update = () => {

        var methodApi = 'POST';
        var urlApi = '';

        if ($scope.input.nombre === undefined || $scope.input.nombre === '') {
            toastr.error('Debes ingresar el nombre del cliente')
            return;
        }

        if ($scope.input.nit === undefined || $scope.input.nit === '') {
            toastr.error('Debes ingresar el nit del cliente')
            return;
        }
        if ($scope.input.direccion === undefined || $scope.input.direccion === '') {
            toastr.error('Debes ingresar la dirección del cliente')
            return;
        }
        if ($scope.input.persona_contacto === undefined || $scope.input.persona_contacto === '') {
            toastr.error('Debes ingresar persona de contacto')
            return;
        }

        $rootScope.showLoader();

        $http({
            method: 'PUT',
            url: $rootScope.apiCnn + '/api/control-financiero/actualizar-cliente',
            headers: {
                'Authorization': 'Bearer ' + b['token_web'],
                'Content-Type': 'application/json'
            }, data: $scope.input
        }).then(function mySuccess(response) {
            var res = response.data
            if (res.code == 405) {
                $rootScope.closeSession();
            }

            $scope.input = res.data;
            setTimeout(function () {
                $("#formClientes").modal('hide');
                console.log(res)
                toastr.success(res.message)
                $scope.listaClientes();
            }, 500)

        }, function myError(response) {
            toastr.error('Upss, ocurrió un problema, intenta volver a iniciar la sesión o contacta a soporte')
        });

    }

    $scope.save = () => {

        var methodApi = 'POST';
        var urlApi = '';
        console.log($scope.input)
        if ($scope.input.nombre === undefined || $scope.input.nombre === '') {
            toastr.error('Debes ingresar el nombre del cliente')
            return;
        }
        if ($scope.input.nit === undefined || $scope.input.nit === '') {
            toastr.error('Debes ingresar el nit del cliente')
            return;
        }
        if ($scope.input.direccion === undefined || $scope.input.direccion === '') {
            toastr.error('Debes ingresar la dirección del cliente')
            return;
        }
        if ($scope.input.persona_contacto === undefined || $scope.input.persona_contacto === '') {
            toastr.error('Debes ingresar persona de contacto')
            return;
        }

        $rootScope.showLoader();

        $http({
            method: 'POST',
            url: $rootScope.apiCnn + '/api/control-financiero/add-cliente',
            headers: {
                'Authorization': 'Bearer ' + b['token_web'],
                'Content-Type': 'application/json'
            }, data: $scope.input
        }).then(function mySuccess(response) {
            var res = response.data
            if (res.code == 405) {
                $rootScope.closeSession();
                $rootScope.hideLoader();
            }

            $scope.input = res.data;
            setTimeout(function () {
                $("#formClientes").modal('hide');
                $rootScope.hideLoader();
                toastr.success(res.message)
                $scope.listaClientes();
            }, 500)

        }, function myError(response) {
            $rootScope.hideLoader();
            toastr.error('Upss, ocurrió un problema, intenta volver a iniciar la sesión o contacta a soporte')
        });

    }

    $scope.listaClientes();

});

app.controller('RegistroCtrl', ($scope, $http, $rootScope) => {


    b = JSON.parse(decodeURIComponent(localStorage.getItem('riskApp')));
    if (b == null) {
        $rootScope.closeSession();
    }

    $scope.input = {};
    $scope.items = [];
    $scope.clasificacion = [];
    $scope.planCuentas = [];
    $scope.formasPago = [];
    $scope.Bancos = [];
    $scope.CentroCosto = [];
    $scope.Cliente = [];
    $scope.empresas = [];
    $scope.state = '';
    $scope.movimientoId = '';
    $scope.input.fechaRegistro = moment(new Date(), 'DD/MM/YYYY').format('DD/MM/YYYY');
    $scope.input.iva = 0;
    $scope.input.discount = 0;
    $scope.input.reteiva = 0;



    $scope.rol = parseInt(b['rol']);
    if (parseInt(b['rol']) === 4) {
        $scope.input.empresas_financiero_id = '8';
    }

    if (parseInt(b['rol']) === 5) {
        $scope.input.empresas_financiero_id = '4';
    }

    $scope.changeValue = () => {
        $scope.discount();
    }

    $scope.iva = () => {
        $scope.input.valor = Number($scope.input.valor.replace(/\./g, ""));
        $scope.input.valor_total = Number($scope.input.valor_total.replace(/\./g, ""));
        $scope.input.iva = $scope.input.iva < 0 ? 0 : $scope.input.iva > 100 ? 100 : $scope.input.iva;
        $scope.input.reteiva = $scope.input.reteiva < 0 ? 0 : $scope.input.reteiva > 100 ? 100 : $scope.input.reteiva;
        $scope.input.valor_total = ($scope.input.valor + (($scope.input.valor * $scope.input.iva) / 100)) - $scope.input.discount - ((($scope.input.valor * $scope.input.iva) / 100) * $scope.input.reteiva / 100);
        $scope.input.valor_total = $scope.input.valor_total.toLocaleString('de-DE');
        $scope.input.valor = $scope.input.valor.toLocaleString('de-DE');
    }

    $scope.discount = () => {

        $scope.input.valor = Number($scope.input.valor.replace(/\./g, ""));
        $scope.input.valor_total = Number($scope.input.valor_total.replace(/\./g, ""));

        if ($scope.input.valor != undefined && $scope.input.valor > 0) {
            let retencion_ica = $scope.input.retencion_ica == undefined ? 0 : ($scope.input.valor * $scope.input.retencion_ica) / 100;
            let retencion_fuente = $scope.input.retencion_fuente == undefined ? 0 : ($scope.input.valor * $scope.input.retencion_fuente) / 100;
            $scope.input.discount = retencion_ica + retencion_fuente;
            $scope.input.valor_total = $scope.input.valor - $scope.input.discount;
            $scope.input.valor_total = $scope.input.valor_total.toLocaleString('de-DE');
            $scope.input.valor = $scope.input.valor.toLocaleString('de-DE');
            $scope.iva();
        }
    }

    $scope.valorTotal = () => {

        if ($scope.input.valor != undefined) {
            $scope.input.valor = $scope.input.valor.toLocaleString('de-DE');
            $scope.input.valor_total = $scope.input.valor.toLocaleString('de-DE');
            $scope.discount();
        }
    }

    $scope.catalogos = () => {
        $http({
            method: "GET",
            url: $rootScope.apiCnn + '/api/control-financiero/catalogos',
            headers: {
                'Authorization': 'Bearer ' + b['token_web'],
                'Content-Type': 'application/json'
            }
        }).then(function mySuccess(response) {
            var res = response.data
            if (res.code == 405) {
                $rootScope.closeSession();
            }

            $scope.clasificacion = res.data.clasificacion;
            $scope.formasPago = res.data.formasPago;
            $scope.Bancos = res.data.bancos;
            //$scope.CentroCosto = res.data.CentroCostos;
            $scope.Cliente = res.data.Clientes;

            VirtualSelect.init({
                ele: '#clients-select',
                disableSelectAll: true,
                options: res.data.Clientes,
                search: true,
                placeholder: "Selecciona una opción",
                searchPlaceholderText: "Buscando...",
            });
            $scope.empresas = res.data.empresas;

        }, function myError(response) {
            toastr.error('Upss, ocurrió un problema, intenta volver a iniciar la sesión o contacta a soporte')
        });

    }
    $scope.catalogos();

    $scope.getPlanCuentas = () => {
        $http({
            method: "GET",
            url: $rootScope.apiCnn + '/api/control-financiero/subcategoria-items/' + $scope.input.subcategoria_id,
            headers: {
                'Authorization': 'Bearer ' + b['token_web'],
                'Content-Type': 'application/json'
            }
        }).then(function mySuccess(response) {
            var res = response.data
            if (res.code == 405) {
                $rootScope.closeSession();
            }

            $scope.planCuentas = res.data;

        }, function myError(response) {
            toastr.error('Upss, ocurrió un problema, intenta volver a iniciar la sesión o contacta a soporte')
        });

    }

    $scope.movimientoDetalle = () => {
        $rootScope.showLoader();
        $http({
            method: "GET",
            url: $rootScope.apiCnn + '/api/control-financiero/detalle-movimiento/' + $scope.movimientoId,
            headers: {
                'Authorization': 'Bearer ' + b['token_web'],
                'Content-Type': 'application/json'
            }
        }).then(function mySuccess(response) {
            var res = response.data
            if (res.code == 405) {
                $rootScope.closeSession();
            }
            let ano = res.data.ano;
            $scope.CentroCosto = res.CentroCostos;
            $scope.planCuentas = res.planCuentas;
            $scope.input.id = res.data.id;
            $scope.input.mes = res.data.mes;
            $scope.input.ano = ano.toString();
            $scope.input.articulo = res.data.articulo;
            $scope.input.valor = res.data.valor.toLocaleString('de-DE');
            $scope.input.valor_total = res.data.valor_total.toLocaleString('de-DE');
            $scope.input.iva = res.data.iva;
            $scope.input.subcategoria_id = String(res.data.subcategoria_id);
            $scope.input.subcategoria_item_id = String(res.data.subcategoria_item_id);

            $scope.input.formas_pago_id = String(res.data.formas_pago_id);
            $scope.input.banco_id = String(res.data.banco_id);
            $scope.input.centro_costo_id = String(res.data.centro_costo_id);
            $scope.input.cliente_proveedor_id = String(res.data.cliente_proveedor_id);
            $scope.input.empresas_financiero_id = String(res.data.empresas_financiero_id);
            $scope.input.reteiva = res.data.reteiva;
            $scope.input.retencion_ica = res.data.retencion_ica;
            $scope.input.retencion_fuente = res.data.retencion_fuente;
            document.querySelector('#clients-select').setValue($scope.input.cliente_proveedor_id);

            $("#fechaPago").val(res.data.fecha_pago)
            $("#fechaRegistro").val(res.data.fecha_registro);
            $rootScope.hideLoader();

        }, function myError(response) {
            toastr.error('Upss, ocurrió un problema, intenta volver a iniciar la sesión o contacta a soporte')
        });
    }

    $scope.initForm = (action, id) => {

        $scope.movimientoId = id;

        $scope.state = action;
        if (action === 'edit') {
            setTimeout(function () {
                $scope.movimientoDetalle();
            }, 500)

        }


    }

    $scope.save = () => {
        $scope.input.fecha_pago = $("#fechaPago").val();
        $scope.input.fecha_registro = $("#fechaRegistro").val();
        $scope.input.cliente_proveedor_id = $('#clients-select').val();
        if ($scope.input.mes === undefined || $scope.input.mes === '') {
            toastr.error('Debes ingresar el campo mes');
            return
        }

        if ($scope.input.ano === undefined || $scope.input.ano === '') {
            toastr.error('Debes seleccionar el año'); return;
        }

        if ($scope.input.subcategoria_id === undefined || $scope.input.subcategoria_id === '') {
            toastr.error('Debes ingresar el campo clasificación');
            return
        }
        if ($scope.input.subcategoria_item_id === undefined || $scope.input.subcategoria_item_id === '') {
            toastr.error('Debes ingresar el campo plan de cuentas');
            return
        }
        if ($scope.input.articulo === undefined || $scope.input.articulo === '') {
            toastr.error('Debes ingresar el campo artículo');
            return
        }
        if ($scope.input.formas_pago_id === undefined || $scope.input.formas_pago_id === '') {
            toastr.error('Debes ingresar el campo forma de pago');
            return
        }
        if ($scope.input.banco_id === undefined || $scope.input.banco_id === '') {
            toastr.error('Debes ingresar el campo banco');
            return
        }
        if ($scope.input.centro_costo_id === undefined || $scope.input.centro_costo_id === '') {
            toastr.error('Debes ingresar el campo centro de costos');
            return
        }
        if ($scope.input.cliente_proveedor_id === undefined || $scope.input.cliente_proveedor_id === '') {
            toastr.error('Debes ingresar el campo cliente o proveedor');
            return
        }
        if ($scope.input.valor === undefined || $scope.input.valor === '') {
            toastr.error('Debes ingresar el campo valor');
            return
        }

        if ($scope.input.centro_costo_id === undefined || $scope.input.centro_costo_id === '') {
            toastr.error('Debes ingresar centro de costos');
            return
        }

        if ($scope.input.fecha_registro === undefined || $scope.input.fecha_registro === '') {
            toastr.error('Debes ingresar fecha de registro');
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

        if ($scope.input.iva === undefined || $scope.input.iva === '') {
            toastr.error('Debes agregar el IVA');
            return
        }
        $scope.input.fecha_registro = moment($scope.input.fecha_registro, 'DD/MM/YYYY').format('YYYY-MM-DD');
        $scope.input.fecha_pago = $scope.input.fecha_pago !== undefined && $scope.input.fecha_pago !== '' ? moment($scope.input.fecha_pago, 'DD/MM/YYYY').format('YYYY-MM-DD') : '';
        $scope.input.valor = Number(($scope.input.valor.replace(/\./g, "")).split(',')[0]);
        $scope.input.valor_total = Number(($scope.input.valor_total.replace(/\./g, "")).split(',')[0]);
        $scope.input.reteiva = $scope.input.reteiva === '' || $scope.input.reteiva === undefined ? 0 : $scope.input.reteiva;
        $rootScope.showLoader();

        $http({
            method: "POST",
            url: $rootScope.apiCnn + '/api/control-financiero/registrar-movimiento',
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

            if (res.code == 400) {
                $rootScope.hideLoader();
                toastr.error(res.message); return;
            }

            toastr.success(res.message)
            setTimeout(function () {
                $rootScope.hideLoader();
                window.location.href = $rootScope.apiCnn + "/registro-mensual";
            }, 2500)
        }, function myError(response) {
            $rootScope.hideLoader();
            toastr.error('Upss, ocurrió un problema, intenta volver a iniciar la sesión o contacta a soporte')
        });
    }

    $scope.update = () => {
        $scope.input.fecha_pago = $("#fechaPago").val();
        $scope.input.fecha_registro = $("#fechaRegistro").val();
        $scope.input.cliente_proveedor_id = $('#clients-select').val();
        if ($scope.input.mes === undefined || $scope.input.mes === '') {
            toastr.error('Debes ingresar el campo mes');
            return
        }
        if ($scope.input.ano === undefined || $scope.input.ano === '') {
            toastr.error('Debes seleccionar el año'); return;
        }
        if ($scope.input.subcategoria_id === undefined || $scope.input.subcategoria_id === '') {
            toastr.error('Debes ingresar el campo clasificación');
            return
        }
        if ($scope.input.subcategoria_item_id === undefined || $scope.input.subcategoria_item_id === '') {
            toastr.error('Debes ingresar el campo plan de cuentas');
            return
        }
        if ($scope.input.articulo === undefined || $scope.input.articulo === '') {
            toastr.error('Debes ingresar el campo artículo');
            return
        }
        if ($scope.input.formas_pago_id === undefined || $scope.input.formas_pago_id === '') {
            toastr.error('Debes ingresar el campo forma de pago');
            return
        }
        if ($scope.input.banco_id === undefined || $scope.input.banco_id === '') {
            toastr.error('Debes ingresar el campo banco');
            return
        }
        if ($scope.input.centro_costo_id === undefined || $scope.input.centro_costo_id === '') {
            toastr.error('Debes ingresar el campo centro de costos');
            return
        }
        if ($scope.input.cliente_proveedor_id === undefined || $scope.input.cliente_proveedor_id === '') {
            toastr.error('Debes ingresar el campo cliente o proveedor');
            return
        }
        if ($scope.input.valor === undefined || $scope.input.valor === '') {
            toastr.error('Debes ingresar el campo valor');
            return
        }
        if ($scope.input.fecha_registro === undefined || $scope.input.fecha_registro === '') {
            toastr.error('Debes ingresar fecha de registro');
            return
        }

        $scope.input.fecha_registro = moment($scope.input.fecha_registro, 'DD/MM/YYYY').format('YYYY-MM-DD');
        $scope.input.fecha_pago = $scope.input.fecha_pago !== undefined && $scope.input.fecha_pago !== '' ? moment($scope.input.fecha_pago, 'DD/MM/YYYY').format('YYYY-MM-DD') : '';
        $scope.input.valor = Number(($scope.input.valor.replace(/\./g, "")).split(',')[0]);
        $scope.input.valor_total = Number(($scope.input.valor_total.replace(/\./g, "")).split(',')[0]);
        $scope.input.reteiva = $scope.input.reteiva === '' || $scope.input.reteiva === undefined ? 0 : $scope.input.reteiva;
        $rootScope.showLoader();
        $http({
            method: "PUT",
            url: $rootScope.apiCnn + '/api/control-financiero/actualizar-movimiento',
            headers: {
                'Authorization': 'Bearer ' + b['token_web'],
                'Content-Type': 'application/json'
            }, data: $scope.input
        }).then(function mySuccess(response) {
            var res = response.data
            if (res.code == 405) {
                $rootScope.closeSession();
            }

            toastr.success(res.message)
            setTimeout(function () {
                window.location.href = $rootScope.apiCnn + "/registro-mensual";
            }, 2500)
        }, function myError(response) {
            toastr.error('Upss, ocurrió un problema, intenta volver a iniciar la sesión o contacta a soporte')
        });
    }

    $scope.catalogoCC = () => {
        $http({
            method: "GET",
            url: $rootScope.apiCnn + '/api/control-financiero/cc/filtro/' + $scope.input.empresas_financiero_id,
            headers: {
                'Authorization': 'Bearer ' + b['token_web'],
                'Content-Type': 'application/json'
            }, data: $scope.filter
        }).then(function mySuccess(response) {
            var res = response.data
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

app.controller('MovimientosCtrl', ($scope, $http, $rootScope) => {
    b = JSON.parse(decodeURIComponent(localStorage.getItem('riskApp')));
    if (b == null) {
        $rootScope.closeSession();
    }

    $scope.input = {};
    $scope.movimientos = [];
    $scope.detalleMes = false;
    $scope.tabla = [];
    $scope.section = 'lista';
    $scope.empresas = [];
    $scope.status = '';
    $scope.filter = {};
    $scope.resultVisible = 'no';

    $scope.rol = parseInt(b['rol']);
    if (parseInt(b['rol']) === 4) {
        $scope.filter.empresa_id = '8';
    }

    if (parseInt(b['rol']) === 5) {
        $scope.filter.empresa_id = '4';
    }

    $scope.init = function () {
        var dt = $("#movimientos").DataTable();
        dt.destroy();


        angular.element(document).ready(function () {
            dataTable = $('#movimientos');
            dataTable.DataTable({
                "language": {
                    "url": "//cdn.datatables.net/plug-ins/1.13.1/i18n/es-ES.json"
                }
            });

            dataTable_orders = $('#ordenes');
            dataTable_orders.DataTable({
                "language": {
                    "url": "//cdn.datatables.net/plug-ins/1.13.1/i18n/es-ES.json"
                },
                "columnDefs": [
                    { "type": "num-fmt", "targets": 'Total orden' },
                ],
            });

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
                $scope.input.photo = tmp;
            };

            setTimeout(() => {
                $("#sendData").click();
            }, 500);

            reader.onerror = function (error) {
                console.log('Error: ', error);
            };
        });
    }

    $scope.validateDoc = () => {
        $scope.input.photo = $scope.input.photo;
    }


    $scope.listaRegistros = () => {
        console.log("entro")
        $http({
            method: "GET",
            url: $rootScope.apiCnn + '/api/control-financiero/lista-movimientos',
            headers: {
                'Authorization': 'Bearer ' + b['token_web'],
                'Content-Type': 'application/json'
            }
        }).then(function mySuccess(response) {
            var res = response.data
            if (res.code == 405) {
                $rootScope.closeSession();
            }

            $scope.movimientos = res.data;

        }, function myError(response) {
            toastr.error('Upss, ocurrió un problema, intenta volver a iniciar la sesión o contacta a soporte')
        });
    }

    $scope.filtrar = () => {

        if ($scope.filter.empresa_id === undefined || $scope.filter.empresa_id === '') {
            toastr.error('Debes seleccionar empresa')
            return
        }

        if ($scope.filter.ano === undefined || $scope.filter.ano === '') {
            toastr.error('Debes seleccionar año')
            return
        }

        if ($scope.filter.mes === undefined || $scope.filter.mes === '') {
            toastr.error('Debes seleccionar mes')
            return
        }

        $http({
            method: "POST",
            url: $rootScope.apiCnn + '/api/control-financiero/filtro-movimientos',
            headers: {
                'Authorization': 'Bearer ' + b['token_web'],
                'Content-Type': 'application/json'
            }, data: $scope.filter
        }).then(function mySuccess(response) {
            var res = response.data
            if (res.code == 405) {
                $rootScope.closeSession();
            }

            if (res.code === 400) {
                toastr.info(res.message);
                return;
            }

            $scope.movimientos = res.data;
            $scope.detalleMes = false;
            $scope.resultVisible = 'si';

            var dt = $("#movimientos").DataTable();
            dt.destroy();
            var dt_order = $("#ordenes").DataTable();
            dt_order.destroy();

            angular.element(document).ready(function () {
                dataTable = $('#movimientos');
                dataTable.DataTable({
                    "language": {
                        "url": "//cdn.datatables.net/plug-ins/1.13.1/i18n/es-ES.json"
                    }
                });

                dataTable_orders = $('#ordenes');
                dataTable_orders.DataTable({
                    "language": {
                        "url": "//cdn.datatables.net/plug-ins/1.13.1/i18n/es-ES.json"
                    }
                });
            });

        }, function myError(response) {
            toastr.error('Upss, ocurrió un problema, intenta volver a iniciar la sesión o contacta a soporte')
        });


    }

    $scope.openEmpresa = () => {
        console.log('entro', $scope.section)
        $scope.section = 'lista';
        $("#empresasModal").modal('show');
        $scope.listaEmpresas();
    }

    $scope.listaEmpresas = () => {
        $http({
            method: "GET",
            url: $rootScope.apiCnn + '/api/control-financiero/empresas',
            headers: {
                'Authorization': 'Bearer ' + b['token_web'],
                'Content-Type': 'application/json'
            }
        }).then(function mySuccess(response) {
            var res = response.data
            if (res.code == 405) {
                $rootScope.closeSession();
            }
            $scope.section = 'lista';
            $scope.empresas = res.data;

        }, function myError(response) {
            toastr.error('Upss, ocurrió un problema, intenta volver a iniciar la sesión o contacta a soporte')
        });
    }

    $scope.detalleEmpresa = (id) => {
        $http({
            method: "GET",
            url: $rootScope.apiCnn + '/api/control-financiero/detalle-empresa/' + id,
            headers: {
                'Authorization': 'Bearer ' + b['token_web'],
                'Content-Type': 'application/json'
            }
        }).then(function mySuccess(response) {
            var res = response.data
            if (res.code == 405) {
                $rootScope.closeSession();
            }
            setTimeout(function () {
                $scope.input = res.data;
            }, 500)

        }, function myError(response) {
            toastr.error('Upss, ocurrió un problema, intenta volver a iniciar la sesión o contacta a soporte')
        });
    }

    $scope.crearEmpresa = () => {
        if($scope.input.photo){
            $scope.input.nombreLogo =  $scope.input.photo.name;
        }
        $http({
            method: "POST",
            url: $rootScope.apiCnn + '/api/control-financiero/agregar-empresa',
            headers: {
                'Authorization': 'Bearer ' + b['token_web'],
                'Content-Type': 'application/json'
            }, data: $scope.input
        }).then(function mySuccess(response) {
            var res = response.data
            if (res.code == 405) {
                $rootScope.closeSession();
            }
            $scope.listaEmpresas();
            toastr.success(res.message);
            $scope.actionEmpresa('lista');
        }, function myError(response) {
            toastr.error('Upss, ocurrió un problema, intenta volver a iniciar la sesión o contacta a soporte')
        });
    }

    $scope.actualizarEmpresa = () => {
        if($scope.input.photo){
            $scope.input.nombreLogo =  $scope.input.photo.name;
        }
        $http({
            method: "PUT",
            url: $rootScope.apiCnn + '/api/control-financiero/actualizar-empresa',
            headers: {
                'Authorization': 'Bearer ' + b['token_web'],
                'Content-Type': 'application/json'
            }, data: $scope.input
        }).then(function mySuccess(response) {
            var res = response.data
            if (res.code == 405) {
                $rootScope.closeSession();
            }

            $scope.listaEmpresas();
            toastr.success(res.message);
            $scope.actionEmpresa('lista');

        }, function myError(response) {
            toastr.error('Upss, ocurrió un problema, intenta volver a iniciar la sesión o contacta a soporte')
        });
    }

    $scope.actionEmpresa = (action, status = null, id = null) => {
        $scope.input = {};
        $scope.section = action;
        $scope.status = status;
        if ($scope.section === 'formEdit') {
            var ind = $scope.empresas.findIndex(x => x.id === id);

            $scope.input = $scope.empresas[ind];

        }
    }

    $scope.facturas = [];
    $scope.facturaInput = {};
    $scope.activeDatatable = 'no';
    $scope.showFacturas = (id) => {
        console.log($scope.facturas);
        $scope.facturaInput = {};
        $scope.facturaInput.id = id;
        $http({
            method: "GET",
            url: $rootScope.apiCnn + '/api/control-financiero/empresa/facturas',
            headers: {
                'Authorization': 'Bearer ' + b['token_web'],
                'Content-Type': 'application/json'
            }, data: $scope.filter
        }).then(function mySuccess(response) {
            var res = response.data
            if (res.code == 405) {
                $rootScope.closeSession();
            }

            $scope.facturas = res.data;
            $('#facturasModal').modal('show');
            if ($scope.activeDatatable === 'no') {
                setTimeout(function () {
                    $("#example3").DataTable({
                        "responsive": true, "autoWidth": false

                    }).buttons().container().appendTo('#example3_wrapper .col-md-6:eq(0)');
                    $scope.activeDatatable = 'si';
                }, 500)

            }


        }, function myError(response) {
            toastr.error('Upss, ocurrió un problema, intenta volver a iniciar la sesión o contacta a soporte')
        });


    }

    $scope.changeOptionFactura = (id) => {
        $scope.facturaInput.facturaId = id;
    }

    $scope.saveFactura = () => {

        if ($scope.facturaInput.facturaId === null || $scope.facturaInput.facturaId === '') {
            toastr.error('Debes seleccionar una factura')
            return
        }
        $rootScope.showLoader();
        $http({
            method: "POST",
            url: $rootScope.apiCnn + '/api/control-financiero/empresa/asigna-factura',
            headers: {
                'Authorization': 'Bearer ' + b['token_web'],
                'Content-Type': 'application/json'
            }, data: $scope.facturaInput
        }).then(function mySuccess(response) {
            var res = response.data
            if (res.code == 405) {
                $rootScope.hideLoader();
                $rootScope.closeSession();
            }
            $rootScope.hideLoader();
            $scope.filtrar();
            toastr.success(res.message);
            $('#facturasModal').modal('hide');

        }, function myError(response) {
            $rootScope.hideLoader();
            toastr.error('Upss, ocurrió un problema, intenta volver a iniciar la sesión o contacta a soporte')
        });
    }

    $scope.deleteRow = (id) => {
        $rootScope.showLoader();
        $http({
            method: "DELETE",
            url: $rootScope.apiCnn + '/api/control-financiero/eliminar-movimiento/' + id,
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

            toastr.success(res.message);

            $scope.filtrar();


        }, function myError(response) {
            toastr.error('Upss, ocurrió un problema, intenta volver a iniciar la sesión o contacta a soporte')
        });
    }



});

app.controller('PlanteamientosCtrl', ($scope, $http, $rootScope) => {
    b = JSON.parse(decodeURIComponent(localStorage.getItem('riskApp')));
    if (b == null) {
        $rootScope.closeSession();
    }

    $scope.filterInput = {};
    $scope.input = {};
    $scope.filter = {};
    $scope.planteamientos = [];

    $scope.openForm = (state, id = null) => {
        $scope.input.state = state;
        $scope.input.mes = 'Enero';
        var year = new Date().getFullYear();
        $scope.input.ano = String(year);
        $('#formRegistros').modal('show');
    }

    $scope.filtrar = () => {
        if ($scope.filter.empresa_id == null || $scope.filter.empresa_id === '') {
            toastr.error('Debes seleccionar la empresa'); return;
        }

        if ($scope.filter.ano == null || $scope.filter.ano === '') {
            toastr.error('Debes seleccionar mes'); return;
        }

        $http({
            method: "POST",
            url: $rootScope.apiCnn + '/api/control-financiero/empresa/lista-planteamientos',
            headers: {
                'Authorization': 'Bearer ' + b['token_web'],
                'Content-Type': 'application/json'
            }, data: $scope.filter
        }).then(function mySuccess(response) {
            var res = response.data
            if (res.code === 400) {
                toastr.info('res.message');
                return;
            }

            $scope.planteamientos = res.data;
        }, function myError(response) {
            toastr.error('Upss, ocurrió un problema, intenta volver a iniciar la sesión o contacta a soporte')
        });

    }

    $scope.save = () => {
        if ($scope.input.empresa_id == null || $scope.input.empresa_id === '') {
            toastr.error('Debes seleccionar la empresa'); return;
        }

        if ($scope.input.mes == null || $scope.input.mes === '') {
            toastr.error('Debes seleccionar mes'); return;
        }

        if ($scope.input.ano == null || $scope.input.ano === '') {
            toastr.error('Debes seleccionar el año'); return;
        }

        if ($scope.input.saldo_inicial == null || $scope.input.saldo_inicial === '') {
            toastr.error('Debes agregar saldo inicial'); return;
        }

        if ($scope.input.ingreso_meta == null || $scope.input.ingreso_meta === '') {
            toastr.error('Debes agregar ingreso meta'); return;
        }

        if ($scope.input.costo_gasto_meta == null || $scope.input.costo_gasto_meta === '') {
            toastr.error('Debes agregar Costo / Gasto meta '); return;
        }
        $rootScope.showLoader();

        $http({
            method: "POST",
            url: $rootScope.apiCnn + '/api/control-financiero/empresa/add-planteamiento',
            headers: {
                'Authorization': 'Bearer ' + b['token_web'],
                'Content-Type': 'application/json'
            }, data: $scope.input
        }).then(function mySuccess(response) {
            var res = response.data
            $scope.input = {};
            $rootScope.hideLoader();
            toastr.success(res.message);
            $('#formRegistros').modal('hide');
        }, function myError(response) {
            $rootScope.hideLoader();
            toastr.error('Upss, ocurrió un problema, intenta volver a iniciar la sesión o contacta a soporte')
        });

    }

    $scope.update = () => {

        if ($scope.input.empresa_id == null || $scope.input.empresa_id === '') {
            toastr.error('Debes seleccionar la empresa'); return;
        }

        if ($scope.input.mes == null || $scope.input.mes === '') {
            toastr.error('Debes seleccionar mes'); return;
        }

        if ($scope.input.ano == null || $scope.input.ano === '') {
            toastr.error('Debes seleccionar el año'); return;
        }

        if ($scope.input.saldo_inicial == null || $scope.input.saldo_inicial === '') {
            toastr.error('Debes agregar saldo inicial'); return;
        }

        if ($scope.input.ingreso_meta == null || $scope.input.ingreso_meta === '') {
            toastr.error('Debes agregar ingreso meto'); return;
        }

        $http({
            method: "PUT",
            url: $rootScope.apiCnn + '/api/control-financiero/empresa/edit-planteamiento',
            headers: {
                'Authorization': 'Bearer ' + b['token_web'],
                'Content-Type': 'application/json'
            }, data: $scope.input
        }).then(function mySuccess(response) {
            var res = response.data
            $scope.input = {};
            toastr.success(res.message);
            $('#formRegistros').modal('hide');
            $scope.filtrar();
        }, function myError(response) {
            toastr.error('Upss, ocurrió un problema, intenta volver a iniciar la sesión o contacta a soporte')
        });
    }

    $scope.info = (id) => {
        $rootScope.showLoader();
        $http({
            method: "GET",
            url: $rootScope.apiCnn + '/api/control-financiero/empresa/planteamiento/' + id,
            headers: {
                'Authorization': 'Bearer ' + b['token_web'],
                'Content-Type': 'application/json'
            }
        }).then(function mySuccess(response) {
            var res = response.data

            $rootScope.hideLoader();
            $scope.input = res.data;
            $scope.input.empresa_id = String(res.data.empresa_id);
            $scope.input.ano = String(res.data.ano);
            $scope.input.state = 'edit';

            $('#formRegistros').modal('show');

        }, function myError(response) {
            toastr.error('Upss, ocurrió un problema, intenta volver a iniciar la sesión o contacta a soporte')
        });
    }

    $scope.delete = (id) => {
        $http({
            method: "DELETE",
            url: $rootScope.apiCnn + '/api/control-financiero/empresa/delete-planteamiento/' + id,
            headers: {
                'Authorization': 'Bearer ' + b['token_web'],
                'Content-Type': 'application/json'
            }, data: $scope.input
        }).then(function mySuccess(response) {
            var res = response.data
            toastr.success(res.message);
            $scope.filtrar();
        }, function myError(response) {
            toastr.error('Upss, ocurrió un problema, intenta volver a iniciar la sesión o contacta a soporte')
        });
    }


});

app.controller('CostosCtrl', ($scope, $http, $rootScope) => {
    b = JSON.parse(decodeURIComponent(localStorage.getItem('riskApp')));
    if (b == null) {
        $rootScope.closeSession();
    }

    $scope.state = '';
    $scope.input = {};
    $scope.listaCentros = {};

    $scope.openForm = (state, id = null) => {
        $scope.state = state;
        $('#form_costos').modal('show')
    }

    $scope.filter = () => {
        if ($scope.filter.empresa_id == null || $scope.filter.empresa_id === '') {
            toastr.error('Debes seleccionar la empresa'); return;
        }

        $http({
            method: "GET",
            url: $rootScope.apiCnn + '/api/control-financiero/cc/filtro/' + $scope.filter.empresa_id,
            headers: {
                'Authorization': 'Bearer ' + b['token_web'],
                'Content-Type': 'application/json'
            }, data: $scope.filter
        }).then(function mySuccess(response) {
            var res = response.data
            if (res.code === 400) {
                toastr.info('res.message');
                return;
            }

            $scope.listaCentros = res.data;
        }, function myError(response) {
            toastr.error('Upss, ocurrió un problema, intenta volver a iniciar la sesión o contacta a soporte')
        });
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
                    url: $rootScope.apiCnn + '/api/control-financiero/eliminar-centro-costo/' + id,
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
                    $scope.filter();


                }, function myError(response) {
                    $rootScope.hideLoader();
                    toastr.error('Upss, ocurrió un problema, intenta volver a iniciar la sesión o contacta a soporte')
                });
            }
        })
    }

    $scope.info = (id) => {
        $http({
            method: "GET",
            url: $rootScope.apiCnn + '/api/control-financiero/cc/info/' + id,
            headers: {
                'Authorization': 'Bearer ' + b['token_web'],
                'Content-Type': 'application/json'
            }, data: $scope.filter
        }).then(function mySuccess(response) {
            var res = response.data
            if (res.code === 400) {
                toastr.info('res.message');
                return;
            }

            $scope.input = res.data;
            $scope.input.empresa_id = String(res.data.empresa_id);
            $scope.state = 'edit';

            $('#form_costos').modal('show')
        }, function myError(response) {
            toastr.error('Upss, ocurrió un problema, intenta volver a iniciar la sesión o contacta a soporte')
        });
    }

    $scope.save = () => {
        if ($scope.input.empresa_id == null || $scope.input.empresa_id === '') {
            toastr.error('Debes seleccionar la empresa'); return;
        }

        if ($scope.input.nombre == null || $scope.input.nombre === '') {
            toastr.error('Debes nombre del centro de costos'); return;
        }

        $rootScope.showLoader();

        $http({
            method: "POST",
            url: $rootScope.apiCnn + '/api/control-financiero/cc/nuevoCC',
            headers: {
                'Authorization': 'Bearer ' + b['token_web'],
                'Content-Type': 'application/json'
            }, data: $scope.input
        }).then(function mySuccess(response) {
            var res = response.data
            $rootScope.hideLoader();
            if (res.code === 400) {
                toastr.info('res.message');
                $rootScope.hideLoader();
                return;
            }
            toastr.success(res.message);
            $('#form_costos').modal('hide')
            $scope.input = {};

        }, function myError(response) {
            $rootScope.hideLoader();
            toastr.error('Upss, ocurrió un problema, intenta volver a iniciar la sesión o contacta a soporte')
        });
    }

    $scope.update = () => {
        if ($scope.input.empresa_id == null || $scope.input.empresa_id === '') {
            toastr.error('Debes seleccionar la empresa'); return;
        }

        if ($scope.input.nombre == null || $scope.input.nombre === '') {
            toastr.error('Debes nombre del centro de costos'); return;
        }

        $http({
            method: "PUT",
            url: $rootScope.apiCnn + '/api/control-financiero/cc/actualizarCC',
            headers: {
                'Authorization': 'Bearer ' + b['token_web'],
                'Content-Type': 'application/json'
            }, data: $scope.input
        }).then(function mySuccess(response) {
            var res = response.data

            if (res.code === 400) {
                toastr.info('res.message');
                return;
            }
            toastr.success(res.message);
            $('#form_costos').modal('hide')
            $scope.input = {};

        }, function myError(response) {
            toastr.error('Upss, ocurrió un problema, intenta volver a iniciar la sesión o contacta a soporte')
        });
    }
});





