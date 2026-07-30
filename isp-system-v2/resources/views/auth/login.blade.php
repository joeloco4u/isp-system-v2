{{-- ====================================================================
     Vista: auth.login
     ====================================================================
     Página de inicio de sesión del ISP System.
     Diseño oscuro con tarjeta centrada, detalles en rojo.
     ==================================================================== --}}

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    {{-- Metadatos básicos --}}
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Iniciar Sesión — ISP System</title>

    {{-- ============================================================
         @vite — Carga los archivos CSS y JS compilados
         ============================================================
         'resources/css/app.css' → Estilos Tailwind
         'resources/js/app.js'   → JavaScript de la aplicación
         ============================================================ --}}
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

{{-- ================================================================
     BODY: Fondo oscuro #0a0a0a y Flexbox centrado
     ================================================================
     min-h-screen            → Ocupa todo el alto de la pantalla
     flex items-center justify-center → Centra hijo en ambos ejes
     bg-[#0a0a0a]            → Fondo casi negro personalizado
     ================================================================ --}}
<body class="min-h-screen flex items-center justify-center bg-[#0a0a0a] text-gray-100 font-sans antialiased">

    {{-- ============================================================
         TARJETA (CARD) DEL FORMULARIO
         ============================================================
         w-full         → Ocupa todo el ancho disponible en móvil
         max-w-md       → Pero nunca supera los 448px en desktop
         bg-[#111111]   → Fondo ligeramente más claro que el body
         border         → Borde sutil alrededor de la tarjeta
         border-red-950 → Borde rojo muy oscuro (combina con el sistema)
         shadow-2xl     → Sombra grande para dar profundidad
         ============================================================ --}}
    <div class="w-full max-w-md mx-4 bg-[#111111] border border-red-950 shadow-2xl">

        {{-- ============================================================
             BLOQUE ROJO DE ERRORES
             ============================================================
             @if ($errors->any()) se activa si HAY ALGÚN error
             (de validación o de credenciales).

             Recorre $errors->all() con @foreach y pinta cada mensaje
             dentro de un rectángulo rojo en la parte superior de la tarjeta.

             old('email') es útil: si el usuario ya escribió su correo
             y hubo error, el campo email conserva el valor gracias a
             old() en el input.
             ============================================================ --}}
        @if ($errors->any())
            <div class="bg-red-900/40 border-b border-red-800 px-6 py-4">
                <p class="text-xs font-semibold uppercase tracking-widest text-red-400 mb-2">
                    ⚠ Se encontraron errores
                </p>
                <ul class="space-y-1">
                    @foreach ($errors->all() as $error)
                        <li class="text-sm text-red-300">{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{-- ============================================================
         CABECERA DE LA TARJETA
         ============================================================ --}}
        <div class="px-8 pt-10 pb-2">
            {{-- Icono o logo textual --}}
            <div class="flex justify-center mb-4">
                {{-- Círculo decorativo con las iniciales del sistema --}}
                <div class="w-14 h-14 rounded-full bg-red-700 flex items-center justify-center">
                    <span class="text-lg font-black tracking-widest text-white">ISP</span>
                </div>
            </div>

            <h1 class="text-2xl font-bold text-center tracking-tight text-white">
                Iniciar Sesión
            </h1>
            <p class="text-sm text-gray-500 text-center mt-1">
                Ingresa tus credenciales para acceder al panel
            </p>
        </div>

        {{-- ============================================================
         CUERPO: FORMULARIO
         ============================================================
         method="POST"                  → Envía los datos por POST
         action="{{ route('login') }}"  → Apunta a la ruta login
         @csrf                          → Token CSRF obligatorio
         ============================================================ --}}
        <form method="POST" action="{{ route('login') }}" class="px-8 pt-6 pb-10 space-y-5">

            @csrf

            {{-- ============================================================
                 CAMPO: Correo Electrónico
                 ============================================================
                 old('email') conserva el valor entre intentos.
                 @error('email') muestra el error SOLO de este campo.
                 ============================================================ --}}
            <div>
                <label for="email" class="block text-xs font-semibold uppercase tracking-wider text-gray-400 mb-2">
                    Correo Electrónico
                </label>
                <input
                    id="email"
                    type="email"
                    name="email"
                    value="{{ old('email') }}"
                    required
                    autofocus
                    autocomplete="email"
                    placeholder="admin@isp.cl"
                    class="w-full px-4 py-3 bg-[#0a0a0a] border border-gray-800
                           text-gray-100 placeholder-gray-600
                           focus:outline-none focus:border-red-700 focus:ring-1 focus:ring-red-700
                           transition duration-150"
                >
                @error('email')
                    <p class="mt-1.5 text-xs text-red-400">{{ $message }}</p>
                @enderror
            </div>

            {{-- ============================================================
                 CAMPO: Contraseña
                 ============================================================ --}}
            <div>
                <label for="password" class="block text-xs font-semibold uppercase tracking-wider text-gray-400 mb-2">
                    Contraseña
                </label>
                <input
                    id="password"
                    type="password"
                    name="password"
                    required
                    autocomplete="current-password"
                    placeholder="••••••••"
                    class="w-full px-4 py-3 bg-[#0a0a0a] border border-gray-800
                           text-gray-100 placeholder-gray-600
                           focus:outline-none focus:border-red-700 focus:ring-1 focus:ring-red-700
                           transition duration-150"
                >
                @error('password')
                    <p class="mt-1.5 text-xs text-red-400">{{ $message }}</p>
                @enderror
            </div>

            {{-- ============================================================
                 CHECKBOX: Recordarme
                 ============================================================ --}}
            <div class="flex items-center">
                <input
                    id="remember"
                    type="checkbox"
                    name="remember"
                    class="h-4 w-4 bg-[#0a0a0a] border-gray-700
                           focus:ring-red-700 focus:ring-offset-[#111111]"
                >
                <label for="remember" class="ml-2 text-sm text-gray-500 select-none">
                    Recordarme
                </label>
            </div>

            {{-- ============================================================
                 BOTÓN: Iniciar Sesión (ROJO)
                 ============================================================
                 bg-red-700        → Fondo rojo oscuro
                 hover:bg-red-600  → Se aclara al pasar el mouse
                 uppercase         → Texto en mayúsculas
                 tracking-widest   → Espaciado amplio entre letras
                 ============================================================ --}}
            <button type="submit"
                class="w-full py-3 px-4 bg-red-700 hover:bg-red-600
                       text-white text-sm font-semibold uppercase tracking-widest
                       focus:outline-none focus:ring-2 focus:ring-red-500 focus:ring-offset-2 focus:ring-offset-[#111111]
                       transition duration-150">
                Iniciar Sesión
            </button>

        </form>

        {{-- ============================================================
             PIE DE TARJETA
             ============================================================ --}}
        <div class="px-8 pb-6 text-center">
            <p class="text-[10px] tracking-[0.3em] uppercase text-gray-700">
                ISP System v1.0.0
            </p>
        </div>

    </div>
    {{-- Fin de tarjeta --}}

</body>
</html>
