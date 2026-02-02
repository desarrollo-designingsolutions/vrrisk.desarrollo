<?php

use App\Http\Controllers\autenticar;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\FacturasController;
use App\Http\Controllers\InformacionController;
use App\Http\Controllers\OrdenesController;
use App\Http\Controllers\PresupuestosController;
use App\Http\Controllers\ProveedoresController;
use App\Http\Controllers\RolesController;
use App\Http\Controllers\UsuariosController;
use App\Http\Controllers\EmpresaController;
use App\Http\Controllers\ControlFinancieroController;
use App\Http\Controllers\GraficasController;
use App\Http\Controllers\InformesController;
/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('/', [autenticar::class, 'index' ]);
Route::get('/dashboard', [DashboardController::class, 'index' ]);

Route::post('/dashboard-pdf', [DashboardController::class,'generatepdf']);
Route::get('/dashboard-pfd-grafica', [DashboardController::class,'generateGraficapdf']);



Route::get('/usuarios', [UsuariosController::class, 'index' ]);
Route::get('/usuarios/nuevo-usuario', [UsuariosController::class, 'add' ]);
Route::get('/usuarios/detalle/{id}', [UsuariosController::class, 'info' ]);
Route::get('/usuarios/eliminar/{id}', [UsuariosController::class, 'delete' ]);

Route::get('/roles', [RolesController::class, 'index' ]);

Route::get('/crear-empresa', [EmpresaController::class, 'add' ]);
Route::get('/empresas', [EmpresaController::class, 'index' ]);
Route::get('/empresa/detalle/{id}', [EmpresaController::class, 'info' ]);

Route::get('/nueva-orden', [OrdenesController::class, 'add' ]);
Route::get('/ordenes', [OrdenesController::class, 'index' ]);
Route::get('/orden/detalle-editar/{id}', [OrdenesController::class, 'edicion' ]);
Route::get('/orden/detalle/{id}', [OrdenesController::class, 'info' ]);

Route::get('/orden/edicion/{id}', [OrdenesController::class, 'info' ]);
Route::get('/orden/pdf/{id}', [OrdenesController::class, 'infoHtml' ]);
Route::get('/orden/generaPdf/{id}', [OrdenesController::class, 'infoPDF' ]);

Route::get('/orden/detallePdf/{id}', [OrdenesController::class, 'infoHtml' ]);


Route::get('/nueva-factura', [FacturasController::class, 'add' ]);
Route::get('/facturas', [FacturasController::class, 'index' ]);
Route::get('/factura/detalle/{id}', [FacturasController::class, 'detalle' ]);

Route::get('/nuevo-presupuesto', [PresupuestosController::class, 'add' ]);
Route::get('/presupuestos', [PresupuestosController::class, 'index' ]);
Route::get('/presupuesto/detalle/{id}', [PresupuestosController::class, 'info' ]);
Route::get('/presupuestos/export', [PresupuestosController::class, 'export' ]);
Route::get('/presupuestos/exportAno/{ano}', [PresupuestosController::class, 'exportAno' ]);
Route::get('/presupuestos/exportMes/{mes}', [PresupuestosController::class, 'exportMes' ]);
Route::get('/presupuestos/exportMesAno/{mes}/{ano}', [PresupuestosController::class, 'exportMesAno' ]);


Route::get('/nuevo-proveedor', [ProveedoresController::class, 'add' ]);
Route::get('/proveedores', [ProveedoresController::class, 'index' ]);
Route::get('/proveedor/detalle/{id}', [ProveedoresController::class, 'info' ]);

Route::get('/nuevo-informe', [DashboardController::class, 'index' ]);


Route::get('/lista-cuentas', [ControlFinancieroController::class,'cuentas']);
Route::get('/clientes-proveedores', [ControlFinancieroController::class,'CuentasClientes']);
Route::get('/registro-mensual', [ControlFinancieroController::class,'CuentasRegistros']);
Route::get('/lista-registros', [ControlFinancieroController::class,'generatepdf']);
Route::get('/config-metas', [ControlFinancieroController::class,'planteamientos']);
Route::get('/centro-costos', [ControlFinancieroController::class,'CentroCostos']);
Route::get('/form-registro/{estado}', [ControlFinancieroController::class,'CuentasFormRegistro']);
Route::get('/form-registro/{estado}/{id}', [ControlFinancieroController::class,'CuentasFormRegistro']);

Route::get('/informes/generales', [InformesController::class,'Generales']);
Route::get('/informes/centroCostos', [InformesController::class,'CentroCosto']);
Route::get('/informes/clientes-proveedores', [InformesController::class,'Clientes']);

Route::get('/informes/resultado-dia', [InformesController::class,'ResultadoDia']);
Route::get('/informes/pagar-recibir', [InformesController::class,'CuentasPagar']);
Route::get('/informes/formas-pago', [InformesController::class,'FormasPago']);

Route::get('/informes/planeacion-financiera', [InformesController::class,'PlaneacionFinanciera']);


Route::get('/graficas/mensual', [GraficasController::class,'Mensual']);
Route::get('/graficas/anual', [GraficasController::class,'Anual']);




