<!DOCTYPE html>
<html lang="es">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Baratie Restaurant</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

</head>

<body class="bg-blue-200 min-h-screen text-black">

    <!-- Navbar -->
    <nav class="flex justify-between items-center px-8 py-5 bg-yellow-400 shadow-lg">

        <h1 class="text-3xl font-bold text-black">
            ⚓ BARATIE
        </h1>

        <div class="space-x-4 flex items-center">

            @auth

                <a href="/dashboard"
                   class="bg-black hover:bg-gray-800 text-white px-5 py-2 rounded-lg font-bold transition">

                    Dashboard

                </a>

                <form method="POST" action="{{ route('logout') }}" class="inline">

                    @csrf

                    <button type="submit"
                            class="bg-red-600 hover:bg-red-700 text-white px-5 py-2 rounded-lg font-bold shadow-lg transition">

                        🚪 Cerrar Sesión

                    </button>

                </form>

            @else

                <a href="{{ route('login') }}"
                   class="bg-yellow-500 hover:bg-yellow-600 text-black px-5 py-2 rounded-lg font-bold shadow-lg transition">

                    🍔 Iniciar Sesión

                </a>

                <a href="{{ route('register') }}"
                   class="bg-yellow-500 hover:bg-yellow-600 text-black px-5 py-2 rounded-lg font-bold shadow-lg transition">

                    ⚓ Crear Cuenta

                </a>

            @endauth

        </div>

    </nav>

    <!-- Hero -->
    <section class="max-w-6xl mx-auto px-6 py-24 text-center">

        <h2 class="text-6xl font-bold text-black mb-6">

            Restaurante Baratie

        </h2>

        <p class="text-2xl text-black mb-10 font-semibold">

            Sistema web de órdenes inspirado en One Piece 🍖

        </p>

        <p class="max-w-3xl mx-auto text-lg text-black leading-relaxed font-medium">

            Bienvenido al Baratie, el restaurante marítimo más famoso del East Blue.
            Los clientes pueden ordenar platillos y los cocineros gestionar pedidos en tiempo real.

        </p>

        <!-- Botones -->
        <div class="mt-12 flex justify-center gap-6 flex-wrap">

            @guest

                <a href="{{ route('login') }}"
                   class="bg-yellow-500 hover:bg-yellow-600 text-black px-8 py-4 rounded-xl text-lg font-bold shadow-lg transition">

                    🍔 Iniciar Sesión

                </a>

                <a href="{{ route('register') }}"
                   class="bg-yellow-500 hover:bg-yellow-600 text-black px-8 py-4 rounded-xl text-lg font-bold shadow-lg transition">

                    ⚓ Crear Cuenta

                </a>

            @endguest

            @auth

                <a href="/dashboard"
                   class="bg-black hover:bg-gray-800 text-white px-8 py-4 rounded-xl text-lg font-bold shadow-lg transition">

                    ⚓ Ir al Dashboard

                </a>

            @endauth

        </div>

    </section>

    <!-- Cards -->
    <section class="max-w-6xl mx-auto grid grid-cols-1 md:grid-cols-3 gap-8 px-6 pb-20">

        <!-- Card 1 -->
        <div class="bg-white rounded-2xl p-8 shadow-2xl">

            <div class="text-5xl mb-4">
                🍽️
            </div>

            <h3 class="text-2xl font-bold mb-3 text-black">
                Menú Interactivo
            </h3>

            <p class="text-black">

                Explora los platillos disponibles y crea órdenes fácilmente.

            </p>

        </div>

        <!-- Card 2 -->
        <div class="bg-white rounded-2xl p-8 shadow-2xl">

            <div class="text-5xl mb-4">
                📋
            </div>

            <h3 class="text-2xl font-bold mb-3 text-black">
                Gestión de Órdenes
            </h3>

            <p class="text-black">

                Control total de pedidos para clientes y cocineros.

            </p>

        </div>

        <!-- Card 3 -->
        <div class="bg-white rounded-2xl p-8 shadow-2xl">

            <div class="text-5xl mb-4">
                👨‍🍳
            </div>

            <h3 class="text-2xl font-bold mb-3 text-black">
                Cocina en Tiempo Real
            </h3>

            <p class="text-black">

                Los cocineros actualizan el estado de las órdenes rápidamente.

            </p>

        </div>

    </section>

</body>

</html>