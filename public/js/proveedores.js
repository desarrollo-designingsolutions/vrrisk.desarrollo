app.controller('proveedoresCtrl', ($scope, $http, $rootScope)=>{
    b = JSON.parse(decodeURIComponent(localStorage.getItem('riskApp')));
    if(b == null){
        $rootScope.closeSession();
    }

    $scope.input = {};
    $scope.input.tipoPersona = '';
    $scope.input.actividad = '';
    $scope.input.Profesional = '';

    $scope.personas = [];
    $scope.actividades = [];
    $scope.profesionales = [];

    $scope.catalogos = ()=>{
        $http({
            method : "GET",
            url : $rootScope.apiCnn+'/api/proveedor/catalogos',
            headers:{
                'Authorization': 'Bearer '+b['token_web'],
                'Content-Type': 'application/json'
            },data: $scope.input
        }).then(function mySuccess(response) {
            var res = response.data
            if(res.code ==405){
                $rootScope.closeSession();
            }
            $scope.personas = res.data.tipoPersonas;
            $scope.actividades = res.data.actividad;
            $scope.profesionales = res.data.profesional;

        }, function myError(response) {
            toastr.error('Upss, ocurrió un problema, intenta volver a iniciar la sesión o contacta a soporte')
        });
    }

    $scope.save = ()=>{
        console.log($scope.input)
        if($scope.input.nombre == null || $scope.input.nombre ==='' ){
            toastr.error('Debes ingresar nombre');
            return;
        }
        if($scope.input.tipoPersona == null || $scope.input.tipoPersona ==='' ){
            toastr.error('Debes ingresar tipo de persona');
            return;
        }
        if($scope.input.nit == null || $scope.input.nit ==='' ){
            toastr.error('Debes ingresar Nit o C.C.');
            return;
        }
        if($scope.input.telefono == null || $scope.input.telefono ==='' ){
            toastr.error('Debes ingresar teléfono');
            return;
        }
        if($scope.input.contacto == null || $scope.input.contacto ==='' ){
            toastr.error('Debes ingresar contacto');
            return;
        }
        if($scope.input.ciudad == null || $scope.input.ciudad ==='' ){
            toastr.error('Debes ingresar ciudad');
            return;
        }
        if($scope.input.correo == null || $scope.input.correo ==='' ){
            toastr.error('Debes ingresar correo');
            return;
        }
        if($scope.input.direccion == null || $scope.input.direccion ==='' ){
            toastr.error('Debes ingresar dirección');
            return;
        }
        if($scope.input.actividad == null || $scope.input.actividad ==='' ){
            toastr.error('Debes ingresar actividad');
            return;
        }
        if($scope.input.Profesional == null || $scope.input.Profesional ==='' ){
            toastr.error('Debes ingresar profesional');
            return;
        }

        $rootScope.showLoader();

        $http({
            method : "POST",
            url : $rootScope.apiCnn+'/api/proveedor/create',
            headers:{
                'Authorization': 'Bearer '+b['token_web'],
                'Content-Type': 'application/json'
            }, data: $scope.input
        }).then(function mySuccess(response) {
            var res = response.data;
            if(res.code ==405){
                $rootScope.hideLoader();
                $rootScope.closeSession();
            }
            toastr.success(res.message);
            $rootScope.hideLoader();
            setTimeout(()=>{
                window.location.href = $rootScope.apiCnn+"/proveedores";
            }, 2000)
        }, function myError(response) {
            $rootScope.hideLoader();
            toastr.error('Upss, ocurrió un problema, intenta volver a iniciar la sesión o contacta a soporte')
        });

    };

});

app.controller('proveedoresInfoCtrl', ($scope, $http, $rootScope)=>{
    b = JSON.parse(decodeURIComponent(localStorage.getItem('riskApp')));
    if(b == null){
        $rootScope.closeSession();
    }
    $scope.input = {};
    $scope.input.tipoPersona = '';
    $scope.input.actividad = '';
    $scope.input.Profesional = '';

    $scope.personas = [];
    $scope.actividades = [];
    $scope.profesionales = [];

    $scope.catalogos = (id)=>{
        $http({
            method : "GET",
            url : $rootScope.apiCnn+'/api/proveedor/catalogos',
            headers:{
                'Authorization': 'Bearer '+b['token_web'],
                'Content-Type': 'application/json'
            },data: $scope.input
        }).then(function mySuccess(response) {
            var res = response.data
            if(res.code ==405){
                $rootScope.closeSession();
            }
            $scope.personas = res.data.tipoPersonas;
            $scope.actividades = res.data.actividad;
            $scope.profesionales = res.data.profesional;

        }, function myError(response) {
            toastr.error('Upss, ocurrió un problema, intenta volver a iniciar la sesión o contacta a soporte')
        });

        $scope.getInfo(id);
    }

    $scope.getInfo =(id)=> {
        $http({
            method : "GET",
            url : $rootScope.apiCnn+'/api/proveedor/detalle/'+id,
            headers:{
                'Authorization': 'Bearer '+b['token_web'],
                'Content-Type': 'application/json'
            }
        }).then(function mySuccess(response) {
            var res = response.data
            if(res.code ==405){
                $rootScope.closeSession();
            }
            $scope.input = res.data;

            $scope.input.tipoPersona = res.data.tipo_persona;

        }, function myError(response) {
            toastr.error('Upss, ocurrió un problema, intenta volver a iniciar la sesión o contacta a soporte')
        });
    }

    $scope.save = ()=>{
        console.log($scope.input)
        if($scope.input.nombre == null || $scope.input.nombre ==='' ){
            toastr.error('Debes ingresar nombre');
            return;
        }
        if($scope.input.tipoPersona == null || $scope.input.tipoPersona ==='' ){
            toastr.error('Debes ingresar tipo de persona');
            return;
        }
        if($scope.input.nit == null || $scope.input.nit ==='' ){
            toastr.error('Debes ingresar Nit o C.C.');
            return;
        }
        if($scope.input.telefono == null || $scope.input.telefono ==='' ){
            toastr.error('Debes ingresar teléfono');
            return;
        }
        if($scope.input.contacto == null || $scope.input.contacto ==='' ){
            toastr.error('Debes ingresar contacto');
            return;
        }
        if($scope.input.ciudad == null || $scope.input.ciudad ==='' ){
            toastr.error('Debes ingresar ciudad');
            return;
        }
        if($scope.input.correo == null || $scope.input.correo ==='' ){
            toastr.error('Debes ingresar correo');
            return;
        }
        if($scope.input.direccion == null || $scope.input.direccion ==='' ){
            toastr.error('Debes ingresar dirección');
            return;
        }
        if($scope.input.actividad == null || $scope.input.actividad ==='' ){
            toastr.error('Debes ingresar actividad');
            return;
        }
        if($scope.input.Profesional == null || $scope.input.Profesional ==='' ){
            toastr.error('Debes ingresar profesional');
            return;
        }

        $rootScope.showLoader();

        $http({
            method : "PUT",
            url : $rootScope.apiCnn+'/api/proveedor/actualizar',
            headers:{
                'Authorization': 'Bearer '+b['token_web'],
                'Content-Type': 'application/json'
            }, data: $scope.input
        }).then(function mySuccess(response) {
            var res = response.data;
            if(res.code ==405){
                $rootScope.hideLoader();
                $rootScope.closeSession();
            }
            toastr.success(res.message);
            $rootScope.hideLoader();
            setTimeout(()=>{
                window.location.href = $rootScope.apiCnn+"/proveedores";
            }, 2000)
        }, function myError(response) {
            $rootScope.hideLoader();
            toastr.error('Upss, ocurrió un problema, intenta volver a iniciar la sesión o contacta a soporte')
        });

    };

});

app.controller('proveedoresHomeCtrl', ($scope, $http, $rootScope)=>{
    b = JSON.parse(decodeURIComponent(localStorage.getItem('riskApp')));
    if(b == null){
        $rootScope.closeSession();
    }

    $scope.lista = [];

    $scope.lista = ()=>{
        $http({
            method : "GET",
            url : $rootScope.apiCnn+'/api/proveedor/lista',
            headers:{
                'Authorization': 'Bearer '+b['token_web'],
                'Content-Type': 'application/json'
            }, data: $scope.input
        }).then(function mySuccess(response) {
            var res = response.data;
            if(res.code ==405){
                $rootScope.hideLoader();
                $rootScope.closeSession();
            }

            $scope.lista = res.data;

            setTimeout(function(){
                $("#example1").DataTable({
                    "responsive": true, "lengthChange": false, "autoWidth": false

                  }).buttons().container().appendTo('#example1_wrapper .col-md-6:eq(0)');
            }, 800)

        }, function myError(response) {
            toastr.error('Upss, ocurrió un problema, intenta volver a iniciar la sesión o contacta a soporte')
        });
    }

    $scope.info = {};
    $scope.muestraDetalle = (pos)=>{
        //$rootScope.showLoader();
        $scope.info = $scope.lista[pos];
        console.log($scope.info)
        setTimeout(()=>{
            $rootScope.hideLoader();
        },2000);
    }



})
