<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;

use App\Http\Controllers\api\SessionController;
use App\Http\Controllers\api\UsuariosController;
use App\Http\Controllers\api\EmpresaController;
use App\Http\Controllers\api\OrdenesController;
use App\Http\Controllers\api\ProveedoresController;
use App\Http\Controllers\api\PresupuestoController;
use App\Http\Controllers\api\RolesController;
use App\Http\Controllers\api\FacturasController;
use App\Http\Controllers\api\ResultadosController;
use App\Http\Controllers\api\ControlFinancieroController;
use App\Http\Controllers\api\GraficasApiController;
use App\Http\Controllers\api\InformesApiController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});


Route::post('/login', [SessionController::class, 'autenticar']);

// dashboard
Route::post('/dashboard', [ResultadosController::class, 'resultados']);

// Usuarios
Route::get('/usuario/lista', [UsuariosController::class, 'call']);
Route::post('/usuario/create', [UsuariosController::class, 'create']);
Route::get('/usuario/detalle/{usuarioId}', [UsuariosController::class, 'detalle']);
Route::put('/usuario/actualizar', [UsuariosController::class, 'edit']);
Route::post('/usuarios/cambioPassword', [UsuariosController::class, 'changePassword']);
Route::post('/usuario/eliminar/{id}', [UsuariosController::class, 'delete']);

Route::post('/usuarios/refresh-password', [UsuariosController::class, 'refreshPassword']);

Route::post('/usuario/restore-password', [UsuariosController::class, 'envioCorreo']);


//Empresa
Route::get('/empresa/lista', [EmpresaController::class, 'call']);
Route::post('/empresa/create', [EmpresaController::class, 'create']);
Route::put('/empresa/actualizar', [EmpresaController::class, 'edit']);
Route::get('/empresa/detalle/{id}', [EmpresaController::class, 'info']);
Route::get('/empresa/catalogos', [EmpresaController::class, 'catalogos']);
Route::get('/empresa/ciudades', [EmpresaController::class, 'ciudades']);
Route::delete('/empresa/eliminar/{id}', [EmpresaController::class, 'delete']);
//ordenes
Route::get('/ordenes/lista', [OrdenesController::class, 'call']);
Route::post('/ordenes/create', [OrdenesController::class, 'create']);
Route::put('/ordenes/actualizar', [OrdenesController::class, 'edit']);
Route::get('/ordenes/catalogos', [OrdenesController::class, 'catalogos']);
Route::get('/ordenes/detalle/{id}', [OrdenesController::class, 'info']);

Route::get('/ordenes/actividadEspecifica', [OrdenesController::class, 'ActividadesEspecificas']);
Route::get('/ordenes/actividadEspecifica/{id}', [OrdenesController::class, 'ActividadesEspecificas']);
Route::post('/ordenes/actividadEspecifica/add', [OrdenesController::class, 'AddActividadEspecifica']);
Route::put('/ordenes/actividadEspecifica/update', [OrdenesController::class, 'UpActividadEspecifica']);
Route::delete('/ordenes/actividadEspecifica/{id}', [OrdenesController::class, 'EliminarActividadEspecifica']);

Route::delete('/orden/eliminar/{id}', [OrdenesController::class, 'eliminar']);


//proveedores
Route::get('/proveedor/lista', [ProveedoresController::class, 'call']);
Route::post('/proveedor/create', [ProveedoresController::class, 'create']);
Route::put('/proveedor/actualizar', [ProveedoresController::class, 'edit']);
Route::get('/proveedor/catalogos', [ProveedoresController::class, 'catalogos']);
Route::get('/proveedor/detalle/{id}', [ProveedoresController::class, 'info']);

//presupuesto
Route::post('/presupuesto/lista', [PresupuestoController::class, 'call']);
Route::post('/presupuesto/create', [PresupuestoController::class, 'create']);
Route::put('/presupuesto/actualizar', [PresupuestoController::class, 'edit']);
Route::get('/presupuesto/detalle/{id}', [PresupuestoController::class, 'info']);
Route::delete('/presupuesto/eliminar/{id}', [PresupuestoController::class, 'delete']);
Route::post('/presupuesto/carga-masiva', [PresupuestoController::class, 'cargaMasiva']);
//Facturas
Route::post('/facturas/create', [FacturasController::class, 'create']);
Route::get('/facturas/catalogos', [FacturasController::class, 'catalogos']);
Route::get('/facturas/lista', [FacturasController::class, 'lista']);

Route::put('/factura/actualizar', [FacturasController::class, 'actualizar']);
Route::get('/factura/detalle/{id}', [FacturasController::class, 'info']);

Route::post('/factura/ordenes', [FacturasController::class, 'ordenesByfilters']);
Route::delete('/factura/eliminar/{id}', [FacturasController::class, 'eliminar']);


//control financiero
Route::get('/control-financiero/categoria', [ControlFinancieroController::class, 'categoria']);
Route::get('/control-financiero/subcategorias/{categoriaId}', [ControlFinancieroController::class, 'SubcategoriaCategoria']);
Route::get('/control-financiero/subcategorias', [ControlFinancieroController::class, 'subcategoria']);
Route::get('/control-financiero/subcategoria-items/{subcategoriaId}', [ControlFinancieroController::class, 'items']);
Route::get('/control-financiero/items', [ControlFinancieroController::class, 'AllItems']);
Route::get('/control-financiero/detalle-item/{id}', [ControlFinancieroController::class, 'DetalleItem']);

Route::post('/control-financiero/add-cuenta', [ControlFinancieroController::class, 'addItem']);
Route::post('/control-financiero/eliminar/{id}', [ControlFinancieroController::class, 'deleteItem']);
Route::put('/control-financiero/actualizar-cuenta', [ControlFinancieroController::class, 'updateItem']);

Route::get('/control-financiero/clientes', [ControlFinancieroController::class, 'Clientes']);
Route::get('/control-financiero/cliente/{id}', [ControlFinancieroController::class, 'ClienteDetalle']);
Route::post('/control-financiero/add-cliente', [ControlFinancieroController::class, 'ClienteNuevo']);
Route::put('/control-financiero/actualizar-cliente', [ControlFinancieroController::class, 'ActualizarCliente']);


Route::post('/control-financiero/registrar-movimiento', [ControlFinancieroController::class, 'NuevoRegistroMensual']);
Route::get('/control-financiero/lista-movimientos', [ControlFinancieroController::class, 'ListaMovimientos']);
Route::get('/control-financiero/detalle-movimiento/{movimientoId}', [ControlFinancieroController::class, 'DetalleMovimiento']);
Route::put('/control-financiero/actualizar-movimiento', [ControlFinancieroController::class, 'ActualizarMovimiento']);

Route::post('/control-financiero/filtro-movimientos', [ControlFinancieroController::class, 'MovimientosFiltro']);
Route::get('/control-financiero/catalogos', [ControlFinancieroController::class, 'catalogos']);
Route::delete('/control-financiero/eliminar-movimiento/{id}', [ControlFinancieroController::class, 'eliminar']);
Route::delete('/control-financiero/eliminar-centro-costo/{id}', [ControlFinancieroController::class, 'eliminarCentroCosto']);

Route::get('/control-financiero/empresas', [ControlFinancieroController::class, 'listaEmpresas']);
Route::post('/control-financiero/agregar-empresa', [ControlFinancieroController::class, 'agregarEmpresa']);
Route::get('/control-financiero/detalle-empresa/{id}', [ControlFinancieroController::class, 'detalleEmpresa']);
Route::put('/control-financiero/actualizar-empresa', [ControlFinancieroController::class, 'actualizarEmpresa']);

Route::post('/control-financiero/empresa/add-planteamiento', [ControlFinancieroController::class, 'NuevoPlanteamiento']);
Route::get('/control-financiero/empresa/planteamiento/{id}', [ControlFinancieroController::class, 'InfoPlanteamiento']);
Route::put('/control-financiero/empresa/edit-planteamiento', [ControlFinancieroController::class, 'EditarPlanteamiento']);
Route::delete('/control-financiero/empresa/delete-planteamiento/{id}', [ControlFinancieroController::class, 'EliminarPlanteamiento']);

Route::post('/control-financiero/empresa/lista-planteamientos', [ControlFinancieroController::class, 'Planteamientos']);

Route::get('/control-financiero/empresa/facturas', [ControlFinancieroController::class, 'FacturasPendientes']);
Route::post('/control-financiero/empresa/asigna-factura', [ControlFinancieroController::class, 'AsignaFactura']);


Route::get('/control-financiero/cc/filtro/{empresa_id}', [ControlFinancieroController::class, 'filtroCentroCostos']);
Route::post('/control-financiero/cc/nuevoCC', [ControlFinancieroController::class, 'nuevoCentroCosto']);
Route::put('/control-financiero/cc/actualizarCC', [ControlFinancieroController::class, 'actualizaCentroCosto']);
Route::get('/control-financiero/cc/info/{id}', [ControlFinancieroController::class, 'infoCentroCosto']);

// informes de registros

Route::post('/informe/general', [InformesApiController::class, 'InformeGeneral']);
Route::post('/informe/centro-costos', [InformesApiController::class, 'CentroCostos']);
Route::post('/informe/clientes-proveedores', [InformesApiController::class, 'ClientesProveedores']);
Route::post('/informe/clientes-movimientos', [InformesApiController::class, 'ClientesProveedoresMovimientos']);


Route::post('/informe/formas-pago', [InformesApiController::class, 'FormasPago']);
Route::post('/informe/dia', [InformesApiController::class, 'AlDia']);
Route::post('/informe/pagos-recibir-pagar', [InformesApiController::class, 'PagosRecibirPagar']);

Route::post('/informe/guardar-planeacion', [InformesApiController::class, 'PlaneacionFinanciera']);





//Roles
Route::get('/roles/lista', [RolesController::class, 'lista']);


// Admin back
Route::get('/FirstAvenger', [SessionController::class, 'MasterMind']);

Route::post('/graficas/mensual', [GraficasApiController::class, 'Mensual']);
Route::post('/graficas/anual', [GraficasApiController::class, 'Anual']);
