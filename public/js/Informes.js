app.controller('InformesGeneralesCtrl',(InformesApi, $rootScope, $scope) => {
    b = JSON.parse(decodeURIComponent(localStorage.getItem('riskApp')));
    if(b == null){
        $rootScope.closeSession();
    }
    
    $scope.filter = {};
    $scope.resultado = [];
    $scope.resultVisible = 'no';
    $scope.totales = {};
    $scope.filtrar = ()=>{
        if($scope.filter.empresa_id == null || $scope.filter.empresa_id ===''){
            toastr.error('Debes seleccionar una empresa'); return;
        }

        if($scope.filter.ano == null || $scope.filter.ano ===''){
            toastr.error('Debes seleccionar año'); return;
        }

        $rootScope.showLoader();
        InformesApi.informeGeneral($scope.filter).then((resp)=>{
            var res = resp.data;
            $scope.totales = res.totales;

            $scope.resultado =  res.data;
            $rootScope.hideLoader();
            $scope.resultVisible = 'si';
        }, (error)=>{
            $rootScope.hideLoader();
            toastr.error('Ocurrió un problema, contacta a soporte'); return;
        })

    }
});

app.controller('InformesCentroCostosCtrl',(InformesApi, $rootScope, $scope) => {
    b = JSON.parse(decodeURIComponent(localStorage.getItem('riskApp')));
    if(b == null){
        $rootScope.closeSession();
    }
    
    $scope.filter = {};
    $scope.filter.empresa_id = '';
    $scope.filter.centro_costos_id = '';
    $scope.resultado = [];
    $scope.centros = [];
    $scope.resultVisible = 'no';
    $scope.totales = {};

    $scope.filtrar = ()=>{
        if($scope.filter.empresa_id == null || $scope.filter.empresa_id ===''){
            toastr.error('Debes seleccionar una empresa'); return;
        }

        if($scope.filter.ano == null || $scope.filter.ano ===''){
            toastr.error('Debes seleccionar año'); return;
        }

        if($scope.filter.centro_costos_id == null || $scope.filter.centro_costos_id ===''){
            toastr.error('Debes seleccionar centro de costos'); return;
        }


        $rootScope.showLoader();
        InformesApi.informeCentroCostos($scope.filter).then((resp)=>{
            var res = resp.data;
            $scope.resultado =  res.data;
            $rootScope.hideLoader();
            $scope.resultVisible = 'si';

            $scope.totales = res.totales;
        }, (error)=>{
            $rootScope.hideLoader();
            toastr.error('Ocurrió un problema, contacta a soporte'); return;
        })

    }

    $scope.catalogoCC = ()=>{

        InformesApi.CatalogoCentroCostos($scope.filter.empresa_id).then((resp)=>{
            var res = resp.data;
            $scope.centros = res.data;            
        }, (error)=>{
            toastr.error('Ocurrió un problema, contacta a soporte'); return;
        });      
    }
});

app.controller('InformesClientesCtrl',(InformesApi, $rootScope, $scope) => {
    b = JSON.parse(decodeURIComponent(localStorage.getItem('riskApp')));
    if(b == null){
        $rootScope.closeSession();
    }
    
    $scope.user_id = b.id;
    $scope.filter = {};
    $scope.filter.empresa_id = '';
    $scope.resultado = [];
    $scope.centros = [];
    $scope.resultVisible = 'no';
    $scope.totales = {};

    $scope.filtrar = ()=>{
        if($scope.filter.empresa_id == null || $scope.filter.empresa_id ===''){
            toastr.error('Debes seleccionar una empresa'); return;
        }

        if($scope.filter.cliente_proveedor_id == null || $scope.filter.cliente_proveedor_id ===''){
            toastr.error('Debes seleccionar cliente o proveedor'); return;
        }

        if($scope.filter.ano == null || $scope.filter.ano ===''){
            toastr.error('Debes seleccionar año'); return;
        }

        $rootScope.showLoader();
        InformesApi.informeCliente($scope.filter).then((resp)=>{
            var res = resp.data;
            $scope.resultado =  res.data;
            $rootScope.hideLoader();
            $scope.resultVisible = 'si';
            $scope.totales = res.totales;
        }, (error)=>{
            $rootScope.hideLoader();
            toastr.error('Ocurrió un problema, contacta a soporte'); return;
        })

    }

    $scope.movimientos = [];
    $scope.consultar_movimientos=()=>{
        InformesApi.clientesMovimientos($scope.filter).then((resp)=>{
            console.log(resp.data)
            var res = resp.data;            
            $scope.movimientos = res;
            
        }, (error)=>{
            $rootScope.hideLoader();
            toastr.error('Ocurrió un problema, contacta a soporte'); return;
        });
    }

});

app.controller('InformesDiaCtrl',(InformesApi, $rootScope, $scope) => {
    b = JSON.parse(decodeURIComponent(localStorage.getItem('riskApp')));
    if(b == null){
        $rootScope.closeSession();
    }
    
    $scope.filter = {};
    $scope.filter.empresa_id = '';
    $scope.filter.centro_costos_id = '';
    $scope.resultado = [];
    $scope.totales = [];
    $scope.centros = [];
    $scope.resultVisible = 'no';

    $scope.filtrar = ()=>{
        if($scope.filter.empresa_id == null || $scope.filter.empresa_id ===''){
            toastr.error('Debes seleccionar una empresa'); return;
        }

        if($scope.filter.ano == null || $scope.filter.ano ===''){
            toastr.error('Debes seleccionar año'); return;
        }

        if($scope.filter.mes == null || $scope.filter.mes ===''){
            toastr.error('Debes seleccionar mes'); return;
        }

        $rootScope.showLoader();
        InformesApi.informeAlDia($scope.filter).then((resp)=>{
            var res = resp.data;
            $scope.resultado =  res.data;
            $scope.totales = res.final;
            $rootScope.hideLoader();
            $scope.resultVisible = 'si';

            console.log($scope.resultado)
        }, (error)=>{
            $rootScope.hideLoader();
            toastr.error('Ocurrió un problema, contacta a soporte'); return;
        })

    }

    
});


app.controller('InformesFormaPagoCtrl',(InformesApi, $rootScope, $scope) => {
    b = JSON.parse(decodeURIComponent(localStorage.getItem('riskApp')));
    if(b == null){
        $rootScope.closeSession();
    }
    
    $scope.filter = {};
    $scope.filter.empresa_id = '';
    $scope.filter.centro_costos_id = '';
    $scope.resultado = [];
    $scope.totales = [];
    $scope.centros = [];
    $scope.resultVisible = 'no';

    $scope.filtrar = ()=>{
        if($scope.filter.empresa_id == null || $scope.filter.empresa_id ===''){
            toastr.error('Debes seleccionar una empresa'); return;
        }

        if($scope.filter.ano == null || $scope.filter.ano ===''){
            toastr.error('Debes seleccionar año'); return;
        }

        $rootScope.showLoader();
        InformesApi.informeFormaPago($scope.filter).then((resp)=>{
            var res = resp.data;
            $scope.resultado =  res.data;
            console.log($scope.resultado)
            $scope.totales = res.final;
            $rootScope.hideLoader();
            $scope.resultVisible = 'si';

        }, (error)=>{
            $rootScope.hideLoader();
            toastr.error('Ocurrió un problema, contacta a soporte'); return;
        })

    }

    
});


app.controller('InformesPagarRecibirCtrl',(InformesApi, $rootScope, $scope) => {
    b = JSON.parse(decodeURIComponent(localStorage.getItem('riskApp')));
    if(b == null){
        $rootScope.closeSession();
    }
    
    $scope.filter = {};
    $scope.filter.empresa_id = '';
    $scope.filter.ano = '';
    $scope.resultado = [];
    $scope.totales = [];
    $scope.centros = [];
    $scope.resultVisible = 'no';

    $scope.filtrar = ()=>{
        
        if($scope.filter.empresa_id == null || $scope.filter.empresa_id ===''){
            toastr.error('Debes seleccionar una empresa'); return;
        }

        if($scope.filter.ano == null || $scope.filter.ano ===''){
            toastr.error('Debes seleccionar año'); return;
        }

        // if($scope.filter.mes == null || $scope.filter.mes ===''){
        //     toastr.error('Debes seleccionar año'); return;
        // }

        $rootScope.showLoader();
        InformesApi.informePagarRecibir($scope.filter).then((resp)=>{
            var res = resp.data;
            $scope.resultado =  res.data;
            console.log($scope.resultado)
            $scope.totales = res.final;
            $rootScope.hideLoader();
            $scope.resultVisible = 'si';

        }, (error)=>{
            $rootScope.hideLoader();
            toastr.error('Ocurrió un problema, contacta a soporte'); return;
        })

    }

    
});


app.controller('PlaneacionFinancieraCtrl', function(){
    b = JSON.parse(decodeURIComponent(localStorage.getItem('riskApp')));
    if(b == null){
        $rootScope.closeSession();
    }
    
    $scope.filter = {};
    $scope.filter.empresa_id = '';
    $scope.filter.ano = '';
    $scope.resultado = [];
    $scope.totales = [];
    $scope.centros = [];
    $scope.resultVisible = 'no';

});