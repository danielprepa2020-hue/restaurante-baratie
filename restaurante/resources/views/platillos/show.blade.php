<h1>Detalle del Platillo</h1>

<p><strong>Nombre:</strong> {{ $platillo->nombre }}</p>

<p><strong>Descripción:</strong> {{ $platillo->descripcion }}</p>

<p><strong>Precio:</strong> ${{ $platillo->precio }}</p>

<a href="{{ route('platillos.index') }}">
    Volver
</a>