<?php

use App\Http\Controllers\ClientController;
use App\Http\Controllers\PlanController;
use App\Http\Controllers\DeviceController;
use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\TicketController;
use App\Http\Controllers\InvoiceController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('dashboard');
});

// ================================================================
// RUTAS PROTEGIDAS CON MIDDLEWARE DE ROL
// ================================================================
// Agrupamos todas las rutas que requieren autenticación.
// 'auth' es el middleware que Laravel trae por defecto para proteger rutas.
//
// Luego aplicamos ->middleware('role:admin,tecnico') para decir:
// "Solo admin y técnico pueden acceder a estas rutas".
//
// Si un cliente (rol='cliente') intenta entrar, recibe error 403.
// ================================================================

Route::middleware(['auth', 'role:admin,tecnico'])->group(function () {
    Route::resource('clients', ClientController::class);
    Route::resource('plans', PlanController::class);
    Route::resource('devices', DeviceController::class);
    Route::resource('employees', EmployeeController::class);
    Route::resource('tickets', TicketController::class);
    Route::resource('invoices', InvoiceController::class);
});
