<h1>Menú del Restaurante</h1>

<form action="{{ route('ordenes.store') }}" method="POST">
    @csrf

    @foreach($platillos as $platillo)

        <hr>

        <h3>{{ $platillo->nombre }}</h3>

        <p>{{ $platillo->descripcion }}</p>

        <p>$ {{ $platillo->precio }}</p>

        <label>Cantidad:</label>

        <input
            type="number"
            name="cantidades[{{ $platillo->id }}]"
            value="0"
            min="0"
        >

    @endforeach

    <br><br>

    <button type="submit">
        Crear Orden
    </button>

</form>