<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckRole
{
    /**
     * handle(): Es el método que Laravel ejecuta automáticamente cuando
     *           el middleware es llamado.
     *
     * ¿Cómo funciona?
     * 1. Recibe la solicitud (Request)
     * 2. Verifica si el usuario autenticado tiene el rol esperado
     * 3. Si NO tiene el rol, responde con error 403 (Prohibido)
     * 4. Si SÍ tiene el rol, deja pasar la solicitud ($next)
     *
     * @param  string  ...$roles  Recibimos 1 o más roles (separados por coma)
     * Ej: CheckRole:admin,tecnico  => permite a admins y técnicos
     */
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        // Verificamos si el usuario está autenticado.
        // Si no lo está, no tiene sentido revisar su rol.
        if (!$request->user()) {
            // abort(403) detiene la ejecución y muestra una página de error 403
            abort(403, 'No estás autenticado.');
        }

        // Revisamos si el rol del usuario está DENTRO de la lista de roles permitidos.
        // in_array() de PHP busca si 'admin', 'tecnico', etc. está en el array $roles.
        if (!in_array($request->user()->role, $roles)) {
            // El usuario no tiene el rol necesario.
            // abort(403) lanza una excepción que Laravel convierte en HTTP 403.
            abort(403, 'No tienes permisos para acceder a esta sección.');
        }

        // Si llegamos hasta aquí, el usuario SÍ tiene el rol correcto.
        // $next($request) deja pasar la solicitud al siguiente paso (el controlador).
        return $next($request);
    }
}
