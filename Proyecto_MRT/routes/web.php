<?php

use App\Http\Controllers\ActivityLogController;
use App\Http\Controllers\CajaController;
use App\Http\Controllers\categoriaController;
use App\Http\Controllers\clienteController;
use App\Http\Controllers\compraController;
use App\Http\Controllers\EmpleadoController;
use App\Http\Controllers\EmpresaContoller;
use App\Http\Controllers\ExportPDFController;
use App\Http\Controllers\homeController;
use App\Http\Controllers\InventarioController;
use App\Http\Controllers\KardexController;
use App\Http\Controllers\loginController;
use App\Http\Controllers\logoutController;
use App\Http\Controllers\marcaController;
use App\Http\Controllers\MovimientoController;
use App\Http\Controllers\presentacioneController;
use App\Http\Controllers\ProductoController;
use App\Http\Controllers\profileController;
use App\Http\Controllers\proveedorController;
use App\Http\Controllers\roleController;
use App\Http\Controllers\userController;
use App\Http\Controllers\ventaController;
use App\Http\Controllers\VentaReporteController;
use App\Http\Controllers\CompraReporteController;
use App\Http\Controllers\ProductoReporteController;
use App\Http\Controllers\MarcaReporteController;
use App\Http\Controllers\ModeloController;
use App\Http\Controllers\AjusteInventarioController;
use App\Http\Controllers\AsignacionVehiculoController;
use App\Http\Controllers\DiagnosticoController;
use App\Http\Controllers\TipoProductoController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\RecepcionVehiculoController;
use App\Http\Controllers\ReporteBusquedaController;
use App\Http\Controllers\ServicioController;
use App\Http\Controllers\VehiculoController;
use App\Http\Controllers\ServicioReporteController;
use App\Http\Controllers\ClienteServicioReporteController;
use App\Http\Controllers\EmpleadoServicioReporteController;
use App\Http\Controllers\ServicioProductoFechaReporteController;
use App\Http\Controllers\VehiculoServicioReporteController;
use Illuminate\Support\Facades\Route;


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

// --- RUTAS PÚBLICAS DEL SITIO WEB (Multirepuestos RT) ---
// La nueva página de inicio (anteriormente index.html)
Route::get('/', function () {
    return view('home'); // Esto renderiza resources/views/home.blade.php
})->name('multirepuestos.home');

// Otras páginas públicas que se enlazarán desde el sitio de Multirepuestos RT
Route::get('/nosotros', function () {
    return view('nosotros'); // Esto renderizará resources/views/nosotros.blade.php
})->name('nosotros');

Route::get('/productos', function () {
    return view('productos'); // Esto renderizará resources/views/productos.blade.php
})->name('productos');

Route::get('/servicios', function () {
    return view('servicios'); // Esto renderizará resources/views/servicios.blade.php
})->name('servicios');

Route::get('/contacto', function () {
    return view('contacto'); // Esto renderizará resources/views/contacto.blade.php
})->name('contacto');

// --- RUTAS DE AUTENTICACIÓN ---
// Las rutas de login permanecen igual
Route::get('/login',[loginController::class,'index'])->name('login.index');
Route::post('/login',[loginController::class,'login'])->name('login.login');


Route::group(['middleware' => 'auth', 'prefix' => 'admin'],function(){
Route::get('/',[homeController::class,'index'])->name('panel');
    // --- Módulo de Notificaciones ---
// Rutas para mostrar, ver y marcar notificaciones
    Route::get('/notifications', [NotificationController::class, 'index'])->name('notifications.index');
    Route::get('/notifications/{id}', [NotificationController::class, 'show'])->name('notifications.show');
    Route::get('/notifications/mark-all-as-read', [NotificationController::class, 'markAllAsRead'])->name('notifications.markAllAsRead');

    // --- Módulo de Reportes de Búsqueda General ---
    // Ruta para mostrar el formulario de búsqueda inicial
    Route::get('/reportes/busqueda', [ReporteBusquedaController::class, 'index'])->name('reportes.busqueda.index');
    // Ruta para procesar la búsqueda y mostrar los resultados (puede ser GET ya que solo filtra y muestra)
    Route::get('/reportes/busqueda/search', [ReporteBusquedaController::class, 'search'])->name('reportes.busqueda.search');
     Route::get('/reportes/busqueda/pdf', [ReporteBusquedaController::class, 'exportPdf'])->name('export.pdf-reporte-busqueda');
// --- Módulo de Tipos de Producto ---
    // Rutas RESTful para la gestión de Tipos de Producto (index, create, store, edit, update, destroy)
    Route::resource('tipos_producto', TipoProductoController::class)->except('show');
    // Ruta específica para la verificación del nombre único (usada por AJAX en las vistas de formulario)
    // Es un GET para la verificación en tiempo real.
    Route::get('tipos_producto/check-nombre', [TipoProductoController::class, 'verificarNombre'])->name('tipos_producto.checkNombre');


Route::resource('categorias', categoriaController::class)->except('show');
Route::resource('presentaciones', presentacioneController::class)->except('show');
Route::resource('marcas', marcaController::class)->except('show');
Route::resource('productos', ProductoController::class)->except('show');
Route::resource('clientes', clienteController::class)->except('show');
Route::resource('proveedores', proveedorController::class)->except('show');
Route::resource('compras', compraController::class)->except('edit', 'update', 'destroy');
Route::resource('ventas', ventaController::class)->except('edit', 'update', 'destroy');
Route::resource('users', userController::class)->except('show');
Route::resource('roles', roleController::class)->except('show');
Route::resource('profile', profileController::class)->only('index', 'update');
Route::resource('activityLog', ActivityLogController::class)->only('index');
Route::resource('inventario', InventarioController::class)->only('index', 'create', 'store');
Route::resource('kardex', KardexController::class)->only('index');
Route::resource('empresa', EmpresaContoller::class)->only('index', 'update');
Route::resource('empleados', EmpleadoController::class)->except('show');
Route::resource('cajas', CajaController::class)->except('edit', 'update', 'show');
Route::resource('movimientos', MovimientoController::class)->only('index', 'create', 'store');
Route::resource('modelos', ModeloController::class)->except('show');
Route::resource('servicios', ServicioController::class)->except('show');
Route::resource('vehiculos', VehiculoController::class);
Route::resource('recepcionVehiculos', RecepcionVehiculoController::class)->except('destroy');
Route::resource('asignacionVehiculos', AsignacionVehiculoController::class)->except('destroy');
Route::resource('diagnosticos', DiagnosticoController::class);

Route::get('/diagnosticos/{diagnostico}/showInModal', [DiagnosticoController::class, 'showInModal'])->name('diagnosticos.showInModal');
Route::get('/ajustes/create', [AjusteInventarioController::class, 'create'])->name('ajustes.create');
Route::post('/ajustes', [AjusteInventarioController::class, 'store'])->name('ajustes.store');
Route::get('/productos/get-modelos-por-marca', action: [ProductoController::class, 'getModelosPorMarca'])->name('productos.get-modelos-por-marca');
Route::get('/vehiculos/get-modelos-por-marca', action: [VehiculoController::class, 'getModelosPorMarca'])->name('vehiculos.get-modelos-por-marca');
Route::post('/modelos/verificar-nombre', [ModeloController::class, 'verificarNombre'])->name('modelos.verificarNombre');
Route::post('/productos/verificar-codigo', [ProductoController::class, 'verificarCodigo'])->name('productos.verificarCodigo');
Route::post('/servicios/verificar-codigo', [ServicioController::class, 'verificarCodigo'])->name('servicios.verificarCodigo');
//reportes
Route::get('/export-pdf-comprobante-venta/{id}', [ExportPDFController::class, 'exportPdfComprobanteventa'])
->name('export.pdf-comprobante-venta');

// Nueva ruta para el reporte de productos desactivados
Route::get('/export/productos', [ExportPDFController::class, 'exportPdfComprobanteProducto'])->name('export.pdf-comprobante-producto');

Route::get('/export/clientes', [ExportPDFController::class, 'exportPdfComprobanteCliente'])->name('export.pdf-comprobante-cliente');

Route::get('/export/proveedores', [ExportPDFController::class, 'exportPdfComprobanteproveedor'])->name('export.pdf-comprobante-proveedor');

Route::get('export-pdf/comprobante-kardex', [ExportPDFController::class, 'exportPdfComprobanteKardex'])->name('export.pdf-comprobante-kardex');

// <--- INICIO DE LAS NUEVAS RUTAS PARA EL REPORTE DE VENTAS POR FECHA --->
// Ruta para la vista web del reporte de ventas (formulario de búsqueda y tabla de resultados)
Route::get('/reportes/ventas', [VentaReporteController::class, 'index'])->name('reportes.ventas.index');

// Ruta para generar el PDF del reporte de ventas (apunta al ExportPDFController)
Route::get('/reportes/ventas/pdf', [ExportPDFController::class, 'exportPdfReporteVentas'])->name('reportes.ventas.pdf');



// Ruta para la vista web del reporte de compras (formulario de búsqueda y tabla de resultados)
Route::get('/reportes/compras', [CompraReporteController::class, 'index'])->name('reportes.compras.index');

// Ruta para generar el PDF del reporte de compras (apunta al ExportPDFController)
Route::get('/reportes/compras/pdf', [ExportPDFController::class, 'exportPdfReporteCompras'])->name('reportes.compras.pdf');

// <--- RUTAS PARA EL REPORTE DE PRODUCTOS MÁS VENDIDOS --->
// ¡CAMBIO AQUÍ! Ahora apunta a ProductoReporteController
Route::get('/reportes/productos-mas-vendidos', [ProductoReporteController::class, 'mostSoldProducts'])->name('reportes.productos_mas_vendidos.index');

// Esta ruta sigue apuntando a ExportPDFController, ya que es quien genera el PDF
Route::get('/reportes/productos-mas-vendidos/pdf', [ExportPDFController::class, 'exportPdfMostSoldProducts'])->name('reportes.productos_mas_vendidos.pdf');


Route::get('/reportes/marcas-mas-vendidas', [MarcaReporteController::class, 'mostSoldBrands'])->name('reportes.marcas_mas_vendidas.index');

Route::get('/reportes/marcas-mas-vendidas/pdf', [ExportPDFController::class, 'exportPdfMostSoldBrands'])->name('reportes.marcas_mas_vendidas.pdf');


Route::get('/reportes/servicios-mas-realizados', [ServicioReporteController::class, 'mostPerformedServices'])->name('reportes.serviciosMasRealizados');


Route::get('/reportes/servicios-mas-realizados/pdf', [ExportPDFController::class, 'exportPdfMostPerformedServices'])->name('reportes.serviciosMasRealizados.pdf');

// --- ¡NUEVAS RUTAS PARA EL REPORTE DE SERVICIOS POR CLIENTE! ---
Route::get('/reportes/servicios-por-cliente', [ClienteServicioReporteController::class, 'servicesByClientName'])->name('reportes.clienteServicios.index');
Route::get('/reportes/servicios-por-cliente/pdf', [ExportPDFController::class, 'exportPdfServicesByClient'])->name('reportes.clienteServicios.pdf');

// --- ¡NUEVAS RUTAS PARA EL REPORTE DE SERVICIOS POR EMPLEADO! ---
Route::get('/reportes/servicios-por-empleado', [EmpleadoServicioReporteController::class, 'servicesByEmployeeName'])->name('reportes.empleadoServicios.index');
Route::get('/reportes/servicios-por-empleado/pdf', [ExportPDFController::class, 'exportPdfServicesByEmployee'])->name('reportes.empleadoServicios.pdf');


// --- ¡NUEVAS RUTAS PARA EL REPORTE DE SERVICIOS Y PRODUCTOS POR FECHA! ---
Route::get('/reportes/servicios-productos-fecha', [ServicioProductoFechaReporteController::class, 'servicesAndProductsByDateRange'])->name('reportes.servicioProductoFecha.index');
Route::get('/reportes/servicios-productos-fecha/pdf', [ExportPDFController::class, 'exportPdfServicesAndProductsByDateRange'])->name('reportes.servicioProductoFecha.pdf');

// --- ¡NUEVAS RUTAS PARA EL REPORTE DE SERVICIOS POR VEHÍCULO! ---
Route::get('/reportes/servicios-por-vehiculo', [VehiculoServicioReporteController::class, 'servicesByVehiclePlate'])->name('reportes.vehiculoServicios.index');
Route::get('/reportes/servicios-por-vehiculo/pdf', [ExportPDFController::class, 'exportPdfServicesByVehicle'])->name('reportes.vehiculoServicios.pdf');

// --- ¡NUEVA RUTA PARA EL PDF DE DIAGNÓSTICO ESPECÍFICO! ---
Route::get('/export-pdf-diagnostico/{id}', [ExportPDFController::class, 'exportPdfDiagnostico'])->name('export.pdf-diagnostico');


Route::get('/logout',[logoutController::class,'logout'])->name('logout');
});

Route::patch('asignacion-vehiculos/{asignacion_vehiculo}/update-status', [AsignacionVehiculoController::class, 'updateStatus'])
    ->name('asignacion-vehiculos.update-status');
Route::get('/get-modelos-by-marca', [ModeloController::class, 'getModelosByMarca'])->name('get.modelos.by.marca');

Route::post('/proveedores/check-documento', [ProveedorController::class, 'checkDocumento'])->name('proveedores.checkDocumento'); // Usamos POST para el token CSRF
Route::post('/categorias/verificar-nombre', [categoriaController::class, 'verificarNombre'])->name('categorias.verificarNombre');
Route::post('/presentaciones/verificar-nombre', [presentacioneController::class, 'verificarNombre'])->name('presentaciones.verificarNombre');
Route::post('/marcas/verificar-nombre', [marcaController::class, 'verificarNombre'])->name('marcas.verificarNombre');
Route::post('/productos/verificar-codigo', [ProductoController::class, 'verificarCodigo'])->name('productos.verificarCodigo');
Route::get('/categorias/check-nombre', [categoriaController::class, 'checkNombre'])->name('categorias.check-nombre');
Route::get('/presentaciones/check-nombre', [presentacioneController::class, 'checkNombre'])->name('presentaciones.check-nombre');
Route::get('/productos/get-modelos-por-marca', action: [ProductoController::class, 'getModelosPorMarca'])->name('productos.get-modelos-por-marca');
Route::get('/vehiculos/get-modelos-por-marca', action: [VehiculoController::class, 'getModelosPorMarca'])->name('vehiculos.get-modelos-por-marca');
Route::post('/modelos/verificar-nombre', [ModeloController::class, 'verificarNombre'])->name('modelos.verificarNombre');
Route::post('/productos/verificar-codigo', [ProductoController::class, 'verificarCodigo'])->name('productos.verificarCodigo');
Route::get('/marca/check-nombre', [marcaController::class, 'checkNombre'])->name('marcas.check-nombre');
Route::get('/proveedores/check-documento', [ProveedorController::class, 'checkDocumento']);
Route::get('/clientes/check-documento', [clienteController::class, 'checkDocumento'])->name('clientes.checkDocumento');



Route::get('/login',[loginController::class,'index'])->name('login.index');
Route::post('/login',[loginController::class,'login'])->name('login.login');


Route::get('/401', function () {
    return view('errors.401');
});
Route::get('/404', function () {
    return view('errors.404');
});
Route::get('/500', function () {
    return view('errors.500');
});
