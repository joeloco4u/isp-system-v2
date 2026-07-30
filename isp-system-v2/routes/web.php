<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\ClientController;
use App\Http\Controllers\PlanController;
use App\Http\Controllers\DeviceController;
use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\TicketController;
use App\Http\Controllers\InvoiceController;
use Illuminate\Support\Facades\Route;

// ================================================================
// RUTAS DE AUTENTICACIÓN (SIN PROTEGER)
// ================================================================
// Estas rutas NO tienen middleware 'auth' porque justamente
// permiten que el usuario se loguee o vea el formulario de login.
// ================================================================

// GET /login → Muestra el formulario de inicio de sesión
Route::get('/login', [AuthController::class, 'showLoginForm'])
    ->name('login');

// POST /login → Procesa el formulario (valida + Auth::attempt)
Route::post('/login', [AuthController::class, 'login']);

// POST /logout → Cierra la sesión
Route::post('/logout', [AuthController::class, 'logout'])
    ->name('logout');

// ================================================================
// RUTAS PROTEGIDAS CON MIDDLEWARE DE AUTENTICACIÓN + ROL
// ================================================================
//
// ¿Por qué el dashboard (/) está DENTRO de este grupo?
// ----------------------------------------------------
// Antes la ruta "/" estaba FUERA del middleware auth.
// Eso significa que cualquiera podía entrar al dashboard
// sin estar logueado, solo escribiendo la URL directo.
//
// Solución: mover "/" DENTRO del grupo 'auth'.
// Ahora, si un usuario NO está autenticado:
//   1. El middleware 'auth' lo intercepta
//   2. Lo redirige automáticamente a route('login')
//   3. Nunca ve el dashboard sin antes iniciar sesión
//
// Las rutas de autenticación (login, logout) quedan FUERA
// de este grupo porque si también estuvieran protegidas,
// se crearía un ciclo infinito (para ver el login necesitarías
// estar logueado, pero para loguearte necesitas ver el login).
// ================================================================

Route::middleware(['auth', 'role:admin,tecnico'])->group(function () {
    // Dashboard principal
    Route::get('/', function () {
        return view('dashboard');
    });

    // Recursos del sistema (todos protegidos)
    Route::resource('clients', ClientController::class);
    Route::resource('plans', PlanController::class);
    Route::resource('devices', DeviceController::class);
    Route::resource('employees', EmployeeController::class);
    Route::resource('tickets', TicketController::class);
    Route::resource('invoices', InvoiceController::class);
});
