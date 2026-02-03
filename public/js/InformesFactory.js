app.factory('InformesApi',($http, $rootScope)=>{
    var b = JSON.parse(decodeURIComponent(localStorage.getItem('riskApp')));
    
    return {
        informeGeneral: function(data){
            
            return $http({
				method 	: 'POST',
				url 	: $rootScope.apiCnn+'/api/informe/general',
				data	: data,
				responseType : 'json',
				headers : {
					'Authorization': 'Bearer '+b['token_web'],
                    'Content-Type': 'application/json'
				}
			});
        },
        informeCentroCostos:function(data){            
            return $http({
				method 	: 'POST',
				url 	: $rootScope.apiCnn+'/api/informe/centro-costos',
				data	: data,
				responseType : 'json',
				headers : {
					'Authorization': 'Bearer '+b['token_web'],
                    'Content-Type': 'application/json'
				}
			});
        },
        informeCliente:function(data){            
            return $http({
				method 	: 'POST',
				url 	: $rootScope.apiCnn+'/api/informe/clientes-proveedores',
				data	: data,
				responseType : 'json',
				headers : {
					'Authorization': 'Bearer '+b['token_web'],
                    'Content-Type': 'application/json'
				}
			});
		},
		clientesMovimientos:function(data){            
            return $http({
				method 	: 'POST',
				url 	: $rootScope.apiCnn+'/api/informe/clientes-movimientos',
				data	: data,
				responseType : 'json',
				headers : {
					'Authorization': 'Bearer '+b['token_web'],
                    'Content-Type': 'application/json'
				}
			});
        },
        informeAlDia:function(data){            
            return $http({
				method 	: 'POST',
				url 	: $rootScope.apiCnn+'/api/informe/dia',
				data	: data,
				responseType : 'json',
				headers : {
					'Authorization': 'Bearer '+b['token_web'],
                    'Content-Type': 'application/json'
				}
			});
        },
        informeFormaPago:function(data){            
            return $http({
				method 	: 'POST',
				url 	: $rootScope.apiCnn+'/api/informe/formas-pago',
				data	: data,
				responseType : 'json',
				headers : {
					'Authorization': 'Bearer '+b['token_web'],
                    'Content-Type': 'application/json'
				}
			});
        },
        informePagarRecibir:function(data){             
            return $http({
				method 	: 'POST',
				url 	: $rootScope.apiCnn+'/api/informe/pagos-recibir-pagar',
				data	: data,
				responseType : 'json',
				headers : {
					'Authorization': 'Bearer '+b['token_web'],
                    'Content-Type': 'application/json'
				}
			});
        },
        CatalogoCentroCostos: (empresaId)=>{
            return $http({
				method 	: 'GET',
				url 	: $rootScope.apiCnn+'/api/control-financiero/cc/filtro/'+empresaId,
				responseType : 'json',
				headers : {
					'Authorization': 'Bearer '+b['token_web'],
                    'Content-Type': 'application/json'
				}
			});
        }
    }
});