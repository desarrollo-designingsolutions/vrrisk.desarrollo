var app = angular.module('appRisk',[]);
app.config(function($interpolateProvider){ $interpolateProvider.startSymbol('{[{').endSymbol('}]}'); });

app.run(function ($rootScope) {
    var host = window.location.host;    
    $rootScope.apiCnn = '';
    
    if(host === '127.0.0.1:8000'){
        $rootScope.apiCnn = 'http://127.0.0.1:8000';
    }

    $rootScope.closeSession = function(){
        localStorage.clear();
        window.location.href = $rootScope.apiCnn+'/';
    }

    $rootScope.showLoader = function(){
        $(".preloader").height(1000);
        $("#logoLoader").show();
        $("#logo_risk").show();
    }

    $rootScope.hideLoader = function(){
        $(".preloader").height(0);
        $("#logoLoader").hide();
        $("#logo_risk").hide();
    }
    
});

app.controller('gralCtrl', function($scope, $http, $rootScope){
    $scope.sigOut=()=>{
        $rootScope.closeSession();
    }

    b = JSON.parse(decodeURIComponent(localStorage.getItem('riskApp')));
    $scope.rol = parseInt(b['rol']);
    
});

app.directive("fileInput", function($parse){  
    return{  
         link: function($scope, element, attrs){  
              element.on("change", function(event){ 
                   var files = event.target.files;                     
                   $scope.fileId = this.id;
                   $parse(attrs.fileInput).assign($scope, element[0].files);  
                   $scope.$apply(function(){
                       $scope.uploadFile(this.id);
                   });  
              });  
         }  
    }  
}); 