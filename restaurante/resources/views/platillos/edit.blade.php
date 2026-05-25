<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Platillo</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-gray-100 min-h-screen">

    <div class="max-w-3xl mx-auto py-10 px-6">

        <div class="bg-white rounded-2xl shadow-2xl p-8">

            <div class="mb-8">
                <h1 class="text-4xl font-bold text-gray-800">
                    ✏️ Editar Platillo
                </h1>

                <p class="text-gray-500 mt-2">
                    Modifica la información del platillo
                </p>
            </div>

            @if ($errors->any())
                <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded-xl mb-6">
                    <ul class="list-disc pl-5">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('platillos.update', $platillo->id) }}"
                  method="POST"
                  class="space-y-6">

                @csrf
                @method('PUT')

                <div>
                    <label class="block text-gray-700 font-semibold mb-2">
                        Nombre
                    </label>

                    <input type="text"
                           name="nombre"
                           value="{{ old('nombre', $platillo->nombre) }}"
                           class="w-full border border-gray-300 rounded-xl px-4 py-3 focus:ring-2 focus:ring-yellow-500 focus:outline-none">
                </div>

                <div>
                    <label class="block text-gray-700 font-semibold mb-2">
                        Descripción
                    </label>

                    <textarea name="descripcion"
                              rows="4"
                              class="w-full border border-gray-300 rounded-xl px-4 py-3 focus:ring-2 focus:ring-yellow-500 focus:outline-none">{{ old('descripcion', $platillo->descripcion) }}</textarea>
                </div>

                <div>
                    <label class="block text-gray-700 font-semibold mb-2">
                        Precio
                    </label>

                    <input type="number"
                           step="0.01"
                           name="precio"
                           value="{{ old('precio', $platillo->precio) }}"
                           class="w-full border border-gray-300 rounded-xl px-4 py-3 focus:ring-2 focus:ring-yellow-500 focus:outline-none">
                </div>

                <div>
                    <label class="block text-gray-700 font-semibold mb-2">
                        Categoría
                    </label>

                    <select name="categoria_id"
                            class="w-full border border-gray-300 rounded-xl px-4 py-3 focus:ring-2 focus:ring-yellow-500 focus:outline-none">

                        @foreach($categorias as $categoria)
                            <option value="{{ $categoria->id }}"
                                {{ old('categoria_id', $platillo->categoria_id) == $categoria->id ? 'selected' : '' }}>
                                {{ $categoria->categoria }}
                            </option>
                        @endforeach

                    </select>
                </div>

                <div class="flex gap-4 pt-4">

                    <button type="submit"
                            class="bg-yellow-500 hover:bg-yellow-600 text-white px-6 py-3 rounded-xl shadow-lg font-semibold transition">
                        Actualizar Platillo
                    </button>

                    <a href="{{ route('platillos.index') }}"
                       class="bg-gray-500 hover:bg-gray-600 text-white px-6 py-3 rounded-xl shadow-lg font-semibold transition">
                        Volver
                    </a>

                </div>

            </form>

        </div>

    </div>

</body>

</html>