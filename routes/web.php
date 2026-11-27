<?php

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\calcularController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\CompraMayorController;
use App\Http\Controllers\ClienteController;
use App\Http\Controllers\CompraController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\EntregaController;
use App\Http\Controllers\Auth\LoginController;

Auth::routes();

// ✅ Página de bienvenida
Route::get('/', function () {
    return view('welcome');
})->name('welcome');



Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');

// 👇 Ruta para que funcione si alguien entra por GET accidentalmente
Route::get('/logout', function () {
    return redirect()->route('login')->withErrors(['logout' => 'Por favor usa el botón Salir']);
})->name('logout');

// ✅ Página de inicio
Route::get('/home', [HomeController::class, 'index'])
    ->middleware(['auth', 'verified'])
    ->name('home');

// ✅ Redirigir raíz a calculadora DESPUÉS de login
Route::redirect('/', '/calculadora')->middleware('auth');

// ==============================================
// ✅ MÓDULO CALCULADORA - COMPRAS — RUTA FIJA PRIMERO
// ==============================================
Route::middleware(['auth', 'permission:ver compras'])->group(function () {

    Route::get('/calculadora', [calcularController::class, 'index'])->name('calculadora');
    Route::post('/calculadora/guardar', [calcularController::class, 'guardar'])->name('calculadora.guardar');

    Route::get('/mis-compras', [CompraController::class, 'index'])->name('compras.index');
    Route::get('/compras/{compra}', [CompraController::class, 'ver'])->name('compras.ver');
    Route::post('/compras/{compra}/cerrar', [CompraController::class, 'cerrar'])->name('compras.cerrar');
    Route::post('/compras/guardar', [CompraController::class, 'guardar'])->name('compras.guardar');
    Route::post('/compras/crear-entrega', [CompraController::class, 'crearEntrega'])->name('compras.crear-entrega');
    Route::post('/entregas/{entrega}/cerrar', [CompraController::class, 'cerrarEntrega'])->name('entregas.cerrar');

        // Rutas para gestionar selecciones de compras
    Route::post('/compras/seleccionar', [CompraController::class, 'seleccionar'])->name('compras.seleccionar');
    Route::post('/compras/deseleccionar', [CompraController::class, 'deseleccionar'])->name('compras.deseleccionar');
    Route::post('/compras/limpiar-seleccion', [CompraController::class, 'limpiarSeleccion'])->name('compras.limpiar-seleccion');
    Route::post('/compras/seleccionarE', [CompraController::class, 'seleccionar'])->name('compras.seleccionarE');
    Route::post('/compras/deseleccionarE', [CompraController::class, 'deseleccionar'])->name('compras.deseleccionarE');
    Route::post('/compras/limpiar-seleccionE', [CompraController::class, 'limpiarSeleccion'])->name('compras.limpiar-seleccionE');
    Route::post('/compras/entregar-masivo', [CompraController::class, 'entregarMasivo'])->name('compras.entregar-masivo');
    Route::post('/entregas/{entrega}/finalizar', [EntregaController::class, 'finalizar'])->name('entregas.finalizar');
    Route::post('/generar-pdf-comprobante', [CompraController::class, 'generarPDF'])->name('comprobante.generar-pdf');

    // ✅ Crear Entrega
    Route::get('/compras/{compra}/entrega/crear', [CompraController::class, 'verFormularioEntrega'])->name('compras.entrega.crear');
    Route::post('/compras/{compra}/entrega', [CompraController::class, 'guardarEntrega'])->name('compras.entrega.guardar');
    Route::post('/compras', [CompraController::class, 'store'])->name('compras.store');
    Route::put('/compras/{compra}', [CompraController::class, 'update'])->name('compras.update');
    Route::post('/compras/cambiar-estado', [CompraController::class, 'cambiarEstado'])->name('compras.cambiar-estado');
});

Route::middleware(['auth', 'permission:ver entrega'])->group(function () {
    // ... tus rutas existentes
    Route::get('/entregas', [EntregaController::class, 'index'])->name('entregas.index');
    Route::get('/entregas/crear', [EntregaController::class, 'crear'])->name('entregas.crear');
    Route::post('/entregas', [EntregaController::class, 'guardar'])->name('entregas.guardar');
    Route::get('/entregas/{entrega}', [EntregaController::class, 'ver'])->name('entregas.ver');
    Route::post('/entregas', [EntregaController::class, 'store'])->name('entregas.store');
    Route::put('/entregas/{entrega}', [EntregaController::class, 'update'])->name('entregas.update');
});

// ==============================================
// ✅ MÓDULO COMPRA MAYOR
// ==============================================
Route::middleware(['auth', 'permission:ver analisis'])->group(function () {
    Route::get('/compra-mayors/crear', [CompraMayorController::class, 'crear'])->name('compra_mayors.crear');
    Route::get('/compra-mayors', [CompraMayorController::class, 'listar'])->name('compra_mayors.listar');
    Route::get('/compra-mayor/{compraMayor}/ver', [CompraMayorController::class, 'ver'])->name('compra_mayors.ver');
    Route::get('/compra-mayor/{compraMayor}/comprobante', [CompraMayorController::class, 'comprobante'])->name('compra_mayors.comprobante');

    // Adelanto y cierre
    Route::post('/compra-mayor/{compraMayor}/adelanto', [CompraMayorController::class, 'registrarAdelanto'])->name('compra_mayors.adelanto');
    Route::post('/compra-mayor/{compraMayor}/cerrar', [CompraMayorController::class, 'cerrarCompra'])->name('compra_mayors.cerrar');

    // Guardar
    Route::post('/compra-mayor/guardar', [CompraMayorController::class, 'guardar'])->name('compra_mayors.guardar');
    Route::post('/guardar-valores', [CompraMayorController::class, 'guardarValores'])->name('guardar.valores');
    Route::post('/clientes/registrar', [CompraMayorController::class, 'guardarCliente'])->name('clientes.registrar');

    // Editar y eliminar
    Route::put('/compra-mayor/{compraMayor}', [CompraMayorController::class, 'actualizar'])->name('compra_mayors.actualizar');
    Route::delete('/compra-mayor/{compraMayor}', [CompraMayorController::class, 'eliminar'])->name('compra_mayors.eliminar');

    // Listado propio de CompraMayor
    Route::get('/mis-compras-mayor', [CompraMayorController::class, 'index'])->name('compra_mayors.index');
    Route::get('/compras-mayor/buscar', [CompraMayorController::class, 'buscar'])->name('compra_mayors.buscar');
});



// ==============================================
// ✅ CLIENTES
// ==============================================
Route::middleware(['auth'])->group(function () {
    Route::get('/clientes', [ClienteController::class, 'index'])->name('clientes.index');
    Route::post('/clientes', [ClienteController::class, 'store'])->name('clientes.store');
    Route::put('/clientes/{cliente}', [ClienteController::class, 'update'])->name('clientes.update');
});

// ==============================================
// ✅ ADMINISTRACIÓN
// ==============================================
Route::middleware(['auth', 'role:administrador'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/usuarios', [AdminController::class, 'indexUsuarios'])->name('usuarios.index');
    Route::get('/usuarios/{user}/editar', [AdminController::class, 'editarUsuario'])->name('usuarios.editar');
    Route::put('/usuarios/{user}', [AdminController::class, 'actualizarUsuario'])->name('usuarios.actualizar');

    Route::get('/roles/{role}/permisos', [AdminController::class, 'editarRolesPermisos'])->name('roles-permisos.editar');
    Route::put('/roles/{role}/permisos', [AdminController::class, 'actualizarRolesPermisos'])->name('roles-permisos.actualizar');
    Route::get('/roles/crear', [AdminController::class, 'crearRol'])->name('roles.crear');
    Route::post('/roles', [AdminController::class, 'guardarRol'])->name('roles.guardar');

    Route::get('/permisos', [AdminController::class, 'indexPermisos'])->name('permisos.index');
    Route::get('/permisos/crear', [AdminController::class, 'crearPermiso'])->name('permisos.crear');
    Route::post('/permisos', [AdminController::class, 'guardarPermiso'])->name('permisos.guardar');
});







