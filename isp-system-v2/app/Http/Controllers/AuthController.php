<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

/**
 * CONTROLADOR DE AUTENTICACIÓN MANUAL
 * ===================================
 *
 * Este controlador maneja el login y logout de forma artesanal (manual),
 * SIN usar Laravel Breeze, Jetstream ni ningún paquete externo.
 *
 * Tiene solo 3 métodos:
 *   1. showLoginForm() → Muestra el formulario de inicio de sesión
 *   2. login()         → Valida credenciales e inicia sesión
 *   3. logout()        → Cierra la sesión y redirige al login
 */
class AuthController extends Controller
{
    /**
     * showLoginForm()
     * ================
     *
     * Solo retorna la vista auth.login (el formulario HTML con Tailwind).
     * Laravel buscará el archivo en: resources/views/auth/login.blade.php
     */
    public function showLoginForm()
    {
        return view('auth.login');
    }

    /**
     * login(Request $request)
     * ========================
     *
     * 1. Recibe los datos del formulario (email y password).
     * 2. Los valida con $request->validate().
     * 3. Intenta autenticar con Auth::attempt().
     * 4. Si funciona → redirige a /clients (el dashboard principal).
     * 5. Si falla   → redirige de vuelta al formulario con un error.
     */
    public function login(Request $request)
    {
        // === PASO 1: Validar los datos del formulario ===
        //
        // "required" = el campo es obligatorio
        // "email"    = debe tener formato de correo válido
        $credentials = $request->validate([
            'email'    => ['required', 'email'],
            'password' => ['required'],
        ]);

        // === PASO 2: Intentar iniciar sesión ===
        //
        // Auth::attempt() busca en la tabla 'users' un registro donde:
        //   - email = $credentials['email']
        //   - password = bcrypt($credentials['password'])
        //
        // Si encuentra coincidencia:
        //   - Crea la sesión para el usuario
        //   - Devuelve TRUE
        // Si NO encuentra:
        //   - Devuelve FALSE
        //
        // El segundo parámetro ($request->boolean('remember')) es para
        // el checkbox "Recordarme". Si está marcado, guarda una cookie
        // para que no pida login de nuevo.
        if (Auth::attempt($credentials, $request->boolean('remember'))) {

            // === Autenticación exitosa ===
            //
            // Regeneramos el ID de sesión por seguridad
            // (evita "session fixation attacks").
            $request->session()->regenerate();

            // Redirigimos al listado de clientes.
            // Este es el corazón del sistema ISP.
            return redirect()->route('clients.index');
        }

        // === Autenticación fallida ===
        //
        // Volvemos al formulario de login (->back())
        // con los datos ingresados (->withInput()),
        // excepto la contraseña (->onlyInput('email') la excluye tmb).
        //
        // Además mandamos un mensaje de error personalizado.
        return back()
            ->withInput()
            ->withErrors([
                'email' => 'Estas credenciales no coinciden con nuestros registros.',
            ]);
    }

    /**
     * logout(Request $request)
     * =========================
     *
     * Cierra la sesión del usuario actual y redirige al login.
     *
     * - Auth::logout()         → elimina los datos de autenticación de la sesión
     * - $request->session()->invalidate() → destruye la sesión completa
     * - $request->session()->regenerateToken() → regenera el token CSRF
     */
    public function logout(Request $request)
    {
        // Cerrar sesión
        Auth::logout();

        // Invalidar la sesión (por seguridad)
        $request->session()->invalidate();

        // Regenerar el token CSRF
        $request->session()->regenerateToken();

        // Redirigir al formulario de login
        return redirect()->route('login');
    }
}
