<!-- Main Sidebar Container -->
<aside class="main-sidebar sidebar-dark-primary elevation-4" ng-controller="gralCtrl">
    <!-- Brand Logo -->
    <a href="index3.html" class="brand-link">
        {{-- <img src="dist/img/AdminLTELogo.png" alt="AdminLTE Logo" class="brand-image img-circle elevation-3" style="opacity: .8"> --}}
        <img src="{{ asset('image/logo_vr_risk.png') }}" style="max-width: 150px;"/>
        <span class="brand-text font-weight-light"> </span>
    </a>

    <!-- Sidebar -->
    <div class="sidebar">
        <!-- Sidebar user panel (optional) -->
        {{-- <div class="user-panel mt-3 pb-3 mb-3 d-flex">
        <div class="image">
            <img src="dist/img/user2-160x160.jpg" class="img-circle elevation-2" alt="User Image">
        </div>
        <div class="info">
            <a href="#" class="d-block">Alexander Pierce</a>
        </div>
        </div> --}}

        <!-- SidebarSearch Form -->
        {{-- <div class="form-inline">
            <div class="input-group" data-widget="sidebar-search">
                <input class="form-control form-control-sidebar" type="search" placeholder="Search" aria-label="Search">
                <div class="input-group-append">
                <button class="btn btn-sidebar">
                    <i class="fas fa-search fa-fw"></i>
                </button>
                </div>
            </div>
        </div> --}}

        <!-- Sidebar Menu -->
        <nav class="mt-2">
        <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">
            <!-- Add icons to the links using the .nav-icon class
                with font-awesome or any other icon font library -->

            <li class="nav-item" ng-show="rol === 1 ||  rol === 2 ">
                
                @if($submenu == 'usuario')                    
                    <a href="{{ url('dashboard') }}" class="nav-link active">
                @else
                    <a href="{{ url('dashboard') }}" class="nav-link">
                @endif   
                    <i class="nav-icon fas fa-tachometer-alt"></i>
                    <p>
                    Dashboard 
                    </p>
                </a>
            </li>

            
            <li class="nav-item  <?php if($menu == 'usuario'){ echo "menu-open"; }  ?>  "  ng-show="rol === 1 ||  rol === 2 " >
                <a href="#" class="nav-link">
                    <i class="nav-icon fas fa-cog"></i>
                    <p>
                    Administrador
                    <i class="fas fa-angle-left right"></i>
                    </p>
                </a>
                <ul class="nav nav-treeview ">
                    <li class="nav-item ">
                        @if($submenu == 'usuario')
                            <a href="{{ url('usuarios') }}" class="nav-link active">
                        @else
                            <a href="{{ url('usuarios') }}" class="nav-link ">
                        @endif    
                    
                        
                        <p>Usuarios</p>
                    </a>
                    </li>
                    <li class="nav-item">                    
                        @if($submenu == 'roles')
                            <a href="{{ url('roles') }}" class="nav-link active">
                        @else
                            <a href="{{ url('roles') }}" class="nav-link ">
                        @endif    
                        
                        <p>Roles permisos</p>
                    </a>
                    </li>
                    
                </ul>
            </li>

            <li class="nav-item menu-open  <?php if($menu == 'empresa'){ echo "menu-open"; }  ?> " ng-show="rol === 1 ||  rol === 2 ">            
                <a href="#" class="nav-link">
                    <i class="nav-icon fas fa-user"></i>
                    <p>
                    Empresas
                    <i class="fas fa-angle-left right"></i>
                    </p>
                </a>
                <ul class="nav nav-treeview">
                    <li class="nav-item">                    
                        @if($submenu == 'nuevo-empresa')
                            <a href="{{ url('crear-empresa') }}" class="nav-link active">
                        @else
                            <a href="{{ url('crear-empresa') }}" class="nav-link">
                        @endif    
                         
                        <p>Creación</p>
                    </a>
                    </li>
                    <li class="nav-item">
                    
                        @if($submenu == 'lista-empresa')
                            <a href="{{ url('empresas') }}" class="nav-link active">
                        @else
                            <a href="{{ url('empresas') }}" class="nav-link">
                        @endif    
                         
                        <p>Lista de empresas</p>
                    </a>
             
                </ul>
            </li>

            
            <li class="nav-item <?php if($menu == 'ordenes'){ echo "menu-open"; }  ?> " ng-show="rol === 1 ||  rol === 2 ">  
                <a href="#" class="nav-link">
                    <i class="nav-icon fas fa-file"></i>
                    <p>
                    Ordenes de servicios
                    <i class="fas fa-angle-left right"></i>
                    </p>
                </a>
                <ul class="nav nav-treeview">
                    <li class="nav-item">
                    
                    @if($submenu == 'nuevo-orden')
                        <a href="{{ url('nueva-orden') }}" class="nav-link active">
                    @else
                        <a href="{{ url('nueva-orden') }}" class="nav-link">
                    @endif    
                         
                        <p>Creación</p>
                    </a>
                    </li>
                    <li class="nav-item">
                    
                    @if($submenu == 'lista-orden')
                        <a href="{{ url('ordenes') }}" class="nav-link active">
                    @else
                        <a href="{{ url('ordenes') }}" class="nav-link">
                    @endif    
                         
                        <p>Lista de ordenes</p>
                    </a>
                    </li>                    
                </ul>
            </li>

            
            <li class="nav-item <?php if($menu == 'facturas'){ echo "menu-open"; }  ?>" ng-show="rol === 1 ||  rol === 2 ">
                <a href="#" class="nav-link">
                    <i class="nav-icon fas fa-shopping-cart"></i>
                    <p>
                    Facturas
                    <i class="fas fa-angle-left right"></i>
                    </p>
                </a>
                <ul class="nav nav-treeview">
                    <li class="nav-item">
                    
                    @if($submenu == 'nuevo-factura')
                        <a href="{{ url('nueva-factura') }}" class="nav-link active">
                    @else
                        <a href="{{ url('nueva-factura') }}" class="nav-link">
                    @endif    
                         
                        <p>Creación</p>
                    </a>
                    </li>
                    <li class="nav-item">
                    
                    @if($submenu == 'lista-facturas')
                        <a href="{{ url('facturas') }}" class="nav-link active">
                    @else
                        <a href="{{ url('facturas') }}" class="nav-link">
                    @endif    
                         
                        <p>Lista de facturas</p>
                    </a>
                    </li>                    
                </ul>
            </li>

            
            <li class="nav-item <?php if($menu == 'facturas'){ echo "menu-open"; }  ?>" ng-show="rol === 1 ||  rol === 2 ">            
                <a href="#" class="nav-link">
                    <i class="nav-icon fas fa-calculator"></i>
                    <p>
                    Presupuestos
                    <i class="fas fa-angle-left right"></i>
                    </p>
                </a>
                <ul class="nav nav-treeview">
                    <li class="nav-item">
                    
                    @if($submenu == 'nuevo-presupuesto')
                        <a href="{{ url('nuevo-presupuesto') }}" class="nav-link active">
                    @else
                        <a href="{{ url('nuevo-presupuesto') }}" class="nav-link">
                    @endif    
                         
                        <p>Creación</p>
                    </a>
                    </li>
                    <li class="nav-item">
                    
                    @if($submenu == 'lista-presupuesto')
                        <a href="{{ url('presupuestos') }}" class="nav-link active">
                    @else
                        <a href="{{ url('presupuestos') }}" class="nav-link">
                    @endif    
                        <p>Lista de presupuestos</p>
                    </a>

                    </li>                    
                </ul>
            </li>
            
            <li class="nav-item <?php if($menu == 'proveedor'){ echo "menu-open"; }  ?>" ng-show="rol === 1 ||  rol === 2 ">            
                <a href="#" class="nav-link">
                    <i class="nav-icon fas fa-globe"></i>
                    <p>
                    Proveedores
                    <i class="fas fa-angle-left right"></i>
                    </p>
                </a>
                <ul class="nav nav-treeview">
                    <li class="nav-item">
                    
                    @if($submenu == 'nuevo-proveedor')
                        <a href="{{ url('nuevo-proveedor') }}" class="nav-link active">
                    @else
                        <a href="{{ url('nuevo-proveedor') }}" class="nav-link">
                    @endif    
                         
                        <p>Creación</p>
                    </a>
                    </li>
                    <li class="nav-item">
                    
                    @if($submenu == 'lista-proveedor')
                        <a href="{{ url('proveedores') }}" class="nav-link active">
                    @else
                        <a href="{{ url('proveedores') }}" class="nav-link">
                    @endif    
                         
                        <p>Lista de proveedores</p>
                    </a>
                    </li>                    
                </ul>
            </li>

            
            <li class="nav-item <?php if($menu == 'control'){ echo "menu-open"; }  ?>" >
                <a href="#" class="nav-link" >
                    <i class="nav-icon fas fa-files-o"></i>
                    <p>
                    Control financiero 
                    <i class="fas fa-angle-left right"></i>
                    </p>
                </a>
                <ul class="nav nav-treeview">
                    
                    <li class="nav-item" ng-show="rol === 1 ||  rol === 2 ">
                        <a href="{{ url('lista-cuentas') }}" class="<?php if($submenu == 'cuentas'){ echo "active"; }  ?> nav-link" >
                                
                            <p>Lista de cuentas</p>
                        </a>
                    </li>

                    <li class="nav-item" ng-show="rol === 1 ||  rol === 2 ">
                        <a href="{{ url('centro-costos') }}" class="<?php if($submenu == 'centroCostos'){ echo "active"; }  ?> nav-link" >                                
                            <p>Centro de costos</p>
                        </a>
                    </li>

                        {{-- <li class="nav-item">
                            <a href="{{ url('clientes-proveedores') }}" class="<?php if($submenu == 'clientes'){ echo "active"; }  ?> nav-link">
                                    
                                <p>Clientes / Proveedores</p>
                            </a>
                        </li> --}}
                    <li class="nav-item" ng-show="rol === 1 ||  rol === 2 ||  rol === 4 ||  rol === 5  ">
                        <a href="{{ url('registro-mensual') }}" class="nav-link <?php if($submenu == 'registroMensual'){ echo "active"; }  ?> ">                                
                            <p>Registro mensual</p>
                        </a>
                    </li>                                        
                </ul>
            </li>

            <li class="<?php if($menu == 'informes'){ echo "menu-open"; }  ?> nav-item " ng-show="rol === 1 ||  rol === 2 ">
           
                <a href="#" class="nav-link">
                    <i class="nav-icon fas fa-book"></i>
                    <p>
                        Informes 
                        <i class="fas fa-angle-left right"></i>
                    </p>
                </a>

                <ul class="nav nav-treeview">                    
                    <li class="nav-item">
                        <a href="{{ url('/informes/generales') }}" class="<?php if($submenu == 'general'){ echo "active"; }  ?> nav-link">                                
                            <p> Generales</p>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a href="{{ url('informes/centroCostos') }}" class="<?php if($submenu == 'centroCostos'){ echo "active"; }  ?> nav-link">                                
                            <p>Centro de costos</p>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a href="{{ url('informes/clientes-proveedores') }}" class="<?php if($submenu == 'clientes'){ echo "active"; }  ?> nav-link">
                                
                            <p>Clientes / Proveedores</p>
                        </a>
                    </li>                                                         
                    
                </ul>
            </li>
            
            <li  class="<?php if($menu == 'informe_especifico'){ echo "menu-open"; }  ?> nav-item " ng-show="rol === 1 ||  rol === 2 " >
                <a href="#" class="nav-link">
                    <i class="nav-icon fas fa-rss"></i>
                    <p>
                    Informe Especifico 
                    <i class="fas fa-angle-left right"></i>
                    </p>
                </a>

                <ul class="nav nav-treeview">                    
                    <li class="nav-item">
                        <a href="{{ url('informes/resultado-dia') }}" class="<?php if($submenu == 'resultado_dia'){ echo "active"; }  ?> nav-link">                                
                            <p>Resultado del día</p>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a href="{{ url('informes/pagar-recibir') }}" class="<?php if($submenu == 'cuenta_pagar_recibir'){ echo "active"; }  ?> nav-link">                                
                            <p>Cuentas a pagar/recibir </p>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a href="{{ url('informes/formas-pago') }}" class="<?php if($submenu == 'forma_pago'){ echo "active"; }  ?> nav-link">                                
                            <p>Formas de pago</p>
                        </a>
                    </li>   
                    
                    <li class="nav-item">
                        <a href="{{ url('informes/planeacion-financiera') }}" class="<?php if($submenu == 'planeacion'){ echo "active"; }  ?> nav-link">
                                
                            <p>Planeación financiera</p>
                        </a>
                    </li>   
                </ul>
            </li>

            <li  class="<?php if($menu == 'graficas'){ echo "menu-open"; }  ?> nav-item " ng-show="rol === 1 ||  rol === 2 " >
                <a href="#" class="nav-link">
                    <i class="nav-icon fa fa-bar-chart"></i>
                    <p>
                    Gráficas 
                    <i class="fas fa-angle-left right"></i>
                    </p>
                </a>

                <ul class="nav nav-treeview">                    
                    <li class="nav-item">
                        <a href="{{ url('graficas/mensual') }}" class="<?php if($submenu == 'mensual'){ echo "active"; }  ?> nav-link">                                
                            <p>Análisis Mensual</p>
                        </a>
                    </li>

                    {{-- <li class="nav-item">
                        <a href="{{ url('graficas/anual') }}" class="<?php if($submenu == 'anual'){ echo "active"; }  ?> nav-link">                                
                            <p>Análisis Anual</p>
                        </a>
                    </li> --}}
                </ul>
            </li>

            <li class="nav-item">                
                <a  class="nav-link" ng-click="sigOut()">
                  <i class="nav-icon fa fa-sign-out"></i>
                  <p>
                    Cerrar Sesión
                  </p>
                </a>
              </li>

        </ul>
        </nav>
        <!-- /.sidebar-menu -->
    </div>
    <!-- /.sidebar -->
</aside>