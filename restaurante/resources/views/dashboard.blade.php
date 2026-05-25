<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel del Baratie</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-blue-100 min-h-screen">

    <div class="max-w-6xl mx-auto py-10 px-6">

        <!-- Encabezado -->
        <div class="bg-blue-900 text-white rounded-xl shadow-lg p-8 mb-8">

            <h1 class="text-4xl font-bold text-yellow-400">
                ⚓ Panel del Baratie
            </h1>

            <p class="mt-3 text-lg">
                Bienvenido, {{ Auth::user()->name }}
            </p>

            <p class="mt-1 text-blue-200">
                Rol: {{ Auth::user()->role }}
                <div class="mt-5 flex gap-4">

    <a href="/"
       class="bg-yellow-500 hover:bg-yellow-600 text-black px-5 py-2 rounded-lg font-bold shadow transition">

        🏠 Inicio

    </a>

    <form method="POST" action="{{ route('logout') }}">

        @csrf

        <button type="submit"
                class="bg-red-600 hover:bg-red-700 text-white px-5 py-2 rounded-lg font-bold shadow transition">

            🚪 Cerrar Sesión

        </button>

    </form>

</div>
            </p>

        </div>

        <!-- Mensaje -->
        <div class="bg-white rounded-xl shadow p-6 mb-8">

            <h2 class="text-2xl font-bold text-blue-900">
                Restaurante Marítimo Baratie
            </h2>

            <p class="text-gray-600 mt-2">
                Desde este panel puedes entrar al menú, revisar órdenes o administrar platillos según tu rol.
            </p>

        </div>

        <!-- Opciones -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">

            @if(Auth::user()->role == 'cliente' || Auth::user()->role == 'admin')

                <a href="/menu"
                   class="bg-white rounded-xl shadow p-6 hover:bg-blue-50 transition">

                    <div class="text-4xl mb-3">
                        🍔
                    </div>

                    <h2 class="text-xl font-bold text-blue-900">
                        Menú
                    </h2>

                    <p class="text-gray-600 mt-2">
                        Ver platillos disponibles y crear una orden.
                    </p>

                </a>

            @endif

            @if(Auth::user()->role == 'cliente' || Auth::user()->role == 'cocinero' || Auth::user()->role == 'admin')

                <a href="/ordenes"
                   class="bg-white rounded-xl shadow p-6 hover:bg-blue-50 transition">

                    <div class="text-4xl mb-3">
                        📋
                    </div>

                    <h2 class="text-xl font-bold text-blue-900">
                        Órdenes
                    </h2>

                    <p class="text-gray-600 mt-2">
                        Consultar pedidos del restaurante.
                    </p>

                </a>

            @endif

            @if(Auth::user()->role == 'cocinero' || Auth::user()->role == 'admin')

                <a href="/platillos"
                   class="bg-white rounded-xl shadow p-6 hover:bg-blue-50 transition">

                    <div class="text-4xl mb-3">
                        👨‍🍳
                    </div>

                    <h2 class="text-xl font-bold text-blue-900">
                        Platillos
                    </h2>

                    <p class="text-gray-600 mt-2">
                        Administrar los platillos del Baratie.
                    </p>

                </a>

            @endif

        </div>

    </div>

</body>
</html>