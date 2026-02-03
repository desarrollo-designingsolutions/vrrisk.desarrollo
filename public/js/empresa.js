app.controller('empresaCtrl', ($scope, $http, $rootScope) => {
    b = JSON.parse(decodeURIComponent(localStorage.getItem('riskApp')));
    if (b == null) {
        $rootScope.closeSession();
    }
    $scope.input = {};
    $scope.listaCiudades = [];

    $scope.listenBtn = (keyEvent) => {
        if (keyEvent.which === 13) {
            if ($scope.input.sedes > 0) {
                var tmp = $scope.listaCiudades.length + 1;
                if (tmp > $scope.input.sedes) {
                    toastr.warning('La cantidad de sedes no corresponde al número de sedes registradas');
                    return;
                }
                $scope.listaCiudades.push($scope.input.ciudades);
                console.log($scope.listaCiudades.length)
                $scope.input.ciudades = '';
            } else {
                toastr.error('Debes ingresar primero no de sedes');
            }
        }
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

    $scope.save = () => {
        $scope.input.fecha_inicio = $("#fecha_inicio").val();
        $scope.input.fecha_fin = $("#fecha_fin").val();

        if ($scope.input.fecha_fin === undefined || $scope.input.fecha_fin === '') {
            $scope.input.fecha_fin = '';
        }

        if ($scope.input.nit === undefined || $scope.input.nit === '') {
            toastr.error('Debes ingresar Nit');
            return
        }

        if ($scope.input.direccion === undefined || $scope.input.direccion === '') {
            toastr.error('Debes ingresar dirección de la empresa');
            return
        }

        if ($scope.input.nombre === undefined || $scope.input.nombre === '') {
            toastr.error('Debes ingresar Nombre de la empresa');
            return
        }

        if ($scope.input.persona_contacto === undefined || $scope.input.persona_contacto === '') {
            toastr.error('Debes ingresar persona de contacto');
            return
        }

        if ($scope.input.cargo === undefined || $scope.input.cargo === '') {
            toastr.error('Debes ingresar cargo');
            return
        }

        if ($scope.input.email === undefined || $scope.input.email === '') {
            toastr.error('Debes ingresar correo electrónico');
            return
        }

        if ($scope.input.telefono === undefined || $scope.input.telefono === '') {
            toastr.error('Debes ingresar teléfono');
            return
        }

        if ($scope.input.representante === undefined || $scope.input.representante === '') {
            toastr.error('Debes ingresar representante legal');
            return
        }

        if ($scope.input.comision === undefined || $scope.input.comision === '') {
            toastr.error('Debes ingresar % de comisión ');
            return
        }

        if ($scope.input.comision_empresa === undefined || $scope.input.comision_empresa === '') {
            toastr.error('Debes ingresar % de comisión de empresa ');
            return
        }

        if ($scope.input.codigo_actividad === undefined || $scope.input.codigo_actividad === '') {
            toastr.error('Debes ingresar código de actividad');
            return
        }

        if ($scope.input.gerente === undefined || $scope.input.gerente === '') {
            toastr.error('Debes ingresar gerente');
            return
        }

        if ($scope.input.telefono_gerente === undefined || $scope.input.telefono_gerente === '') {
            toastr.error('Debes ingresar gerente');
            return
        }
        if ($scope.input.correo_gerente === undefined || $scope.input.correo_gerente === '') {
            toastr.error('Debes ingresar gerente');
            return
        }

        if ($scope.input.fecha_inicio === undefined || $scope.input.fecha_inicio === '') {
            toastr.error('Debes ingresar fecha de inicio');
            return
        }

        if ($scope.input.cantidad_trabajadores === undefined || $scope.input.cantidad_trabajadores === '') {
            toastr.error('Debes ingresar cantidad de trabajadores');
            return
        }
        if ($scope.input.sedes === undefined || $scope.input.sedes === '') {
            toastr.error('Debes ingresar sede');
            return
        }

        if ($scope.listaCiudades.length === 0) {
            toastr.error('Debes ingresar almenos una ciudad');
            return
        }

        $scope.input.ciudades = $scope.listaCiudades;

        $rootScope.showLoader();
        $http({
            method: "POST",
            url: $rootScope.apiCnn + '/api/empresa/create',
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
            if (res.code === 400) {
                $rootScope.hideLoader();
                toastr.error(res.message);
                return
            }
            $rootScope.hideLoader();
            toastr.success('Empresa agregada correctamente');
            setTimeout(() => {
                window.location.href = $rootScope.apiCnn + "/empresas";
            }, 2000);

        }, function myError(response) {
            $rootScope.hideLoader();
            toastr.error('Upss, ocurrió un problema, intenta volver a iniciar la sesión o contacta a soporte')
        });

    }

    $scope.removeItem = (pos) => {
        $scope.listaCiudades.splice(pos, 1);
    }

    $scope.input.ciudades = [];
    $scope.getCiudades = () => {
        $http({
            method: "GET",
            url: $rootScope.apiCnn + '/api/empresa/ciudades',
            headers: {
                'Authorization': 'Bearer ' + b['token_web'],
                'Content-Type': 'application/json'
            }
        }).then(function mySuccess(response) {
            var res = response.data
            if (res.code == 405) {
                $rootScope.closeSession();
            }
            $scope.input.ciudades = res.data
            $scope.listaCiudades = res.data;

        }, function myError(response) {
            $rootScope.hideLoader();
            toastr.error('Upss, ocurrió un problema, intenta volver a iniciar la sesión o contacta a soporte')
        });
    }

    $scope.selectCiudad = (pos) => {

        console.log($scope.listaCiudades[pos])
        if ($scope.listaCiudades[pos].selected === undefined) {
            $scope.listaCiudades[pos].selected = 'si';
        } else {
            if ($scope.listaCiudades[pos].selected === 'si') {
                $scope.listaCiudades[pos].selected = 'no';
            } else {
                $scope.listaCiudades[pos].selected = 'si';
            }
        }
    }

    $scope.getCiudades();

});

app.controller('empresaListaCtrl', ($scope, $http, $rootScope) => {
    b = JSON.parse(decodeURIComponent(localStorage.getItem('riskApp')));
    if (b == null) {
        $rootScope.closeSession();
    }

    $scope.lista = [];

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
                    url: $rootScope.apiCnn + '/api/empresa/eliminar/' + id,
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
                    $scope.getLista();


                }, function myError(response) {
                    $rootScope.hideLoader();
                    toastr.error('Upss, ocurrió un problema, intenta volver a iniciar la sesión o contacta a soporte')
                });
            }
        })
    }

    $scope.getLista = () => {
        $http({
            method: "GET",
            url: $rootScope.apiCnn + '/api/empresa/lista',
            headers: {
                'Authorization': 'Bearer ' + b['token_web'],
                'Content-Type': 'application/json'
            }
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

app.controller('empresaInfoCtrl', ($scope, $http, $rootScope) => {
    b = JSON.parse(decodeURIComponent(localStorage.getItem('riskApp')));
    if (b == null) {
        $rootScope.closeSession();
    }

    $scope.input = {};
    $scope.lista = [];
    $scope.listaCiudades = [];

    $scope.getInfo = (id) => {
        $http({
            method: "GET",
            url: $rootScope.apiCnn + '/api/empresa/detalle/' + id,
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
            $scope.listaCiudades = res.data.ciudades;
            $scope.input.ciudades = "";
            $scope.input.comision = parseInt(res.data.comision)
            $scope.input.comision_empresa = parseInt(res.data.comision_empresa)

            $scope.input.codigo_actividad = res.data.codigo_actividad;
            $("#fecha_inicio").val(res.data.fecha_inicio);
            $("#fecha_fin").val(res.data.fecha_inicio);

        }, function myError(response) {
            toastr.error('Upss, ocurrió un problema, intenta volver a iniciar la sesión o contacta a soporte')
        });
    }

    $scope.listenBtn = (keyEvent) => {
        if (keyEvent.which === 13) {
            if ($scope.input.sedes > 0) {
                var tmp = $scope.listaCiudades.length + 1;
                if (tmp > $scope.input.sedes) {
                    toastr.warning('La cantidad de sedes no corresponde al número de sedes registradas');
                    return;
                }
                $scope.listaCiudades.push($scope.input.ciudades);
                console.log($scope.listaCiudades.length)
                $scope.input.ciudades = '';
            } else {
                toastr.error('Debes ingresar primero no de sedes');
            }
        }
    }

    $scope.removeItem = (pos) => {
        $scope.listaCiudades.splice(pos, 1);
    }

    $scope.save = () => {
        console.log($("#fecha_inicio").val())
        $scope.input.fecha_inicio = $("#fecha_inicio").val();
        $scope.input.fecha_fin = $("#fecha_fin").val();

        if ($scope.input.fecha_fin === undefined || $scope.input.fecha_fin === '') {
            $scope.input.fecha_fin = '';
        }


        if ($scope.input.nit === undefined || $scope.input.nit === '') {
            toastr.error('Debes ingresar Nit');
            return
        }

        if ($scope.input.direccion === undefined || $scope.input.direccion === '') {
            toastr.error('Debes ingresar dirección de la empresa');
            return
        }

        if ($scope.input.nombre === undefined || $scope.input.nombre === '') {
            toastr.error('Debes ingresar Nombre de la empresa');
            return
        }

        if ($scope.input.persona_contacto === undefined || $scope.input.persona_contacto === '') {
            toastr.error('Debes ingresar persona de contacto');
            return
        }

        if ($scope.input.cargo === undefined || $scope.input.cargo === '') {
            toastr.error('Debes ingresar cargo');
            return
        }

        if ($scope.input.email === undefined || $scope.input.email === '') {
            toastr.error('Debes ingresar correo electrónico');
            return
        }

        if ($scope.input.telefono === undefined || $scope.input.telefono === '') {
            toastr.error('Debes ingresar teléfono');
            return
        }

        if ($scope.input.representante === undefined || $scope.input.representante === '') {
            toastr.error('Debes ingresar representante legal');
            return
        }

        if ($scope.input.comision === undefined || $scope.input.comision === '') {
            toastr.error('Debes ingresar % de comisión ');
            return
        }

        if ($scope.input.comision_empresa === undefined || $scope.input.comision_empresa === '') {
            toastr.error('Debes ingresar % de comisión de empresa ');
            return
        }

        if ($scope.input.codigo_actividad === undefined || $scope.input.codigo_actividad === '') {
            toastr.error('Debes ingresar código de actividad');
            return
        }

        if ($scope.input.gerente === undefined || $scope.input.gerente === '') {
            toastr.error('Debes ingresar gerente');
            return
        }

        if ($scope.input.fecha_inicio === undefined || $scope.input.fecha_inicio === '') {
            toastr.error('Debes ingresar fecha de inicio');
            return
        }


        if ($scope.input.cantidad_trabajadores === undefined || $scope.input.cantidad_trabajadores === '') {
            toastr.error('Debes ingresar cantidad de trabajadores');
            return
        }
        if ($scope.input.sedes === undefined || $scope.input.sedes === '') {
            toastr.error('Debes ingresar sede');
            return
        }

        if ($scope.listaCiudades.length === 0) {
            toastr.error('Debes ingresar almenos una ciudad');
            return
        }

        $scope.input.ciudades = $scope.listaCiudades;

        $rootScope.showLoader();
        $http({
            method: "PUT",
            url: $rootScope.apiCnn + '/api/empresa/actualizar',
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
            toastr.success('Empresa actualizada correctamente');


        }, function myError(response) {
            $rootScope.hideLoader();
            toastr.error('Upss, ocurrió un problema, intenta volver a iniciar la sesión o contacta a soporte')
        });

    }


    $scope.getCiudades = () => {
        $http({
            method: "GET",
            url: $rootScope.apiCnn + '/api/empresa/ciudades',
            headers: {
                'Authorization': 'Bearer ' + b['token_web'],
                'Content-Type': 'application/json'
            }
        }).then(function mySuccess(response) {
            var res = response.data
            if (res.code == 405) {
                $rootScope.closeSession();
            }

            $scope.listaCiudades = res.data;

        }, function myError(response) {
            $rootScope.hideLoader();
            toastr.error('Upss, ocurrió un problema, intenta volver a iniciar la sesión o contacta a soporte')
        });
    }

    $scope.selectCiudad = (pos) => {

        console.log($scope.listaCiudades[pos])
        if ($scope.listaCiudades[pos].selected === undefined) {
            $scope.listaCiudades[pos].selected = 'si';
        } else {
            if ($scope.listaCiudades[pos].selected === 'si') {
                $scope.listaCiudades[pos].selected = 'no';
            } else {
                $scope.listaCiudades[pos].selected = 'si';
            }
        }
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

    //$scope.getCiudades();

});

