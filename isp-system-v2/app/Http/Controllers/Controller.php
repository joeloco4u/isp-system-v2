<?php

namespace App\Http\Controllers;

use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

abstract class Controller
{
    // AuthorizesRequests es el trait que proporciona el método $this->authorize()
    // para usar Policies desde cualquier controlador.
    use AuthorizesRequests;
}
