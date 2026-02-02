@extends('template_auth')

@section('content')
    <div class="login-box">
    <div class="login-logo">
      
      <img src="{{ asset('image/logo_vr_risk.png') }}" style="max-width: 300px;"/>
    </div>
    <!-- /.login-logo -->
    <div class="card" ng-controller="loginCtrl">
      <div class="card-body login-card-body">
        <p class="login-box-msg" ng-show="section === 'login' ">Ingrese sus credenciales de acceso</p>
        <p class="login-box-msg" ng-show="section === 'restore' ">Ingrese tu email con el que accesas al sistema</p>
  
        <form action="../../index3.html" method="post" ng-show="section === 'login' ">
          <div class="input-group mb-3">
            <input type="email" class="form-control" placeholder="Email" ng-model="input.email"> 
            <div class="input-group-append">
              <div class="input-group-text">
                <span class="fas fa-user"></span>
              </div>
            </div>
          </div>
          <div class="input-group mb-3">
            <input type="password" class="form-control" placeholder="Contraseña" ng-model="input.password">
            <div class="input-group-append">
              <div class="input-group-text">
                <span class="fas fa-lock"></span>
              </div>
            </div>
          </div>

          <div class="row">
            
            <!-- /.col -->
            <div class="col-12">
              <a type="submit" class="btn btn-primary btn-block" ng-click="validaCredenciales()">Ingresar</a>
            </div>
            <!-- /.col -->
          </div>
        </form>

        <p class="mb-1"  ng-show="section === 'login' ">
          <a ng-click="section='restore' " style="cursor: pointer">Olvide mi contraseña</a>
        </p>


        <form action="../../index3.html" method="post"  ng-show="section === 'restore' ">
          <div class="input-group mb-3">
            <input type="email" class="form-control" placeholder="Email" ng-model="inputRestore.email" > 
            <div class="input-group-append">
              <div class="input-group-text">
                <span class="fas fa-user"></span>
              </div>
            </div>
          </div>
          

          <div class="row">            
            <!-- /.col -->
            <div class="col-12">
              <a type="submit" class="btn btn-primary btn-block" ng-click="sendMail()">Recuperar</a>
            </div>
            <!-- /.col -->
          </div>
        </form>

        <p class="mb-1"  ng-show="section === 'restore' ">
          <a ng-click="section='login' " style="cursor: pointer">Ya tengo mi cuenta</a>
        </p>
  
        
        <!-- /.social-auth-links -->
  
        
      </div>
      <!-- /.login-card-body -->
    </div>
  </div>
  <!-- /.login-box -->
@endsection
