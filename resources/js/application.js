var app = angular.module('appRisk',[]);
app.run(function ($rootScope) {
    var host = window.location.host;     
    console.log(host)   
    if(host === 'nomware.musclenetworkmx.com'){
        //$rootScope.apiCnn ='https://nomware035.com.mx';
        $rootScope.apiCnn ='http://nomware.musclenetworkmx.com';
    }else if(host === 'http://127.0.0.1:8000'){ 
        //$rootScope.apiCnn ='https://nomware035.com.mx';
        $rootScope.apiCnn ='http://nomware.musclenetworkmx.com';
    }else{
        $rootScope.apiCnn ='http://localhost:8888/nomware-front';        
    }

    $rootScope.closeSession = function(){
        localStorage.clear();
        window.location.href = $rootScope.apiCnn;
    }
});

app.controller('testCtrl', function($scope, $rootScope, $http){
    $scope.lista = [ 'item1','item2','item3' ];

    $scope.ejemplo = function(){
        console.log('si le dio click')
    }
})