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

Route::resource('clients', ClientController::class);
Route::resource('plans', PlanController::class);
Route::resource('devices', DeviceController::class);
Route::resource('employees', EmployeeController::class);
Route::resource('tickets', TicketController::class);
Route::resource('invoices', InvoiceController::class);
