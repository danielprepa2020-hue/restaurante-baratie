<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Menú Restaurante</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

</head>

<body class="bg-gray-100 min-h-screen">

    <div class="max-w-7xl mx-auto py-10 px-6">

        <!-- Header -->
        <div class="mb-10 text-center">

            <h1 class="text-5xl font-extrabold text-gray-800">
                🍔 Menú del Restaurante
            </h1>

            <p class="text-gray-500 mt-3 text-lg">
                Elige tus platillos favoritos
            </p>

        </div>

        <!-- Success -->
        @if(session('success'))

            <div class="bg-green-100 border border-green-400 text-green-700 px-5 py-4 rounded-xl mb-8 shadow">

                {{ session('success') }}

            </div>

        @endif

        <!-- Formulario -->
        <form action="{{ route('orden.store') }}"
              method="POST">

            @csrf

            <!-- Grid -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">

                @foreach($platillos as $platillo)

                    <!-- Card -->
                    <div class="bg-white rounded-2xl shadow-xl overflow-hidden hover:scale-105 transition duration-300">

                        <!-- Imagen fake -->
                        <div class="bg-gradient-to-r from-orange-400 to-red-500 h-40 flex items-center justify-center">

                            <span class="text-6xl">
                                🍽️
                            </span>

                        </div>

                        <!-- Content -->
                        <div class="p-6">

                            <!-- Nombre -->
                            <h2 class="text-2xl font-bold text-gray-800">

                                {{ $platillo->nombre }}

                            </h2>

                            <!-- Descripción -->
                            <p class="text-gray-500 mt-3">

                                {{ $platillo->descripcion }}

                            </p>

                            <!-- Precio -->
                            <div class="mt-5">

                                <span class="bg-green-100 text-green-700 px-4 py-2 rounded-full text-lg font-bold">

                                    ${{ $platillo->precio }}

                                </span>

                            </div>

                            <!-- Cantidad -->
                            <div class="mt-6">

                                <label class="block text-gray-700 font-semibold mb-2">

                                    Cantidad

                                </label>

                                <input
                                    type="number"
                                    name="cantidad[{{ $platillo->id }}]"
                                    value="1"
                                    min="0"
                                    class="w-full border border-gray-300 rounded-xl px-4 py-3 focus:ring-2 focus:ring-orange-500 focus:outline-none"
                                >

                            </div>

                        </div>

                    </div>

                @endforeach

            </div>

            <!-- Botón -->
            <div class="mt-10 text-center">

                <button type="submit"
                        class="bg-orange-500 hover:bg-orange-600 text-white text-xl font-bold px-10 py-4 rounded-2xl shadow-2xl transition duration-300">

                    🛒 Crear Orden

                </button>

            </div>

        </form>

    </div>

</body>

</html>