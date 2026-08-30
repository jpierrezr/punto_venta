<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CategoriaController;
use App\Http\Controllers\ClienteController;
use App\Http\Controllers\CompraController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\FileController;
use App\Http\Controllers\InventarioController;
use App\Http\Controllers\MarcaController;
use App\Http\Controllers\ProductoController;
use App\Http\Controllers\PuntoVentaController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\TipoDocumentoVentaController;
use App\Http\Controllers\VentaController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PaymentController;

Route::post('/login', [AuthController::class, 'login']);

Route::middleware(['auth:sanctum'])->group(function () {
    Route::get('/me', [AuthController::class, 'me']);
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::post('/switch-sucursal', [AuthController::class, 'switchSucursal']);

    Route::get('/dashboard', [DashboardController::class, 'index']);
    // Route::get('/productos', [ProductoController::class, 'index']);
    // Route::get('/productos/{id}', [ProductoController::class, 'show']);
    Route::get('/clientes', [ClienteController::class, 'index']);
    Route::post('/clientes', [ClienteController::class, 'store']);

    Route::get('/ventas', [VentaController::class, 'index']);
    Route::post('/ventas', [VentaController::class, 'store']);

    Route::get('/compras', [CompraController::class, 'index']);
    Route::post('/compras', [CompraController::class, 'store']);
    Route::get('/proveedores', [CompraController::class, 'proveedores']);
    Route::post('/proveedores', [CompraController::class, 'storeProveedor']);
    Route::get('/inventario', [InventarioController::class, 'index']);

    Route::get('/reportes/ventas-sucursal', [ReportController::class, 'ventasPorSucursal']);
    Route::get('/reportes/productos-mas-vendidos', [ReportController::class, 'productosMasVendidos']);
    Route::get('/reportes/compras-sucursal', [ReportController::class, 'comprasPorSucursal']);
    Route::get('/reportes/inventario', [ReportController::class, 'inventario']);
    Route::get('/reportes/cierre-caja', [ReportController::class, 'cierreCaja']);



    // -------------------- TIPO DOCOUMENTO ------------------------//
    Route::get('/tipo-documento/cargar', [TipoDocumentoVentaController::class, 'cargarTipoDocumento']);
    // -------------------- PUNTO DE VENTA ------------------------//
    Route::get('/punto-venta/cargar', [PuntoVentaController::class, 'cargarTipoDocumento']);
    Route::get('/punto-venta/obtener-correlativo', [PuntoVentaController::class, 'obtenerSerieCorrelativo']);
    Route::get('/punto-venta/cargar', [PuntoVentaController::class, 'cargarTipoDocumento']);
    Route::post('/punto-venta/venta', [PuntoVentaController::class, 'guardarVenta'])->middleware('idempotent');


    Route::post('/punto-venta/proforma', [PuntoVentaController::class, 'guardarProforma'])->middleware('idempotent');
    // -------------------- CLIENTE ------------------------//

    Route::get('/cliente/cargar', [ClienteController::class, 'cargarCliente']);
    Route::get('/consultar-documento/{numero}', [ClienteController::class, 'consultarDniRuc']);
    Route::post('/cliente/registro', [ClienteController::class, 'RegistrarCliente']);
    // -------------------- PRODUCTOS ------------------------//

    Route::get('/productos/buscar-listado', [ProductoController::class, 'buscarListado']);
    Route::get('/productos/categoria-listado', [ProductoController::class, 'listadoProductoCategoria']);
    Route::get('/productos/listado', [ProductoController::class, 'listadoProductos']);
    // -------------------- PROFORMA ------------------------//
    Route::post('/proforma', [VentaController::class, 'setProforma'])->middleware('idempotent');
    // -------------------- CATEGORIA ------------------------//
    Route::get('/categorias/cargar', [CategoriaController::class, 'listarCategorias']);
    // -------------------- MARCA ------------------------//
    Route::get('/marcas/cargar', [MarcaController::class, 'listarMarcas']);
    // -------------------- FILES ------------------------//
    Route::post('/upload-image', [FileController::class, 'uploadImage']);
});
