<!DOCTYPE html>
<html lang="es">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Crear Platillo</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

</head>

<body class="bg-gray-100 min-h-screen text-black">

    <div class="max-w-3xl mx-auto py-10 px-6">

        <!-- Card -->
        <div class="bg-white rounded-2xl shadow-2xl p-8">

            <!-- Título -->
            <div class="mb-8">

                <h1 class="text-4xl font-bold text-black">
                    🍔 Crear Platillo
                </h1>

                <p class="text-black mt-2">
                    Agrega un nuevo platillo al restaurante
                </p>

            </div>

            <!-- Errores -->
            @if ($errors->any())

                <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded-xl mb-6">

                    <ul class="list-disc pl-5">

                        @foreach ($errors->all() as $error)

                            <li>{{ $error }}</li>

                        @endforeach

                    </ul>

                </div>

            @endif

            <!-- Formulario -->
            <form action="{{ route('platillos.store') }}"
                  method="POST"
                  class="space-y-6">

                @csrf

                <!-- Nombre -->
                <div>

                    <label class="block text-black font-bold mb-2">
                        Nombre
                    </label>

                    <input type="text"
                           name="nombre"
                           value="{{ old('nombre') }}"
                           class="w-full border border-gray-300 rounded-xl px-4 py-3 text-black">

                </div>

                <!-- Descripción -->
                <div>

                    <label class="block text-black font-bold mb-2">
                        Descripción
                    </label>

                    <textarea name="descripcion"
                              rows="4"
                              class="w-full border border-gray-300 rounded-xl px-4 py-3 text-black">{{ old('descripcion') }}</textarea>

                </div>

                <!-- Precio -->
                <div>

                    <label class="block text-black font-bold mb-2">
                        Precio
                    </label>

                    <input type="number"
                           step="0.01"
                           name="precio"
                           value="{{ old('precio') }}"
                           class="w-full border border-gray-300 rounded-xl px-4 py-3 text-black">

                </div>

                <!-- Categoría -->
                <div>

                    <label class="block text-black font-bold mb-2">
                        Categoría
                    </label>

                    <select name="categoria_id"
                            class="w-full border border-gray-300 rounded-xl px-4 py-3 text-black">

                        @foreach($categorias as $categoria)

                            <option value="{{ $categoria->id }}">

                                {{ $categoria->categoria }}

                            </option>

                        @endforeach

                    </select>

                </div>

                <!-- Disponible -->
                <div class="flex items-center gap-3">

                    <input type="checkbox"
                           name="disponible"
                           value="1"
                           class="w-5 h-5">

                    <label class="text-black font-bold">
                        Disponible
                    </label>

                </div>

                <!-- Botones -->
                <div class="flex gap-4 pt-4">

                    <!-- Guardar -->
                    <button type="submit"
                            class="bg-yellow-500 hover:bg-yellow-600 text-black px-6 py-3 rounded-xl shadow-lg font-bold transition">

                        🍔 Guardar Platillo

                    </button>

                    <!-- Volver -->
                    <a href="{{ route('platillos.index') }}"
                       class="bg-yellow-500 hover:bg-yellow-600 text-black px-6 py-3 rounded-xl shadow-lg font-bold transition">

                        Volver

                    </a>

                </div>

            </form>

        </div>

    </div>

</body>

</html>