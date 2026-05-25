<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Platillos</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

</head>

<body class="bg-gray-100 min-h-screen">

    <div class="max-w-7xl mx-auto py-10 px-6">

        <!-- Header -->
        <div class="flex justify-between items-center mb-8">

            <div>

                <h1 class="text-4xl font-bold text-gray-800">
                    🍔 Platillos
                </h1>

                <p class="text-gray-500 mt-2">
                    Administración de platillos del Baratie
                </p>

            </div>

            <a href="{{ route('platillos.create') }}"
               class="bg-yellow-500 hover:bg-yellow-600 text-black px-6 py-3 rounded-xl shadow-lg font-bold transition duration-300">

                + Crear Platillo

            </a>

        </div>

        <!-- Success -->
        @if(session('success'))

            <div class="bg-green-100 border border-green-400 text-green-700 px-5 py-4 rounded-xl mb-6 shadow">

                {{ session('success') }}

            </div>

        @endif

        <!-- Tabla -->
        <div class="bg-white rounded-2xl shadow-2xl overflow-hidden">

            <table class="w-full">

                <thead class="bg-gray-900 text-white">

                    <tr>

                        <th class="px-6 py-4 text-left">
                            Nombre
                        </th>

                        <th class="px-6 py-4 text-left">
                            Precio
                        </th>

                        <th class="px-6 py-4 text-left">
                            Categoría
                        </th>

                        <th class="px-6 py-4 text-left">
                            Disponibilidad
                        </th>

                        <th class="px-6 py-4 text-center">
                            Acciones
                        </th>

                    </tr>

                </thead>

                <tbody>

                    @forelse($platillos as $platillo)

                        <tr class="border-b hover:bg-gray-50 transition duration-200">

                            <!-- Nombre -->
                            <td class="px-6 py-5 font-bold text-gray-800">

                                {{ $platillo->nombre }}

                            </td>

                            <!-- Precio -->
                            <td class="px-6 py-5">

                                <span class="bg-green-100 text-green-700 px-4 py-2 rounded-full text-sm font-bold">

                                    ${{ $platillo->precio }}

                                </span>

                            </td>

                            <!-- Categoría -->
                            <td class="px-6 py-5">

                                <span class="bg-blue-100 text-blue-700 px-4 py-2 rounded-full text-sm font-bold">

                                    {{ $platillo->categoria->categoria }}

                                </span>

                            </td>

                            <!-- Disponibilidad -->
                            <td class="px-6 py-5">

                                @if($platillo->disponible)

                                    <span class="bg-green-100 text-green-700 px-4 py-2 rounded-full text-sm font-bold">

                                        Disponible

                                    </span>

                                @else

                                    <span class="bg-red-100 text-red-700 px-4 py-2 rounded-full text-sm font-bold">

                                        No disponible

                                    </span>

                                @endif

                            </td>

                            <!-- Acciones -->
                            <td class="px-6 py-5">

                                <div class="flex flex-wrap justify-center gap-3">

                                    <!-- Editar -->
                                    <a href="{{ route('platillos.edit', $platillo->id) }}"
                                       class="bg-yellow-500 hover:bg-yellow-600 text-black px-4 py-2 rounded-lg shadow font-bold transition">

                                        Editar

                                    </a>

                                    <!-- Disponibilidad -->
                                    <a href="{{ route('platillos.disponibilidad', $platillo->id) }}"
                                       class="bg-yellow-400 hover:bg-yellow-500 text-black px-4 py-2 rounded-lg shadow font-bold transition">

                                        @if($platillo->disponible)

                                            Desactivar

                                        @else

                                            Activar

                                        @endif

                                    </a>

                                    <!-- Eliminar -->
                                    <form action="{{ route('platillos.destroy', $platillo->id) }}"
                                          method="POST">

                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                                onclick="return confirm('¿Seguro que deseas eliminar este platillo?')"
                                                class="bg-yellow-600 hover:bg-yellow-700 text-black px-4 py-2 rounded-lg shadow font-bold transition">

                                            Eliminar

                                        </button>

                                    </form>

                                </div>

                            </td>

                        </tr>

                    @empty

                        <tr>

                            <td colspan="5"
                                class="text-center py-10 text-gray-500 text-lg">

                                No hay platillos registrados

                            </td>

                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>

</body>

</html>