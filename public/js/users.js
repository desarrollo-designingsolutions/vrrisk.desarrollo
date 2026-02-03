app.controller('loginCtrl', ($scope, $http, $sce, $rootScope)=>{
    var b = JSON.parse(decodeURIComponent(localStorage.getItem('riskApp')));
    $scope.section = 'login';

    if(b !== null){
        window.location.href = $rootScope.apiCnn+"/dashboard";
    }
    $scope.input = {};
    $scope.inputRestore = {};

    $scope.validaCredenciales = function(){
        console.log($rootScope.apiCnn)
        if($scope.input.email === undefined || $scope.input.email === ''){
            toastr.error('Debes ingresar tu correo ');
            return;
        }

        if($scope.input.password === undefined || $scope.input.password === ''){
            toastr.error('Debes ingresar tu correo ');
            return;
        }

        $http({
            method : "POST",
            url : $rootScope.apiCnn+'/api/login',
            headers:{
                'Content-Type': 'application/json'
            },data: $scope.input
        }).then(function mySuccess(response) {
            var res = response.data

            if(res.code === 401){
                toastr.error( res.message );
                return
            }

            var localDisk = localStorage.setItem('riskApp', encodeURIComponent(JSON.stringify(res.data) ) );

            setTimeout(()=>{
                if(parseInt(res.data.rol) === 4){
                    window.location.href = $rootScope.apiCnn+"/registro-mensual";
                }else{
                    window.location.href = $rootScope.apiCnn+"/dashboard";
                }

            },1500)


        }, function myError(response) {
            toastr.error('Upss, ocurrió un problema, intenta volver a iniciar la sesión o contacta a soporte')
        });

    }

    $scope.formForget = ()=>{
        $scope.section = 'restore';
    }

    $scope.sendMail=()=>{
        if($scope.inputRestore.email === undefined || $scope.inputRestore.email === ''){
            toastr.error('Debes ingresar tu correo ');
            return;
        }

        $http({
            method : "POST",
            url : $rootScope.apiCnn+'/api/usuario/restore-password',
            headers:{
                'Content-Type': 'application/json'
            },data: $scope.inputRestore
        }).then(function mySuccess(response) {
            var res = response.data

            if(res.code === 401){
                toastr.error( res.message );
                return
            }

            toastr.success(res.message);


                console.log('entro')
                $scope.inputRestore = {}
                $scope.section = 'login';



        }, function myError(response) {
            toastr.error('Upss, ocurrió un problema, intenta volver a iniciar la sesión o contacta a soporte')
        });

    }

});


app.controller('dashboardCtrl', ($scope, $http, $sce, $rootScope)=>{
    var b = JSON.parse(decodeURIComponent(localStorage.getItem('riskApp')));

    if(b == null){
        $rootScope.closeSession();
    }

});

app.controller('usuariosCtrl', ($scope, $http, $sce, $rootScope)=>{
    var b = JSON.parse(decodeURIComponent(localStorage.getItem('riskApp')));
    if(b == null){
        $rootScope.closeSession();
    }

    $scope.lista = [];

    $scope.delete = function(userId){
        $http({
            method : "POST",
            url : $rootScope.apiCnn+'/api/usuario/eliminar/' + userId,
            headers:{
                'Authorization': 'Bearer '+b['token_web'],
                'Content-Type': 'application/json'
            }
        }).then(function mySuccess(response) {
            var res = response.data
            if(res.code ==405){
                $rootScope.closeSession();
            }
            toastr.success(res.message)

            setTimeout(()=>{
                window.location.href = $rootScope.apiCnn+"/usuarios";
            }, 2000)

        }, function myError(response) {
            toastr.error('Upss, ocurrió un problema, intenta volver a iniciar la sesión o contacta a soporte')
        });
    }

    $scope.listaUsuarios = function(){
        $http({
            method : "GET",
            url : $rootScope.apiCnn+'/api/usuario/lista',
            headers:{
                'Authorization': 'Bearer '+b['token_web'],
                'Content-Type': 'application/json'
            },data: $scope.input
        }).then(function mySuccess(response) {
            var res = response.data
            if(res.code ==405){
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

    $scope.inputPassword = {};
    $scope.formPassword = (userId)=>{
        $scope.inputPassword.id = userId;
        $('#refreshPassword').modal('show')
    }

    $scope.actionPassword=()=>{
        if($scope.inputPassword.password === null || $scope.inputPassword.password ===''){
            toastr.error('Debes ingresar el campo contraseña'); return;
        }
        if($scope.inputPassword.cpassword === null || $scope.inputPassword.cpassword ===''){
            toastr.error('Debes ingresar el campo confrimar contraseña'); return;
        }

        if($scope.inputPassword.password  !== $scope.inputPassword.cpassword  ){
            toastr.error('Las contraseñas no coinciden'); return;
        }

        $http({
            method : "POST",
            url : $rootScope.apiCnn+'/api/usuarios/refresh-password',
            headers:{
                'Authorization': 'Bearer '+b['token_web'],
                'Content-Type': 'application/json'
            },data: $scope.inputPassword
        }).then(function mySuccess(response) {
            var res = response.data
            if(res.code ==405){
                $rootScope.closeSession();
            }

            toastr.success(res.message)
            $('#refreshPassword').modal('hide')
            $scope.inputPassword = {};

        }, function myError(response) {
            toastr.error('Upss, ocurrió un problema, intenta volver a iniciar la sesión o contacta a soporte')
        });
    }


});

app.controller('usuariosCreateCtrl', ($scope, $http, $sce, $rootScope)=>{
    var b = JSON.parse(decodeURIComponent(localStorage.getItem('riskApp')));
    if(b == null){
        $rootScope.closeSession();
    }

    $scope.input = {};
    $scope.listaRoles = [];

    $scope.roles = ()=>{
        $http({
            method : "GET",
            url : $rootScope.apiCnn+'/api/roles/lista',
            headers:{
                'Authorization': 'Bearer '+b['token_web'],
                'Content-Type': 'application/json'
            },data: $scope.input
        }).then(function mySuccess(response) {
            var res = response.data
            console.log(res);

            if(res.code ==405){
                $rootScope.closeSession();
            }

            $scope.listaRoles = res.data;
        }, function myError(response) {
            toastr.error('Upss, ocurrió un problema, intenta volver a iniciar la sesión o contacta a soporte')
        });
    }

    $scope.save = ()=>{
        if($scope.input.nombre == null || $scope.input.nombre == ''){
            toastr.error('Debes ingresar el campo nombre');
            return
        }

        if($scope.input.apellido == null || $scope.input.apellido == ''){
            toastr.error('Debes ingresar el campo apellido');
            return
        }

        if($scope.input.email == null || $scope.input.email == ''){
            toastr.error('Debes ingresar el campo email');
            return
        }

        if($scope.input.rol == null || $scope.input.rol == ''){
            toastr.error('Debes ingresar el rol del usuario');
            return
        }

        if($scope.input.password == null || $scope.input.password == ''){
            toastr.error('Debes ingresar el campo contraseña ');
            return
        }

        if($scope.input.cpassword == null || $scope.input.cpassword == ''){
            toastr.error('Debes confirmar la contraseña');
            return
        }

        if($scope.input.password  !== $scope.input.cpassword ){
            toastr.error('Las contraseñas no coinciden');
            return
        }

        $rootScope.showLoader();

        $http({
            method : "POST",
            url : $rootScope.apiCnn+'/api/usuario/create',
            headers:{
                'Authorization': 'Bearer '+b['token_web'],
                'Content-Type': 'application/json'
            },data: $scope.input
        }).then(function mySuccess(response) {
            var res = response.data
            if(res.code ==405){
                $rootScope.hideLoader();
                $rootScope.closeSession();
            }

            if(res.code===401){
                $rootScope.hideLoader();
                toastr.error(res.message);
                return
            }

            if(res.code===200){
                $rootScope.hideLoader();
                toastr.success(res.message);
                setTimeout(()=>{
                    window.location.href = $rootScope.apiCnn+"/usuarios";
                },1500)
                return
            }

        }, function myError(response) {
            $rootScope.hideLoader();
            toastr.error('Upss, ocurrió un problema, intenta volver a iniciar la sesión o contacta a soporte')
        });


    }
});

app.controller('usuariosInfoCtrl', ($scope, $http, $sce, $rootScope)=>{
    var b = JSON.parse(decodeURIComponent(localStorage.getItem('riskApp')));
    if(b == null){
        $rootScope.closeSession();
    }

    $scope.input = {};
    $scope.listaRoles = [];

    $scope.info = (id)=>{
        $http({
            method : "GET",
            url : $rootScope.apiCnn+'/api/usuario/detalle/'+id,
            headers:{
                'Authorization': 'Bearer '+b['token_web'],
                'Content-Type': 'application/json'
            },data: $scope.input
        }).then(function mySuccess(response) {
            var res = response.data

            if(res.code ==405){
                $rootScope.closeSession();
            }
            $scope.input = res.data;

            console.log($scope.input)

        }, function myError(response) {
            toastr.error('Upss, ocurrió un problema, intenta volver a iniciar la sesión o contacta a soporte')
        });
    }

    $scope.roles = ()=>{
        $http({
            method : "GET",
            url : $rootScope.apiCnn+'/api/roles/lista',
            headers:{
                'Authorization': 'Bearer '+b['token_web'],
                'Content-Type': 'application/json'
            },data: $scope.input
        }).then(function mySuccess(response) {
            var res = response.data
            console.log(res);

            if(res.code ==405){
                $rootScope.closeSession();
            }

            $scope.listaRoles = res.data;
        }, function myError(response) {
            toastr.error('Upss, ocurrió un problema, intenta volver a iniciar la sesión o contacta a soporte')
        });
    }

    $scope.save = ()=>{
        if($scope.input.nombre == null || $scope.input.nombre == ''){
            toastr.error('Debes ingresar el campo nombre');
            return
        }

        if($scope.input.apellido == null || $scope.input.apellido == ''){
            toastr.error('Debes ingresar el campo apellido');
            return
        }

        if($scope.input.email == null || $scope.input.email == ''){
            toastr.error('Debes ingresar el campo email');
            return
        }

        if($scope.input.rol_id == null || $scope.input.rol_id == ''){
            toastr.error('Debes ingresar el rol del usuario');
            return
        }

        $rootScope.showLoader();

        $http({
            method : "PUT",
            url : $rootScope.apiCnn+'/api/usuario/actualizar',
            headers:{
                'Authorization': 'Bearer '+b['token_web'],
                'Content-Type': 'application/json'
            },data: $scope.input
        }).then(function mySuccess(response) {
            var res = response.data
            if(res.code ==405){
                $rootScope.hideLoader();
                $rootScope.closeSession();
            }

            if(res.code===401){
                $rootScope.hideLoader();
                toastr.error(res.message);
                return
            }

            if(res.code===200){
                $rootScope.hideLoader();
                toastr.success(res.message);
            }

        }, function myError(response) {
            $rootScope.hideLoader();
            toastr.error('Upss, ocurrió un problema, intenta volver a iniciar la sesión o contacta a soporte')
        });


    }


    $scope.roles();

});
