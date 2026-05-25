<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Órdenes Baratie</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-blue-100 min-h-screen">

    <div class="max-w-5xl mx-auto py-10 px-6">

        <div class="text-center mb-8">
            <h1 class="text-4xl font-bold text-blue-900">
                ⚓ Órdenes del Baratie
            </h1>

            <p class="text-gray-600 mt-2">
                Pedidos del restaurante
            </p>
        </div>

        @if(session('success'))
            <div class="bg-green-100 border border-green-400 text-green-700 px-5 py-4 rounded-xl mb-6 shadow">
                {{ session('success') }}
            </div>
        @endif

        @forelse($ordenes as $orden)

            <div class="bg-white rounded-xl shadow-lg p-6 mb-6">

                <div class="flex justify-between items-center mb-4">

                    <div>
                        <h2 class="text-2xl font-bold text-gray-800">
                            Orden #{{ $orden->id }}
                        </h2>

                        <p class="text-gray-600 mt-1">
                            Fecha:
                            <span class="font-semibold">
                                {{ $orden->created_at->format('d/m/Y H:i') }}
                            </span>
                        </p>

                        @if(Auth::user()->role == 'cocinero' || Auth::user()->role == 'admin')
                            <p class="text-gray-600 mt-1">
                                Cliente:
                                <span class="font-semibold">
                                    {{ $orden->user->name ?? 'Sin cliente' }}
                                </span>
                            </p>
                        @endif

                        <p class="text-gray-600 mt-1">
                            Total:
                            <span class="font-bold text-green-600">
                                ${{ $orden->total }}
                            </span>
                        </p>
                    </div>

                    <div>
                        @if($orden->estado == 'pendiente')
                            <span class="bg-yellow-400 text-black px-4 py-2 rounded-full font-semibold">
                                Pendiente
                            </span>
                        @elseif($orden->estado == 'en_preparacion')
                            <span class="bg-blue-500 text-white px-4 py-2 rounded-full font-semibold">
                                En preparación
                            </span>
                        @elseif($orden->estado == 'lista')
                            <span class="bg-green-500 text-white px-4 py-2 rounded-full font-semibold">
                                Lista
                            </span>
                        @endif
                    </div>

                </div>

                <div class="mb-5">
                    <h3 class="font-bold text-lg text-blue-900 mb-3">
                        🍽️ Detalle de la orden
                    </h3>

                    <ul class="space-y-2">
                        @foreach($orden->detalles as $detalle)
                            <li class="bg-gray-100 p-3 rounded-lg flex justify-between">
                                <span>
                                    {{ $detalle->platillo->nombre }}
                                    - Cantidad:
                                    {{ $detalle->cantidad }}
                                </span>

                                <span class="font-bold text-green-600">
                                    ${{ $detalle->subtotal }}
                                </span>
                            </li>
                        @endforeach
                    </ul>
                </div>

                @if(Auth::user()->role == 'cocinero' || Auth::user()->role == 'admin')
                    @if($orden->estado != 'lista')
                        <a href="/orden/{{ $orden->id }}/estado"
                           class="bg-red-500 hover:bg-red-600 text-white px-5 py-2 rounded-lg shadow">
                            Cambiar Estado
                        </a>
                    @else
                        <span class="text-green-600 font-bold">
                            Orden finalizada
                        </span>
                    @endif
                @endif

            </div>

        @empty

            <div class="bg-white rounded-xl shadow p-6 text-center text-gray-600">
                No hay órdenes registradas.
            </div>

        @endforelse

    </div>

</body>

</html>