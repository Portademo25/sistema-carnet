<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\OperadorController;
use App\Http\Controllers\AuditorController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\HomeController;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\ProfileController;

// La raíz simplemente intenta llevar al home (el middleware 'auth' en el controller hará el resto)
Route::get('/', [HomeController::class, 'index']);

Auth::routes();

// El HomeController será nuestro "tráfico" central
Route::get('/home', [HomeController::class, 'index'])->name('home');


Route::middleware('auth')->group(function () {
    Route::get('/perfil', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/perfil', [ProfileController::class, 'update'])->name('profile.update');
});
// Grupo Administrativo
Route::middleware(['auth', 'role:Administrador'])->prefix('admin')->group(function () {
    Route::get('/', [AdminController::class, 'index'])->name('admin.dashboard');

    // --- GESTIÓN DE PLANTILLAS (NUEVO) ---

    // 1. Ver la galería de todos los frontales y reversos
    Route::get('/templates', [AdminController::class, 'indexTemplates'])->name('admin.templates.index');

    // 2. Activar un diseño específico para que sea el usado por defecto
    Route::post('/templates/{id}/activar', [AdminController::class, 'activarTemplate'])->name('admin.templates.activar');

    // 3. Eliminar un diseño de la galería (Opcional pero recomendado)
    Route::delete('/templates/{id}', [AdminController::class, 'destroyTemplate'])->name('admin.templates.destroy');

    // --- CONFIGURACIÓN (SUBIDA) ---
    Route::get('/configurar-carnet', [AdminController::class, 'configurarCarnet'])->name('admin.configurar-carnet');
    Route::post('/guardar-configuracion', [AdminController::class, 'guardarConfiguracion'])->name('admin.guardar-configuracion');

    // --- GESTIÓN DE USUARIOS ---
    Route::get('/usuarios', [UserController::class, 'index'])->name('admin.gestionar-usuarios');
    Route::get('/usuarios/crear', [UserController::class, 'create'])->name('admin.usuarios.create');
    Route::post('/usuarios/guardar', [UserController::class, 'store'])->name('admin.usuarios.store');
    Route::get('/usuarios/{user}/editar', [UserController::class, 'edit'])->name('admin.usuarios.edit');
    Route::put('/usuarios/{user}', [UserController::class, 'update'])->name('admin.usuarios.update');
    Route::delete('/usuarios/{user}', [UserController::class, 'destroy'])->name('admin.usuarios.destroy');
});

// Grupo Operador
Route::middleware(['auth', 'role:Operador'])->prefix('operador')->group(function () {
    // Dashboard e Inicio
    Route::get('/', [OperadorController::class, 'index'])->name('operador.dashboard');

    // Gestión de Personal (CRUD)
    Route::get('/listado-personal', [OperadorController::class, 'listadoPersonal'])->name('operador.listado-personal');
    Route::get('/cargar-personal', [OperadorController::class, 'cargarPersonal'])->name('operador.cargar-personal');
    Route::post('/guardar-personal', [OperadorController::class, 'guardarPersonal'])->name('operador.guardar-personal');

    // Edición y Actualización (Cambiado a PUT para coincidir con tu vista)
    Route::get('/editar-personal/{id}', [OperadorController::class, 'editarPersonal'])->name('operador.editar-personal');
    Route::put('/actualizar-personal/{id}', [OperadorController::class, 'actualizarPersonal'])->name('operador.actualizar-personal');

    // Eliminación
    Route::delete('/borrar-personal/{id}', [OperadorController::class, 'borrarPersonal'])->name('operador.borrar-personal');

    // Carnetización y Vistas
    Route::get('/ver-carnet/{id}', [OperadorController::class, 'verCarnet'])->name('operador.ver-carnet');
    Route::get('/imprimir-carnet/{id}', [OperadorController::class, 'imprimirCarnet'])->name('operador.imprimir-carnet');

    // Módulo Vacacional
    Route::get('/listado-vacacional', [OperadorController::class, 'listadoVacacional'])->name('operador.listado-vacacional');
    Route::post('/guardar-nino', [OperadorController::class, 'storeNino'])->name('operador.store-nino');
    Route::get('/operador/ver-carnet-nino/{id}', [OperadorController::class, 'verCarnetNino'])->name('operador.ver-carnet-nino');
    Route::get('/operador/vacacional/editar/{id}', [App\Http\Controllers\OperadorController::class, 'editarVacacional'])->name('operador.editar-vacacional');
Route::put('/operador/vacacional/actualizar/{id}', [OperadorController::class, 'actualizarVacacional'])->name('operador.actualizar-vacacional');
});
// Grupo Auditor
Route::middleware(['auth', 'role:Auditor'])->prefix('auditor')->group(function () {
    Route::get('/', [AuditorController::class, 'index'])->name('auditor.dashboard');
});
